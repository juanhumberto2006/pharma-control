<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashRegister extends Model
{
    use HasFactory;

    const ESTADO_CERRADA = 'cerrada';
    const ESTADO_ABIERTA = 'abierta';

    protected $fillable = [
        'nombre',
        'ubicacion',
        'estado',
        'usuario_asignado_id',
        'monto_inicial',
        'total_ventas',
        'total_efectivo',
        'total_tarjeta',
        'total_transferencia',
        'abierta_por',
        'cerrada_por',
        'opened_at',
        'closed_at',
        'conteo_efectivo_cierre',
        'difference',
        'expected_amount',
        'closing_amount',
        'observaciones_cierre',
    ];

    protected $casts = [
        'monto_inicial' => 'decimal:2',
        'total_ventas' => 'decimal:2',
        'total_efectivo' => 'decimal:2',
        'total_tarjeta' => 'decimal:2',
        'total_transferencia' => 'decimal:2',
        'conteo_efectivo_cierre' => 'decimal:2',
        'difference' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function usuarioAsignado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_asignado_id');
    }

    public function abiertaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'abierta_por');
    }

    public function cerradaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cerrada_por');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(CashRegisterMovement::class);
    }

    public function scopeAbiertas($query)
    {
        return $query->where('estado', self::ESTADO_ABIERTA);
    }

    public function scopeCerradas($query)
    {
        return $query->where('estado', self::ESTADO_CERRADA);
    }

    public function scopeAsignadasA($query, int $userId)
    {
        return $query->where('usuario_asignado_id', $userId);
    }

    public function getIsOpenAttribute(): bool
    {
        return $this->estado === self::ESTADO_ABIERTA;
    }

    public function getVentasHoyAttribute()
    {
        return $this->sales()
            ->whereDate('created_at', now()->toDateString())
            ->where('status', 'completada')
            ->get();
    }

    public function getTotalVentasHoyAttribute(): float
    {
        return $this->sales()
            ->whereDate('created_at', now()->toDateString())
            ->where('status', 'completada')
            ->sum('total');
    }

    public function getCantidadVentasHoyAttribute(): int
    {
        return $this->sales()
            ->whereDate('created_at', now()->toDateString())
            ->where('status', 'completada')
            ->count();
    }

    public function getEfectivoEsperadoAttribute(): float
    {
        return $this->monto_inicial + $this->total_efectivo;
    }

    public function abrir(User $user, float $montoInicial): void
    {
        $this->update([
            'estado' => self::ESTADO_ABIERTA,
            'monto_inicial' => $montoInicial,
            'total_ventas' => 0,
            'total_efectivo' => 0,
            'total_tarjeta' => 0,
            'total_transferencia' => 0,
            'abierta_por' => $user->id,
            'cerrada_por' => null,
            'opened_at' => now(),
            'closed_at' => null,
            'conteo_efectivo_cierre' => null,
            'difference' => null,
            'observaciones_cierre' => null,
        ]);

        CashRegisterMovement::create([
            'cash_register_id' => $this->id,
            'tipo' => CashRegisterMovement::TIPO_APERTURA,
            'monto' => $montoInicial,
            'descripcion' => 'Apertura de caja con monto inicial',
            'usuario_id' => $user->id,
        ]);
    }

    public function cerrar(User $user, float $conteoEfectivo, ?string $observaciones = null): void
    {
        $efectivoEsperado = $this->monto_inicial + $this->total_efectivo;
        $diferencia = $conteoEfectivo - $efectivoEsperado;

        $this->update([
            'estado' => self::ESTADO_CERRADA,
            'expected_amount' => $efectivoEsperado,
            'closing_amount' => $conteoEfectivo,
            'cerrada_por' => $user->id,
            'closed_at' => now(),
            'conteo_efectivo_cierre' => $conteoEfectivo,
            'difference' => $diferencia,
            'observaciones_cierre' => $observaciones,
        ]);

        CashRegisterMovement::create([
            'cash_register_id' => $this->id,
            'tipo' => CashRegisterMovement::TIPO_CIERRE,
            'monto' => $conteoEfectivo,
            'descripcion' => 'Cierre de caja. Diferencia: ' . number_format($diferencia, 0, ',', '.'),
            'usuario_id' => $user->id,
        ]);
    }

    public function registrarVenta(Sale $sale): void
    {
        $this->refresh();

        $efectivo = $sale->payment_method === 'efectivo' ? $sale->total : 0;
        $tarjeta = $sale->payment_method === 'tarjeta' ? $sale->total : 0;
        $transferencia = $sale->payment_method === 'transferencia' ? $sale->total : 0;

        $this->increment('total_ventas', $sale->total);
        $this->increment('total_efectivo', $efectivo);
        $this->increment('total_tarjeta', $tarjeta);
        $this->increment('total_transferencia', $transferencia);

        CashRegisterMovement::create([
            'cash_register_id' => $this->id,
            'tipo' => CashRegisterMovement::TIPO_VENTA,
            'monto' => $sale->total,
            'descripcion' => 'Venta #' . $sale->sale_number,
            'usuario_id' => $sale->user_id,
            'referencia_id' => $sale->id,
        ]);
    }

    /**
     * Descuenta de los totales de la caja una venta anulada.
     */
    public function registrarAnulacion(Sale $sale, User $user): void
    {
        $campo = match ($sale->payment_method) {
            'efectivo' => 'total_efectivo',
            'tarjeta' => 'total_tarjeta',
            'transferencia' => 'total_transferencia',
            default => null,
        };

        $this->decrement('total_ventas', $sale->total);
        if ($campo) {
            $this->decrement($campo, $sale->total);
        }

        CashRegisterMovement::create([
            'cash_register_id' => $this->id,
            'tipo' => CashRegisterMovement::TIPO_ANULACION,
            'monto' => $sale->total,
            'descripcion' => 'Anulación venta #' . $sale->sale_number,
            'usuario_id' => $user->id,
            'referencia_id' => $sale->id,
        ]);
    }
}
