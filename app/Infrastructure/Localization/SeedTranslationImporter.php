<?php

namespace App\Infrastructure\Localization;

use App\Domain\Localization\Contracts\TranslationRepository;
use App\Domain\Localization\SiteLocale;
use App\Domain\Localization\SourceHash;
use App\Domain\Localization\TranslatableSubject;
use Illuminate\Support\Facades\DB;
use JsonException;

/**
 * Loads database/data/translations.json: Spanish and English versions of the content the site
 * ships with, each written from a known Portuguese text. A translation is written only while the
 * record still holds that exact Portuguese text and has no translation yet: content edited in the
 * panel is never paired with a translation of something else (it shows in Portuguese, flagged in
 * the panel, until someone translates it there).
 */
final readonly class SeedTranslationImporter
{
    /** Table and natural key of each kind of content. */
    private const RECORDS = [
        'content_block' => ['content_blocks', 'key'],
        'faq' => ['faqs', 'question'],
        'community_rule' => ['community_rules', 'title'],
        'place_space' => ['place_spaces', 'slug'],
        'product' => ['products', 'slug'],
        'product_variant' => ['product_variants', 'sku'],
        'product_image' => ['product_images', 'path'],
    ];

    public function __construct(private TranslationRepository $translations) {}

    /** @return int translations written */
    public function import(string $path): int
    {
        try {
            /** @var list<array{subject: string, key: string, field: string, source: string, es: string, en: string}> $entries */
            $entries = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return 0;
        }

        $written = 0;
        foreach ($entries as $entry) {
            $written += $this->importEntry($entry);
        }

        return $written;
    }

    /** @param array{subject: string, key: string, field: string, source: string, es: string, en: string} $entry */
    private function importEntry(array $entry): int
    {
        $subject = TranslatableSubject::tryFrom($entry['subject']);
        [$table, $keyColumn] = self::RECORDS[$entry['subject']] ?? [null, null];
        if ($subject === null || $table === null || ! in_array($entry['field'], $subject->fields(), true)) {
            return 0;
        }

        $record = DB::table($table)->where($keyColumn, $entry['key'])->first(['id', $entry['field']]);
        $current = $record === null ? null : $record->{$entry['field']};
        if ($record === null || SourceHash::of(is_string($current) ? $current : null) !== SourceHash::of($entry['source'])) {
            return 0;
        }

        $existing = $this->translations->ofRecord($subject, (int) $record->id);
        $written = 0;
        foreach ([SiteLocale::Es, SiteLocale::En] as $locale) {
            $text = $entry[$locale->value];
            if ($text === '' || isset($existing[$locale->value][$entry['field']])) {
                continue;
            }
            $this->translations->save($subject, (int) $record->id, $entry['field'], $locale, $text, $entry['source']);
            $written++;
        }

        return $written;
    }
}
