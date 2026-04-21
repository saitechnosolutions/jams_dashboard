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
        Schema::create('organization_staff', function (Blueprint $table) {
            $table->id();
            $table->enum('category', [
                'Governing Body',
                'Admission',
                'Faculty',
                'Instructions',
                'Visiting Faculty',
            ]);
            $table->string('image')->nullable();
            $table->string('experience')->nullable();
            $table->text('description')->nullable();
            $table->string('role_name');
            $table->string('email');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_staff');
    }
};