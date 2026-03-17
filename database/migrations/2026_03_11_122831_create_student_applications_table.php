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
       Schema::create('student_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_number')->unique(); // e.g. GP-500/2025
            $table->integer('current_step')->default(1);   // 1–5
            $table->string('status')->default('draft');    // draft|submitted|payment_pending|confirmed

            // Step 1 – Course Selection
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('batch')->nullable();
            $table->decimal('admission_fee', 12, 2)->nullable();
            $table->string('duration')->nullable();

            // Step 2 – Personal Details
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->string('religion')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('community')->nullable();
            $table->string('caste')->nullable();

            // Contact
            $table->string('whatsapp_number')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();

            // Identity
            $table->string('is_indian_citizen')->nullable();
            $table->string('aadhaar_number')->nullable();
            $table->string('passport_number')->nullable();
            $table->string('has_indos_number')->nullable();
            $table->string('indos_number')->nullable();

            // Family
            $table->string('father_name')->nullable();
            $table->string('father_mobile')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('mother_mobile')->nullable();
            $table->string('family_annual_income')->nullable();

            // Address
            $table->text('present_address')->nullable();

            // Referred
            $table->string('referred_through')->nullable();

            // Step 3 – 10th Standard
            $table->string('tenth_school')->nullable();
            $table->string('tenth_board')->nullable();
            $table->string('tenth_year')->nullable();
            $table->string('tenth_total_mark')->nullable();
            $table->string('tenth_obtained_mark')->nullable();
            $table->string('tenth_percentage')->nullable();
            $table->string('tenth_english_total')->nullable();
            $table->string('tenth_english_obtained')->nullable();
            $table->string('tenth_english_percentage')->nullable();

            // 12th Standard
            $table->string('twelfth_passed')->nullable();
            $table->string('twelfth_school')->nullable();
            $table->string('twelfth_board')->nullable();
            $table->string('twelfth_year')->nullable();
            $table->string('twelfth_total_mark')->nullable();
            $table->string('twelfth_physics')->nullable();
            $table->string('twelfth_chemistry')->nullable();
            $table->string('twelfth_maths')->nullable();
            $table->string('twelfth_percentage')->nullable();
            $table->string('twelfth_english_total')->nullable();
            $table->string('twelfth_english_obtained')->nullable();
            $table->string('twelfth_english_percentage')->nullable();

            // Degree / Diploma 1
            $table->string('degree1_qualification')->nullable();
            $table->string('degree1_school')->nullable();
            $table->string('degree1_board')->nullable();
            $table->string('degree1_year')->nullable();
            $table->string('degree1_english_mark')->nullable();
            $table->string('degree1_percentage')->nullable();

            // Degree / Diploma 2
            $table->string('degree2_qualification')->nullable();
            $table->string('degree2_college')->nullable();
            $table->string('degree2_board')->nullable();
            $table->string('degree2_year')->nullable();
            $table->string('degree2_course_name')->nullable();

            // Step 3 – Documents (file paths)
            $table->string('doc_passport_photo')->nullable();
            $table->string('doc_tenth_marksheet')->nullable();
            $table->string('doc_twelfth_marksheet')->nullable();
            $table->string('doc_degree_certificate')->nullable();
            $table->string('doc_tc_migration')->nullable();
            $table->string('doc_community_certificate')->nullable();
            $table->string('doc_birth_certificate')->nullable();
            $table->string('doc_medical_fitness')->nullable();

            // Step 4 – Declaration
            $table->boolean('decl_true_info')->default(false);
            $table->boolean('decl_misrepresentation')->default(false);
            $table->boolean('decl_info_correct')->default(false);
            $table->boolean('decl_prosecution')->default(false);
            $table->boolean('decl_no_false_statement')->default(false);
            $table->boolean('decl_eligible_dgs')->default(false);
            $table->boolean('decl_no_placement_guarantee')->default(false);
            $table->boolean('decl_parent_info_true')->default(false);
            $table->boolean('decl_parent_rules')->default(false);
            $table->boolean('decl_cancellation_policy')->default(false);
            $table->boolean('decl_medical_fit')->default(false);
            $table->boolean('decl_passport_submission')->default(false);

            // Step 5 – Payment
            $table->decimal('total_course_fee', 12, 2)->nullable();
            $table->decimal('minimum_payment', 12, 2)->nullable();
            $table->decimal('payment_amount', 12, 2)->nullable();
            $table->decimal('balance_amount', 12, 2)->nullable();
            $table->string('payment_reference')->nullable();
            $table->string('payment_status')->default('pending'); // pending|paid

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_applications');
    }
};
