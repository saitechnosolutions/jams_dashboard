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
       Schema::create('applicant_documents', function (Blueprint $table) {
    $table->id();
    $table->foreignId('application_id')
          ->constrained('applications')
          ->onDelete('cascade');

    $table->enum('document_type', [
        '10th_marksheet',
        '12th_marksheet',
        'transfer_certificate',
        'passport',
        'community_certificate',
        'birth_certificate',
        'medical_fitness_certificate',
        'passport_size_photo',
        'diploma_marksheet',
        'degree_marksheet',
        'provisional_degree_certificate',
        'stamp_size_photo',
        'others'
    ]);

    $table->string('document_name')->nullable();       // original filename
    $table->string('file_path');                       // storage path
    $table->string('file_type', 10)->nullable();       // pdf, jpg, png
    $table->unsignedBigInteger('file_size')->nullable(); // bytes
    $table->boolean('is_original')->default(false);
    $table->boolean('is_attested')->default(false);
    $table->string('remarks')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_documents');
    }
};