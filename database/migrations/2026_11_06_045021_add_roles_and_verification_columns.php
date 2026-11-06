<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            if (!Schema::hasColumn('users', 'role'))      $t->string('role', 20)->default('user');
            if (!Schema::hasColumn('users', 'is_active')) $t->boolean('is_active')->default(true);
            if (!Schema::hasColumn('users', 'unit'))      $t->string('unit', 100)->nullable();
            if (!Schema::hasColumn('users', 'barangay'))  $t->string('barangay', 100)->nullable(); // for Barangay Users
        });

        // If `role` was created as an ENUM it would reject the new role names; make it a plain string.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role VARCHAR(20) NOT NULL DEFAULT 'user'");
        }
        DB::table('users')->whereNull('role')->orWhere('role', '')->update(['role' => 'user']);

        Schema::table('reports', function (Blueprint $t) {
            if (!Schema::hasColumn('reports', 'verified_by'))      $t->unsignedBigInteger('verified_by')->nullable();
            if (!Schema::hasColumn('reports', 'verified_at'))      $t->timestamp('verified_at')->nullable();
            if (!Schema::hasColumn('reports', 'rejection_reason')) $t->string('rejection_reason', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $t) {
            $t->dropColumn(['verified_by', 'verified_at', 'rejection_reason']);
        });
    }
};