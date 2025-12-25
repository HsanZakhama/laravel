<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarSpecificationsTable extends Migration
{
    public function up()
    {
        Schema::create('car_specifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained()->onDelete('cascade');
            $table->string('fuel_type'); // Petrol, Diesel, Hybrid, Electric
            $table->string('engine'); // e.g., "2.5L 4-Cylinder"
            $table->string('power'); // e.g., "203 HP"
            $table->string('drivetrain'); // FWD, RWD, AWD, 4WD
            $table->string('transmission')->nullable(); // Automatic, Manual
            $table->integer('seats')->nullable();
            $table->string('fuel_economy')->nullable(); // e.g., "7.8L/100km"
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('car_specifications');
    }
}




