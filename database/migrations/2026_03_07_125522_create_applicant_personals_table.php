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
        Schema::create('applicant_personals', function (Blueprint $table) {
    $table->id();
    $table->foreignId('application_id')
          ->constrained('applications')
          ->onDelete('cascade');

    // Identity
    $table->string('full_name');
    $table->date('date_of_birth');
    $table->integer('age_years')->nullable();
    $table->integer('age_months')->nullable();
    $table->integer('age_days')->nullable();
    $table->enum('gender', ['male', 'female']);
    $table->string('blood_group', 5)->nullable();
    $table->string('mother_tongue', 50);
    $table->string('place_of_birth', 100);
    $table->string('religion', 50)->nullable();

    // Community
    $table->enum('community', [
        'OC', 'BC', 'MBC', 'SC', 'ST', 'Others'
    ]);
    $table->string('caste', 100)->nullable();

    // Family
    $table->string('father_guardian_name', 150);
    $table->string('father_occupation', 100)->nullable();
    $table->string('mother_name', 150);
    $table->string('mother_occupation', 100)->nullable();

    // Citizenship & Income
    $table->boolean('is_indian_citizen')->default(true);
    $table->decimal('family_income_per_annum', 12, 2)->nullable();

    // Address
    $table->text('permanent_address');
    $table->string('pin_code', 6);
    $table->string('phone', 20)->nullable();
    $table->string('father_mobile', 10)->nullable();
    $table->string('mother_mobile', 10)->nullable();
    $table->string('home_mobile', 10)->nullable();
    $table->string('candidate_mobile', 10);
    $table->string('candidate_email');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_personals');
    }
};