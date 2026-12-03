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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('ACTIVITY', 100);
            $table->integer('DURATION')->default(30); // minutes (v1 default: 30)
            $table->decimal('CALORIES_BURNED', 8, 2);
            $table->decimal('WEIGHT_LOST', 8, 4);
            $table->string('UNITS', 10)->default('KG');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
