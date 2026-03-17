<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_applications', function (Blueprint $table) {
            $table->id();

            // Program Details
            $table->unsignedBigInteger('course_id')->nullable();
            $table->unsignedBigInteger('batch_id')->nullable();
            $table->decimal('admission_fees', 10, 2)->nullable();
            $table->string('duration')->nullable();

            // Personal Details
            $table->string('first_name');
            $table->string('last_name');
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('region')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('community')->nullable();
            $table->string('caste')->nullable();

            // Contact Information
            $table->string('whatsapp_number')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();

            // Identity Documents
            $table->boolean('is_indian_citizen')->default(true);
            $table->string('aadhar_number')->nullable();
            $table->string('passport_number')->nullable();
            $table->boolean('has_indos_number')->default(false);
            $table->string('indos_number')->nullable();

            // Family & Guardian Details
            $table->string('father_first_name')->nullable();
            $table->string('father_mobile')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('mother_mobile')->nullable();
            $table->decimal('annual_income', 12, 2)->nullable();

            // Address Information
            $table->text('present_address')->nullable();
            $table->string('referred_through')->nullable();

            // 10th Standard Details
            $table->string('tenth_school_name')->nullable();
            $table->string('tenth_board')->nullable();
            $table->year('tenth_year_of_passing')->nullable();
            $table->decimal('tenth_total_mark', 8, 2)->nullable();
            $table->decimal('tenth_obtained_mark', 8, 2)->nullable();
            $table->decimal('tenth_percentage', 5, 2)->nullable();
            $table->decimal('tenth_english_total', 8, 2)->nullable();
            $table->decimal('tenth_english_obtained', 8, 2)->nullable();
            $table->decimal('tenth_english_percentage', 5, 2)->nullable();

            // 12th Standard Details
            $table->boolean('has_passed_12th')->default(false);
            $table->string('twelfth_school_name')->nullable();
            $table->string('twelfth_board')->nullable();
            $table->year('twelfth_year_of_passing')->nullable();
            $table->decimal('twelfth_total_mark', 8, 2)->nullable();
            $table->decimal('twelfth_physics', 8, 2)->nullable();
            $table->decimal('twelfth_chemistry', 8, 2)->nullable();
            $table->decimal('twelfth_maths', 8, 2)->nullable();
            $table->decimal('twelfth_percentage', 5, 2)->nullable();
            $table->decimal('twelfth_english_total', 8, 2)->nullable();
            $table->decimal('twelfth_english_obtained', 8, 2)->nullable();
            $table->decimal('twelfth_english_percentage', 5, 2)->nullable();

            // Degree / Diploma
            $table->string('diploma_qualification')->nullable();
            $table->string('diploma_institution')->nullable();
            $table->string('diploma_board')->nullable();
            $table->year('diploma_year_of_passing')->nullable();
            $table->decimal('diploma_english_obtained', 8, 2)->nullable();
            $table->decimal('diploma_percentage', 5, 2)->nullable();

            // College Details
            $table->string('college_qualification')->nullable();
            $table->string('college_institution')->nullable();
            $table->string('college_board')->nullable();
            $table->year('college_year_of_passing')->nullable();
            $table->string('college_course_name')->nullable();

            // Document Uploads (file paths)
            $table->string('doc_passport_photo')->nullable();
            $table->string('doc_tenth_marksheet')->nullable();
            $table->string('doc_twelfth_marksheet')->nullable();
            $table->string('doc_degree_certificate')->nullable();
            $table->string('doc_tc_migration')->nullable();
            $table->string('doc_community_certificate')->nullable();
            $table->string('doc_birth_certificate')->nullable();
            $table->string('doc_medical_fitness')->nullable();

            // Declarations
            $table->boolean('student_declaration')->default(false);
            $table->boolean('parent_declaration')->default(false);

            // Status
            $table->enum('status', ['draft', 'submitted', 'under_review', 'approved', 'rejected'])
                  ->default('draft');
            $table->string('application_number')->unique()->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_applications');
    }
};
