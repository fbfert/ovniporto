<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Spanish and English versions of editable content. The Portuguese text stays in its own table;
 * each translation keeps the hash of the Portuguese text it was made from, so the panel can tell
 * when the source changed after it ("tradução desatualizada").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('translations', function (Blueprint $table) {
            $table->id();
            $table->string('subject_type', 40);
            $table->unsignedBigInteger('subject_id');
            $table->string('field', 40);
            $table->string('locale', 5);
            $table->longText('value');
            $table->char('source_hash', 40);
            $table->timestamps();

            $table->unique(['subject_type', 'subject_id', 'field', 'locale']);
            $table->index(['subject_type', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('translations');
    }
};
