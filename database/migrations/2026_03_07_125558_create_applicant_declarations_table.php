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
        Schema::create('applicant_declarations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('application_id')
          ->constrained('applications')
          ->onDelete('cascade');

    $table->date('declaration_date');
    $table->string('declaration_place', 100);
    $table->boolean('agreed_to_terms')->default(false);
    $table->timestamp('agreed_at')->nullable();

    // Identification (from office use page)
    $table->string('identification_mark_1')->nullable();
    $table->string('identification_mark_2')->nullable();
    $table->string('hair_color', 50)->nullable();
    $table->string('eye_color', 50)->nullable();
    $table->string('height', 20)->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_declarations');
    }
};