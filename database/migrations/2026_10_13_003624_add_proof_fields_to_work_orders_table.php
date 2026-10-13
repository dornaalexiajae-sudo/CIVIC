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
        // dispatch picks a crew name for now, so a technician user is optional
        $table->unsignedBigInteger('technician_id')->nullable()->change();
        $table->string('unit', 100)->nullable()->after('assigned_by');

        $table->string('proof_photo_path')->nullable()->after('remarks');
        $table->text('field_log')->nullable()->after('proof_photo_path');
        $table->timestamp('proof_submitted_at')->nullable()->after('field_log');
        $table->string('review_status', 20)->default('none')->index()->after('proof_submitted_at'); // none, submitted, approved, rejected
        $table->text('review_note')->nullable()->after('review_status');
    });
}

public function down(): void
{
    Schema::table('work_orders', function (Blueprint $table) {
        $table->dropColumn(['unit', 'proof_photo_path', 'field_log', 'proof_submitted_at', 'review_status', 'review_note']);
    });
}
};
