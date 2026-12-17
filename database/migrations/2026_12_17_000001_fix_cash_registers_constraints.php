<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Las cajas ahora se crean "cerradas" desde la administración, por lo que
     * opened_at ya no puede ser obligatorio. Además, la tabla de movimientos
     * de caja apuntaba a una tabla inexistente ("usuarios") en algunas
     * instalaciones; se recrea con la llave foránea correcta hacia "users".
     */
    public function up(): void
    {
        Schema::table('cash_registers', function (Blueprint $table) {
            $table->timestamp('opened_at')->nullable()->change();
        });

        $hasMovements = Schema::hasTable('cash_register_movements')
            && DB::table('cash_register_movements')->exists();

        if (! $hasMovements) {
            Schema::dropIfExists('cash_register_movements');
            Schema::create('cash_register_movements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('cash_register_id')->constrained()->cascadeOnDelete();
                $table->enum('tipo', ['apertura', 'cierre', 'ingreso_efectivo', 'retiro_efectivo', 'venta', 'anulacion']);
                $table->decimal('monto', 12, 2);
                $table->text('descripcion')->nullable();
                $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
                $table->unsignedBigInteger('referencia_id')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // No se revierte: volver a hacer obligatoria la columna rompería las cajas cerradas.
    }
};
