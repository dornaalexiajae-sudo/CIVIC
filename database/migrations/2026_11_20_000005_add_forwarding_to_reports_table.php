<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The City admin forwards (refers) a report to the barangay it was reported in. Until then the
     * barangay official can see, verify and reject it, but only the City can dispatch a crew.
     */
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->timestamp('forwarded_at')->nullable();
            $table->foreignId('forwarded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('forward_note', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropConstrainedForeignId('forwarded_by');
            $table->dropColumn(['forwarded_at', 'forward_note']);
        });
    }
};
