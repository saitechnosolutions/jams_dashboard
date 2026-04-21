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
         Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->string('agent_id')->unique(); // Auto-generated e.g. AGT-000001
            $table->string('name');
            $table->string('email')->unique();
            $table->string('mobile_number', 20);
            $table->text('address');
            $table->string('password');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};