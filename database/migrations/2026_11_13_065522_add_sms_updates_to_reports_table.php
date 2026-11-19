<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Residents now opt in to status texts. Reports that already left a phone number were texted
     * before this change, so they keep getting updates.
     */
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->boolean('sms_updates')->default(false)->after('reporter_phone');
        });

        DB::table('reports')->whereNotNull('reporter_phone')->update(['sms_updates' => true]);
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn('sms_updates');
        });
    }
};
