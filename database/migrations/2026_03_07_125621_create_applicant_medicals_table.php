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
        Schema::create('applicant_medicals', function (Blueprint $table) {
    $table->id();
    $table->foreignId('application_id')
          ->constrained('applications')
          ->onDelete('cascade');

    $table->boolean('medical_test_required')->nullable();
    $table->string('medical_form_no', 50)->nullable();
    $table->enum('eye_sight', ['normal', 'abnormal'])->nullable();
    $table->string('eye_sight_details', 100)->nullable();
    $table->boolean('color_blindness')->nullable();
    $table->boolean('medically_fit')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_medicals');
    }
};