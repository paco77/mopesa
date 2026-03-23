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
            $table->dropForeign(['wheel_id']);
            $table->dropColumn('wheel_id');
            $table->foreignId('right_wheel_id')->nullable()->constrained('wheels')->onDelete('set null');
            $table->foreignId('left_wheel_id')->nullable()->constrained('wheels')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wips', function (Blueprint $table) {
            $table->dropForeign(['right_wheel_id']);
            $table->dropForeign(['left_wheel_id']);
            $table->dropColumn(['right_wheel_id', 'left_wheel_id']);
            $table->foreignId('wheel_id')->nullable()->constrained('wheels')->onDelete('cascade');
        });
    }
};
