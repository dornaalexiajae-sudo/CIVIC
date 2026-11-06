<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            if (!Schema::hasColumn('reports', 'assigned_unit')) {
                $table->string('assigned_unit', 100)->nullable();
            }
            
            if (!Schema::hasColumn('reports', 'after_photo_path')) {
                $table->string('after_photo_path')->nullable();
            }
        });

        if (!Schema::hasTable('report_updates')) {
            Schema::create('report_updates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('report_id')->constrained()->cascadeOnDelete();
                $table->string('title', 150);        // e.g. "Assigned to Tech Team Alpha"
                $table->string('note', 255)->nullable();
                $table->string('status', 20)->nullable();
                $table->timestamps();
                $table->index(['report_id', 'created_at']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_updates');
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn(['assigned_unit', 'after_photo_path']);
        });
    }
};