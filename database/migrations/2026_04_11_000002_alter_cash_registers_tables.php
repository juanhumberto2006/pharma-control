<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cash_registers', function (Blueprint $table) {
            if (!Schema::hasColumn('cash_registers', 'nombre')) {
                $table->string('nombre', 50)->after('id');
            }
            if (!Schema::hasColumn('cash_registers', 'ubicacion')) {
                $table->string('ubicacion', 100)->nullable()->after('nombre');
            }
            if (!Schema::hasColumn('cash_registers', 'estado')) {
                $table->enum('estado', ['cerrada', 'abierta'])->default('cerrada')->after('ubicacion');
            }
            if (!Schema::hasColumn('cash_registers', 'usuario_asignado_id')) {
                $table->foreignId('usuario_asignado_id')->nullable()->unique()->constrained('users')->nullOnDelete()->after('estado');
            }
            if (!Schema::hasColumn('cash_registers', 'monto_inicial')) {
                $table->decimal('monto_inicial', 12, 2)->default(0)->after('usuario_asignado_id');
            }
            if (!Schema::hasColumn('cash_registers', 'total_ventas')) {
                $table->decimal('total_ventas', 12, 2)->default(0)->after('monto_inicial');
            }
            if (!Schema::hasColumn('cash_registers', 'total_efectivo')) {
                $table->decimal('total_efectivo', 12, 2)->default(0)->after('total_ventas');
            }
            if (!Schema::hasColumn('cash_registers', 'total_tarjeta')) {
                $table->decimal('total_tarjeta', 12, 2)->default(0)->after('total_efectivo');
            }
            if (!Schema::hasColumn('cash_registers', 'total_transferencia')) {
                $table->decimal('total_transferencia', 12, 2)->default(0)->after('total_tarjeta');
            }
            if (!Schema::hasColumn('cash_registers', 'abierta_por')) {
                $table->foreignId('abierta_por')->nullable()->constrained('users')->nullOnDelete()->after('total_transferencia');
            }
            if (!Schema::hasColumn('cash_registers', 'cerrada_por')) {
                $table->foreignId('cerrada_por')->nullable()->constrained('users')->nullOnDelete()->after('abierta_por');
            }
            if (!Schema::hasColumn('cash_registers', 'conteo_efectivo_cierre')) {
                $table->decimal('conteo_efectivo_cierre', 12, 2)->nullable()->after('cerrada_por');
            }
            if (!Schema::hasColumn('cash_registers', 'observaciones_cierre')) {
                $table->text('observaciones_cierre')->nullable()->after('conteo_efectivo_cierre');
            }
        });

        Schema::create('cash_register_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_register_id')->constrained()->cascadeOnDelete();
            $table->enum('tipo', ['apertura', 'cierre', 'ingreso_efectivo', 'retiro_efectivo', 'venta', 'anulacion']);
            $table->decimal('monto', 12, 2);
            $table->text('descripcion')->nullable();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('referencia_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_register_movements');
    }
};
