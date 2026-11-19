<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Drops tables nothing reads: categories live in Report::CATEGORIES, barangays in
 * config/barangays.php, and photos in reports.photo_path / after_photo_path.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('report_photos');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('barangays');
    }

    public function down(): void
    {
        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->enum('default_priority', ['low', 'medium', 'high'])->default('medium');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('barangays')) {
            Schema::create('barangays', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('report_photos')) {
            Schema::create('report_photos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
                $table->string('path');
                $table->timestamps();
            });
        }
    }
};
