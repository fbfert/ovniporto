<?php

namespace App\Application\Localization\UseCases;

use App\Domain\Audit\Contracts\Auditor;
use App\Domain\Audit\Data\AuditEntry;
use App\Domain\Localization\Contracts\TranslatableSourceRepository;
use App\Domain\Localization\Contracts\TranslationRepository;
use App\Domain\Localization\SiteLocale;
use App\Domain\Localization\SourceHash;
use App\Domain\Localization\TranslatableSubject;
use InvalidArgumentException;

/**
 * /painel/traducoes: the Spanish and English versions of every editable text. A translation is
 * "outdated" when the Portuguese text changed after it was written; the site keeps showing it
 * until someone updates it. A missing one shows the Portuguese text on the site.
 */
final readonly class ManageTranslations
{
    public const STATUS_CURRENT = 'current';

    public const STATUS_OUTDATED = 'outdated';

    public const STATUS_MISSING = 'missing';

    public function __construct(
        private TranslatableSourceRepository $sources,
        private TranslationRepository $translations,
        private Auditor $auditor,
    ) {}

    /**
     * @return list<array{subject: string, id: int, label: string, fields: list<array{field: string, source: string, translations: array<string, array{value: string, status: string}>}>}>
     */
    public function page(): array
    {
        return array_map(fn (array $record) => [
            'subject' => $record['subject']->value,
            'id' => $record['id'],
            'label' => $record['label'],
            'fields' => $this->fields($record['subject'], $record['id'], $record['fields']),
        ], $this->sources->records());
    }

    /** How many translations are missing or outdated, for the content hub. */
    public function pendingCount(): int
    {
        $pending = 0;
        foreach ($this->page() as $record) {
            foreach ($record['fields'] as $field) {
                foreach ($field['translations'] as $translation) {
                    $pending += $translation['status'] === self::STATUS_CURRENT ? 0 : 1;
                }
            }
        }

        return $pending;
    }

    /** Saves (or, empty, removes) one translation, made from the Portuguese text as it is now. */
    public function save(int $actorId, TranslatableSubject $subject, int $id, string $field, SiteLocale $locale, string $value): void
    {
        if ($locale->isDefault()) {
            throw new InvalidArgumentException('Portuguese is edited on its own screen.');
        }
        $source = $this->sources->source($subject, $id, $field);
        if ($source === null) {
            throw new InvalidArgumentException("Nothing to translate: {$subject->value} #{$id} {$field}");
        }

        $this->auditor->audited(
            new AuditEntry($actorId, 'content.translation_saved', $subject->value, $id, ['field' => $field, 'locale' => $locale->value]),
            fn () => $this->translations->ofRecord($subject, $id)[$locale->value][$field]['value'] ?? null,
            fn () => $this->translations->save($subject, $id, $field, $locale, $value, $source),
        );
    }

    /**
     * @param  array<string, string>  $sources
     * @return list<array{field: string, source: string, translations: array<string, array{value: string, status: string}>}>
     */
    private function fields(TranslatableSubject $subject, int $id, array $sources): array
    {
        $saved = $this->translations->ofRecord($subject, $id);
        $fields = [];
        foreach ($sources as $field => $source) {
            $translations = [];
            foreach ([SiteLocale::Es, SiteLocale::En] as $locale) {
                $translation = $saved[$locale->value][$field] ?? null;
                $translations[$locale->value] = [
                    'value' => $translation['value'] ?? '',
                    'status' => self::status($translation, $source),
                ];
            }
            $fields[] = ['field' => $field, 'source' => $source, 'translations' => $translations];
        }

        return $fields;
    }

    /** @param array{value: string, sourceHash: string}|null $translation */
    public static function status(?array $translation, string $source): string
    {
        if ($translation === null) {
            return self::STATUS_MISSING;
        }

        return $translation['sourceHash'] === SourceHash::of($source) ? self::STATUS_CURRENT : self::STATUS_OUTDATED;
    }
}
