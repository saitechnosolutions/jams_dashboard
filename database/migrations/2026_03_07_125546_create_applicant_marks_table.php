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
        Schema::create('applicant_marks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('application_id')
          ->constrained('applications')
          ->onDelete('cascade');

    $table->enum('qualification_level', [
        '10th', '12th', 'iti_ncvt', 'degree'
    ]);

    $table->decimal('english_percentage', 5, 2)->nullable();
    $table->decimal('total_percentage', 5, 2)->nullable();
    $table->decimal('ems_percentage', 5, 2)->nullable();    // Only 10th
    $table->decimal('pcm_percentage', 5, 2)->nullable();    // Only 12th

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_marks');
    }
};