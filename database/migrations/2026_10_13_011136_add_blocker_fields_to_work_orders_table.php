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
    Schema::table('work_orders', function (Blueprint $table) {
        if (!Schema::hasColumn('work_orders', 'blocked_at'))     $table->timestamp('blocked_at')->nullable();
        if (!Schema::hasColumn('work_orders', 'blocked_reason')) $table->string('blocked_reason')->nullable();
        if (!Schema::hasColumn('work_orders', 'blocked_note'))   $table->text('blocked_note')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('work_orders', function (Blueprint $table) {
            //
        });
    }
};
