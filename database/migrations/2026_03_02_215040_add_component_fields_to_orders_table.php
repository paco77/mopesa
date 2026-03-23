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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('has_gear')->nullable();
            $table->string('has_disc')->nullable();
            $table->string('inner_diameter')->nullable();
            $table->string('outer_diameter')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['has_gear', 'has_disc', 'inner_diameter', 'outer_diameter']);
        });
    }
};
