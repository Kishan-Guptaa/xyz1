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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // health, vehicle, travel, home, life
            $table->integer('premium'); // monthly or yearly premium in INR
            $table->integer('coverage'); // sum assured in INR
            $table->decimal('claim_ratio', 5, 2); // e.g. 98.7
            $table->text('benefits'); // comma-separated or JSON list of benefits
            $table->string('icon'); // icon identifier
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
