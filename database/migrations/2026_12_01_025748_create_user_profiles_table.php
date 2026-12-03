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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('START_HEIGHT', 5, 2); // meters, e.g. 2.00
            $table->decimal('START_WEIGHT', 6, 2); // kg, e.g. 100.00
            $table->decimal('START_BMI', 6, 2);    // e.g. 25.00
            $table->string('UNITS', 10)->default('KG');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
