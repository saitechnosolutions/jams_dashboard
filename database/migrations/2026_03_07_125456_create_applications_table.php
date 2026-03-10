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
       Schema::create('applications', function (Blueprint $table) {
    $table->id();
    $table->string('reference_no')->unique();         // e.g. JAMS-ABC123
    $table->string('form_no')->default('JAMS FM001A');
    $table->enum('status', [
        'draft', 'submitted', 'under_review',
        'approved', 'rejected'
    ])->default('draft');

    // Course Selection
    $table->boolean('course_bsc_nautical')->default(false);
    $table->boolean('course_gp_rating')->default(false);
    $table->boolean('course_other')->default(false);
    $table->string('course_other_name')->nullable();

    // Referral
    $table->enum('referral_source', [
        'friend', 'newspaper', 'internet', 'notice_board', 'other'
    ])->nullable();

    // Quota (Office Use)
    $table->enum('admitted_under', [
        'government_quota', 'management_quota', 'others'
    ])->nullable();
    $table->string('admitted_course')->nullable();
    $table->text('office_remarks')->nullable();

    $table->string('passport_photo')->nullable();     // file path
    $table->timestamps();
    $table->softDeletes();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};