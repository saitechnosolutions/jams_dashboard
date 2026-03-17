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
        Schema::create('needed_documents', function (Blueprint $table) {
            $table->id();
            $table->enum('document_name', ['10th_marksheet','12th_marksheet','transfer_certificate','passport','community_certificate','birth_certificate','medical_fitness_certificate','passport_size_photo','diploma_marksheet','degree_marksheet','provisional_degree_certificate','stamp_size_photo','others'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('needed_documents');
    }
};