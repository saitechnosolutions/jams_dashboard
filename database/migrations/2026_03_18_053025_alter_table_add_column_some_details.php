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
        Schema::table('student_applications', function (Blueprint $table) {

            // ---------- Personal Details (new fields) ----------
            // Note: first_name / last_name already exist — we add given_name & surname
            // as aliases so the seafarer form maps naturally without touching student data.
            $table->string('surname')->nullable()->after('last_name');
            $table->string('given_name')->nullable()->after('surname');
            $table->string('next_of_kin_name')->nullable()->after('mother_mobile');
            $table->string('next_of_kin_contact')->nullable()->after('next_of_kin_name');

            // ---------- Document Details (new fields) ----------
            $table->date('passport_expiry')->nullable()->after('passport_number');
            $table->string('cdc_number')->nullable()->after('passport_expiry');
            $table->date('cdc_expiry')->nullable()->after('cdc_number');
            $table->string('bsid_number')->nullable()->after('cdc_expiry');

            // ---------- Upload Documents (new file fields) ----------
            // doc_passport_photo & doc_medical_fitness already exist in the table
            $table->string('doc_cdc')->nullable()->after('doc_medical_fitness');
            $table->string('doc_efa')->nullable()->after('doc_cdc');
            $table->string('doc_pst')->nullable()->after('doc_efa');
            $table->string('doc_fpff')->nullable()->after('doc_pst');
            $table->string('doc_bsid')->nullable()->after('doc_fpff');
            $table->string('doc_photo')->nullable()->after('doc_bsid');   // passport-size photo
            $table->string('doc_sign')->nullable()->after('doc_photo');   // signature

            // ---------- Form step tracker ----------
            // Tracks which step the user last completed (1 = personal, 2 = docs, 3 = uploads)
            $table->unsignedTinyInteger('current_step')->default(1)->after('status');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_applications', function (Blueprint $table) {
            //
        });
    }
};