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
        Schema::create('reports', function (Blueprint $table) {
    $table->id();
    $table->string('reference_code', 20)->unique();
    $table->string('category', 20);
    $table->string('status', 20)->default('pending'); // pending, in_review, in_progress, resolved, rejected
    $table->decimal('latitude', 10, 7);
    $table->decimal('longitude', 10, 7);
    $table->string('barangay')->nullable();
    $table->string('location_details', 255)->nullable();
    $table->string('landmark', 150)->nullable();
    $table->string('asset_tag', 30)->nullable();
    $table->text('description');
    $table->string('photo_path');
    $table->string('reporter_name', 100)->nullable();
    $table->string('reporter_phone', 20)->nullable();
    $table->string('submitted_ip', 45)->nullable();
    $table->timestamp('resolved_at')->nullable();
    $table->timestamps();

    $table->index(['status', 'category']);
    $table->index('barangay');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
