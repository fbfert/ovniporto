<?php

namespace App\Console\Commands;

use App\Infrastructure\Localization\SeedTranslationImporter;
use Illuminate\Console\Command;

/** Re-runs the load of database/data/translations.json (also done by a migration on deploy). */
class ImportSeedTranslations extends Command
{
    protected $signature = 'translations:import';

    protected $description = 'Write the bundled Spanish and English translations for content still holding its original Portuguese text';

    public function handle(SeedTranslationImporter $importer): int
    {
        $count = $importer->import(database_path('data/translations.json'));
        $this->info("{$count} translations written.");

        return self::SUCCESS;
    }
}
