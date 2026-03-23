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
        Schema::table('wips', function (Blueprint $table) {
            $table->dropColumn([
                'right_wheel',
                'left_wheel',
                'code',
                'type',
                'model'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wips', function (Blueprint $table) {
            $table->json('right_wheel')->nullable();
            $table->json('left_wheel')->nullable();
            $table->string('code')->nullable();
            $table->string('type')->nullable();
            $table->string('model')->nullable();
        });
    }
};
