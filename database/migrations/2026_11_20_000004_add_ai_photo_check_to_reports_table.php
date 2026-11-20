<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * AI-generated photo check (App\Services\AiImageChecker). Same column names as the earlier
     * prototype, so databases that already have them keep their data (hence the guards).
     *   ai_confidence_score  0-1 "made by AI" score; null = photo was not checked
     *   is_ai_generated      score above config('reports.ai_check.flag_above'): staff should look closely
     */
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            if (! Schema::hasColumn('reports', 'ai_confidence_score')) {
                $table->decimal('ai_confidence_score', 5, 4)->nullable();
            }
            if (! Schema::hasColumn('reports', 'is_ai_generated')) {
                $table->boolean('is_ai_generated')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            foreach (['ai_confidence_score', 'is_ai_generated'] as $column) {
                if (Schema::hasColumn('reports', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
