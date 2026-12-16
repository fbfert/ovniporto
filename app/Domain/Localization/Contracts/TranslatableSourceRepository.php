<?php

namespace App\Domain\Localization\Contracts;

use App\Domain\Localization\TranslatableSubject;

/** The Portuguese texts that have (or should have) Spanish and English versions. */
interface TranslatableSourceRepository
{
    /**
     * Every record with at least one filled translatable field, in the order the panel shows them.
     *
     * @return list<array{subject: TranslatableSubject, id: int, label: string, fields: array<string, string>}>
     */
    public function records(): array;

    /** The current Portuguese text of one field, or null when the record or the field doesn't exist. */
    public function source(TranslatableSubject $subject, int $id, string $field): ?string;
}
