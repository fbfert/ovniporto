<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The site language of each person (their account and list e-mails follow it) and the language
 * each sighting was written in (shown as a label when it differs from the page).
 */
return new class extends Migration
{
    private const TABLES = ['members', 'sightings', 'newsletter_subscribers', 'research_collaborators'];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('locale', 5)->default('pt-BR');
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('locale');
            });
        }
    }
};
