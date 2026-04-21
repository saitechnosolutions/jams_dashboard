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
            $table->string('degree_college_qualification')->nullable();
            $table->string('degree_college_institution')->nullable();
            $table->string('degree_department_name')->nullable();
            $table->string('degree_college_board')->nullable();
            $table->string('degree_college_year_of_passing')->nullable();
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
