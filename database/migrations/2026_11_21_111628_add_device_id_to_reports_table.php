<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A random id kept in the resident's browser (cookie "cp_device"). Lets the spam guard
     * recognise one device across changing IPs; erased with the IP after 90 days.
     */
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('device_id', 36)->nullable()->index()->after('submitted_ip');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn('device_id');
        });
    }
};
