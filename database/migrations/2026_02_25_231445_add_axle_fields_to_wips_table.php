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
        if (!Schema::hasTable('wips')) {
            Schema::create('wips', function (Blueprint $table) {
                $table->id();
                $table->string('code')->nullable();
                $table->json('right_wheel')->nullable();
                $table->json('left_wheel')->nullable();
                $table->string('type')->nullable();
                $table->string('model')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('wips', function (Blueprint $table) {
            if (!Schema::hasColumn('wips', 'wip_code')) {
                $table->string('wip_code')->nullable()->after('id');
            }
            if (!Schema::hasColumn('wips', 'axle_code')) {
                $table->string('axle_code')->nullable()->after('wip_code');
            }
            if (!Schema::hasColumn('wips', 'axle_size')) {
                $table->string('axle_size')->nullable()->after('axle_code');
            }
            if (!Schema::hasColumn('wips', 'axle_grade')) {
                $table->string('axle_grade')->nullable()->after('axle_size');
            }
            if (!Schema::hasColumn('wips', 'axle_manufacturer')) {
                $table->string('axle_manufacturer')->nullable()->after('axle_grade');
            }
            if (!Schema::hasColumn('wips', 'axle_manufacturing_date')) {
                $table->date('axle_manufacturing_date')->nullable()->after('axle_manufacturer');
            }
            if (!Schema::hasColumn('wips', 'axle_condition')) {
                $table->enum('axle_condition', ['Nuevo', 'Reacondicionado', 'Segunda Mano'])->nullable()->after('axle_manufacturing_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wips', function (Blueprint $table) {
            $table->dropColumn([
                'wip_code',
                'axle_code',
                'axle_size',
                'axle_grade',
                'axle_manufacturer',
                'axle_manufacturing_date',
                'axle_condition'
            ]);
        });
    }
};
