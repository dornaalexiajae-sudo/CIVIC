<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->nullable()->unique();

            $table->string('category', 20)->index();
            $table->string('status', 20)->default('pending')->index();

            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('location_details', 255)->nullable();
            $table->string('landmark', 150)->nullable();
            $table->string('asset_tag', 50)->nullable();

            $table->text('description');
            $table->string('photo_path');

            $table->string('reporter_name', 120)->nullable();
            $table->string('reporter_phone', 20)->nullable();

            $table->text('admin_notes')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->string('submitted_ip', 45)->nullable();
            $table->timestamps();

            $table->index(['latitude', 'longitude']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};