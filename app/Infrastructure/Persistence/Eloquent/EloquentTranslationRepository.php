<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Application\Content\UseCases\GetHomeData;
use App\Domain\Localization\Contracts\TranslationRepository;
use App\Domain\Localization\SiteLocale;
use App\Domain\Localization\SourceHash;
use App\Domain\Localization\TranslatableSubject;
use App\Infrastructure\Cache\FragmentCache;
use App\Models\Translation;

final class EloquentTranslationRepository implements TranslationRepository
{
    public function texts(TranslatableSubject $subject, array $ids, SiteLocale $locale): array
    {
        if ($ids === [] || $locale->isDefault()) {
            return [];
        }

        $texts = [];
        Translation::query()
            ->where('subject_type', $subject->value)
            ->where('locale', $locale->value)
            ->whereIn('subject_id', $ids)
            ->get(['subject_id', 'field', 'value'])
            ->each(function (Translation $row) use (&$texts): void {
                $texts[(int) $row->subject_id][(string) $row->field] = (string) $row->value;
            });

        return $texts;
    }

    public function ofRecord(TranslatableSubject $subject, int $id): array
    {
        $found = [];
        Translation::query()
            ->where('subject_type', $subject->value)
            ->where('subject_id', $id)
            ->get()
            ->each(function (Translation $row) use (&$found): void {
                $found[(string) $row->locale][(string) $row->field] = ['value' => (string) $row->value, 'sourceHash' => (string) $row->source_hash];
            });

        return $found;
    }

    public function save(TranslatableSubject $subject, int $id, string $field, SiteLocale $locale, string $value, string $sourceText): void
    {
        $key = ['subject_type' => $subject->value, 'subject_id' => $id, 'field' => $field, 'locale' => $locale->value];
        if (trim($value) === '') {
            Translation::query()->where($key)->delete();
        } else {
            Translation::query()->updateOrCreate($key, ['value' => $value, 'source_hash' => SourceHash::of($sourceText)]);
        }
        // The home shows translated blocks, spaces and products: its cached copy is stale now.
        FragmentCache::bump(GetHomeData::FRAGMENT);
    }

    public function deleteRecord(TranslatableSubject $subject, int $id): void
    {
        Translation::query()->where('subject_type', $subject->value)->where('subject_id', $id)->delete();
        FragmentCache::bump(GetHomeData::FRAGMENT);
    }

    public function all(): array
    {
        return Translation::query()
            ->get(['subject_type', 'subject_id', 'field', 'locale', 'source_hash'])
            ->map(fn (Translation $row) => [
                'subject' => TranslatableSubject::from((string) $row->subject_type),
                'id' => (int) $row->subject_id,
                'field' => (string) $row->field,
                'locale' => SiteLocale::from((string) $row->locale),
                'sourceHash' => (string) $row->source_hash,
            ])
            ->values()
            ->all();
    }
}
