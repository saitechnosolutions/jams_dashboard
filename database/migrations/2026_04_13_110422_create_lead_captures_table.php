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
        Schema::create('lead_captures', function (Blueprint $table) {
             $table->id();
            $table->string('name');
            $table->string('mobile_number', 20);
            $table->string('email');
            $table->text('location');
            $table->string('course');
            $table->timestamps();

            // Indexes for common queries / admin exports
            $table->index('email');
            $table->index('course');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_captures');
    }
};