<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Restores the resident-facing columns that commit 71a895a dropped from the reports create
 * migration, and adds source/priority plus the queue indexes. Every step is guarded so it is
 * safe on a database that already has some of these columns.
 */
return new class extends Migration
{
    /**
     * @var array<string, array{0: string, 1: int|null, 2: string|null}>
     */
    private array $columns = [
        'location_details' => ['string', 255, null],
        'landmark' => ['string', 150, null],
        'asset_tag' => ['string', 30, null],
        'photo_path' => ['string', null, null],
        'reporter_name' => ['string', 100, null],
        'reporter_phone' => ['string', 20, null],
        'submitted_ip' => ['string', 45, null],
        'source' => ['string', 20, 'resident'],
        'priority' => ['string', 10, 'normal'],
    ];

    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            foreach ($this->columns as $name => [$type, $length, $default]) {
                if (Schema::hasColumn('reports', $name)) {
                    continue;
                }
                $column = $length ? $table->string($name, $length) : $table->string($name);
                if ($default !== null) {
                    $column->default($default);
                } else {
                    $column->nullable();
                }
            }
        });

        Schema::table('reports', function (Blueprint $table) {
            if (! Schema::hasIndex('reports', 'reports_status_created_at_index')) {
                $table->index(['status', 'created_at'], 'reports_status_created_at_index');
            }
            if (! Schema::hasIndex('reports', 'reports_assigned_unit_status_index')) {
                $table->index(['assigned_unit', 'status'], 'reports_assigned_unit_status_index');
            }
            if (Schema::hasColumn('reports', 'verified_by') && ! Schema::hasIndex('reports', 'reports_verified_by_index')) {
                $table->index('verified_by', 'reports_verified_by_index');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropIndex('reports_status_created_at_index');
            $table->dropIndex('reports_assigned_unit_status_index');
            $table->dropIndex('reports_verified_by_index');
            $table->dropColumn(array_keys($this->columns));
        });
    }
};
