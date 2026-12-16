<?php

use App\Infrastructure\Localization\SeedTranslationImporter;
use Illuminate\Database\Migrations\Migration;

/**
 * Spanish and English versions of the content the site ships with (database/data/translations.json).
 * Only records still holding the Portuguese text that was translated get them; a text already
 * edited in the panel stays untranslated and shows up in the panel's list of missing translations.
 */
return new class extends Migration
{
    public function up(): void
    {
        app(SeedTranslationImporter::class)->import(database_path('data/translations.json'));
    }

    /** Data only: translations may have been edited in the panel since. */
    public function down(): void {}
};
