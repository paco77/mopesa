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
            if (!Schema::hasColumn('orders', 'wip_id')) {
                $table->foreignId('wip_id')->nullable()->constrained('wips')->onDelete('set null');
            }
            if (!Schema::hasColumn('orders', 'wheel_side')) {
                $table->string('wheel_side')->nullable(); // 'right' or 'left'
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['wip_id']);
            $table->dropColumn(['wip_id', 'wheel_side']);
        });
    }
};
