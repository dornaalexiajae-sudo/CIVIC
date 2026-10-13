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
    Schema::create('work_orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('report_id')->constrained()->cascadeOnDelete();
        $table->foreignId('technician_id')->constrained('users');
        $table->foreignId('assigned_by')->constrained('users');
        $table->dateTime('scheduled_at')->nullable();
        $table->dateTime('completed_at')->nullable();
        $table->enum('status', ['assigned','in_progress','completed','cancelled'])->default('assigned');
        $table->text('remarks')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};
