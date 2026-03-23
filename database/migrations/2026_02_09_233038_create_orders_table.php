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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('wheel_type');
            $table->string('pressure_min');
            $table->string('pressure_max');
            $table->string('manufacturer');
            $table->string('manufacture_date');
            $table->string('design');
            $table->string('class');
            $table->string('serial_number');
            $table->string('wheel_identifier');
            $table->string('tape_size');
            $table->string('wheel_distance');
            $table->string('axle_id');
            $table->string('size');
            $table->string('grade');
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
