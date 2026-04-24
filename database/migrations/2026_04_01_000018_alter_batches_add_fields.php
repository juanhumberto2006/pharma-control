<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            if (!Schema::hasColumn('batches', 'estado')) {
                $table->enum('estado', ['vigente', 'por_vencer', 'vencido', 'agotado'])
                    ->default('vigente')->nullable()->after('purchase_price');
            }
            if (!Schema::hasColumn('batches', 'cantidad_ingresada')) {
                $table->integer('cantidad_ingresada')->default(0)->nullable()->after('current_stock');
            }
        });
    }

    public function down(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            $table->dropColumn(['estado', 'cantidad_ingresada']);
        });
    }
};
