<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Brings report_updates to one shape that both writers can use:
 *   id, report_id, user_id?, title?, note?, status?, old_status?, new_status?, timestamps
 * and turns work_orders.status from an enum into a plain string so new states don't need
 * another schema change.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('report_updates', function (Blueprint $table) {
            if (! Schema::hasColumn('report_updates', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('report_id')->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('report_updates', 'title')) {
                $table->string('title', 150)->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('report_updates', 'status')) {
                $table->string('status', 20)->nullable()->after('note');
            }
            if (! Schema::hasColumn('report_updates', 'old_status')) {
                $table->string('old_status')->nullable();
            }
            if (! Schema::hasColumn('report_updates', 'new_status')) {
                $table->string('new_status')->nullable();
            }
        });

        Schema::table('report_updates', function (Blueprint $table) {
            $table->string('new_status')->nullable()->change();
            $table->string('title', 150)->nullable()->change();
            $table->text('note')->nullable()->change();
        });

        Schema::table('work_orders', function (Blueprint $table) {
            $table->string('status', 20)->default('assigned')->change();
        });
    }

    public function down(): void
    {
        Schema::table('report_updates', function (Blueprint $table) {
            $table->dropColumn(['title', 'status']);
        });
    }
};
