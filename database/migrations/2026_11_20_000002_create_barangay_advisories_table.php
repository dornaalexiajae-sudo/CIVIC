<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Public notices a barangay posts for its residents (water cuts, road closures, clean-up drives). */
    public function up(): void
    {
        Schema::create('barangay_advisories', function (Blueprint $table) {
            $table->id();
            $table->string('barangay', 100);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 120);
            $table->text('body');
            $table->string('severity', 20)->default('info');
            $table->boolean('is_published')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['barangay', 'is_published', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barangay_advisories');
    }
};
