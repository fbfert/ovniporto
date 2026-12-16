<?php

namespace App\Domain\Localization\Contracts;

use App\Domain\Localization\SiteLocale;
use App\Domain\Localization\TranslatableSubject;

interface TranslationRepository
{
    /**
     * Translations of some records in one language.
     *
     * @param  list<int>  $ids
     * @return array<int, array<string, string>> id => field => text
     */
    public function texts(TranslatableSubject $subject, array $ids, SiteLocale $locale): array;

    /**
     * Every translation of one record, for the panel.
     *
     * @return array<string, array<string, array{value: string, sourceHash: string}>> locale => field => translation
     */
    public function ofRecord(TranslatableSubject $subject, int $id): array;

    /** Saves a translation made from $sourceText; an empty value removes it. */
    public function save(TranslatableSubject $subject, int $id, string $field, SiteLocale $locale, string $value, string $sourceText): void;

    public function deleteRecord(TranslatableSubject $subject, int $id): void;

    /**
     * Every translation, for the list of outdated ones.
     *
     * @return list<array{subject: TranslatableSubject, id: int, field: string, locale: SiteLocale, sourceHash: string}>
     */
    public function all(): array;
}
