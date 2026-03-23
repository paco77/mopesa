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
        Schema::table('wheels', function (Blueprint $table) {
            if (!Schema::hasColumn('wheels', 'codigo')) {
                $table->string('codigo')->nullable()->after('id');
            }
            if (!Schema::hasColumn('wheels', 'manufacturer_id')) {
                $table->foreignId('manufacturer_id')->nullable()->after('codigo')->constrained('manufacturers');
            }
            if (!Schema::hasColumn('wheels', 'status')) {
                $table->string('status')->default('Activo')->after('manufacturer_id');
            }
            if (!Schema::hasColumn('wheels', 'norma_aplicable')) {
                $table->string('norma_aplicable')->nullable()->after('material');
            }
            if (!Schema::hasColumn('wheels', 'clase')) {
                $table->string('clase')->nullable()->after('norma_aplicable');
            }
            if (!Schema::hasColumn('wheels', 'diseno')) {
                $table->string('diseno')->nullable()->after('clase');
            }
            if (!Schema::hasColumn('wheels', 'engrane')) {
                $table->boolean('engrane')->default(false)->after('diseno');
            }
            if (!Schema::hasColumn('wheels', 'disco')) {
                $table->boolean('disco')->default(false)->after('engrane');
            }
            if (!Schema::hasColumn('wheels', 'observaciones')) {
                $table->text('observaciones')->nullable()->after('disco');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wheels', function (Blueprint $table) {
            $table->dropForeign(['manufacturer_id']);
            $table->dropColumn([
                'codigo',
                'manufacturer_id',
                'status',
                'norma_aplicable',
                'clase',
                'diseno',
                'engrane',
                'disco',
                'observaciones',
            ]);
        });
    }
};
