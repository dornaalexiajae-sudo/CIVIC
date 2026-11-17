<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The technician portal filters every query by crew (unit) and then status:
 * the job list, the calendar and the admin crew overview.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            if (! Schema::hasIndex('work_orders', 'work_orders_unit_status_index')) {
                $table->index(['unit', 'status'], 'work_orders_unit_status_index');
            }
        });
    }

    public function down(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            $table->dropIndex('work_orders_unit_status_index');
        });
    }
};
