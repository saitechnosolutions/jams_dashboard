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
       Schema::create('application_office_reviews', function (Blueprint $table) {
    $table->id();
    $table->foreignId('application_id')
          ->constrained('applications')
          ->onDelete('cascade');

    $table->date('application_received_on')->nullable();
    $table->string('reference_no', 50)->nullable();
    $table->decimal('entrance_exam_mark', 6, 2)->nullable();
    $table->integer('entrance_exam_rank')->nullable();
    $table->string('academic_standard', 100)->nullable();

    // Marks verified by office
    $table->decimal('verified_10th_english_pct', 5, 2)->nullable();
    $table->decimal('verified_12th_english_pct', 5, 2)->nullable();
    $table->decimal('verified_pcm_pct', 5, 2)->nullable();
    $table->decimal('verified_total_pct', 5, 2)->nullable();

    // Staff sign-off
    $table->string('academic_counselor', 100)->nullable();
    $table->string('accounts_clerk', 100)->nullable();
    $table->string('office_incharge', 100)->nullable();
    $table->string('principal_director', 100)->nullable();
    $table->string('chairman', 100)->nullable();
    $table->text('review_remarks')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_office_reviews');
    }
};