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
       Schema::create('course_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('fee_label')->comment('e.g. Fees, University Fees, Total');
            $table->decimal('year_1_amount', 12, 2)->default(0);
            $table->decimal('year_2_amount', 12, 2)->default(0);
            $table->decimal('year_3_amount', 12, 2)->default(0);
            $table->text('fee_note')->nullable()->comment('e.g. Total 3 year fee note');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_fees');
    }
};