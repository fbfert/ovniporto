<?php

namespace Database\Seeders;

use App\Infrastructure\Localization\SeedTranslationImporter;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Production-safe seed. Demo data lives in the dev:seed-demo command (local only). */
    public function run(): void
    {
        $this->call([
            ContentBlockSeeder::class,
            FaqSeeder::class,
            CommunityRuleSeeder::class,
            PlaceSpaceSeeder::class,
            CampaignSettingSeeder::class,
            ProductSeeder::class,
        ]);

        // Spanish and English versions of what was just seeded (the migration ran before the seeders).
        app(SeedTranslationImporter::class)->import(database_path('data/translations.json'));
    }
}
