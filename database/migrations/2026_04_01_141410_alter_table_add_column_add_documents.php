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
            $table->boolean('medical_standard_med')->default(0);
            $table->text('imect_rank')->nullable();
            $table->text('doc_passport')->nullable();
            $table->text('doc_signature')->nullable();
            $table->text('doc_imect_rank_card')->nullable();
            $table->text('doc_degree_overall_marksheet_and_certificate')->nullable();
            $table->text('doc_iti_overall_marksheet_and_certificate')->nullable();
            $table->boolean('terms_and_confitions')->default(0);
            $table->boolean('privacy_policy')->default(0);
            $table->boolean('return_policy')->default(0);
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