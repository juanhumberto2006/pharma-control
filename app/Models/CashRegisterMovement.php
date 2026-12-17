<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashRegisterMovement extends Model
{
    use HasFactory;

    const TIPO_APERTURA = 'apertura';
    const TIPO_CIERRE = 'cierre';
    const TIPO_INGRESO = 'ingreso_efectivo';
    const TIPO_RETIRO = 'retiro_efectivo';
    const TIPO_VENTA = 'venta';
    const TIPO_ANULACION = 'anulacion';

    protected $fillable = [
        'cash_register_id',
        'tipo',
        'monto',
        'descripcion',
        'usuario_id',
        'referencia_id',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
    ];

    public function cashRegister(): BelongsTo
    {
        return $this->belongsTo(CashRegister::class, 'cash_register_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }

    public function scopeVentas($query)
    {
        return $query->where('tipo', self::TIPO_VENTA);
    }

    public function scopeAperturas($query)
    {
        return $query->where('tipo', self::TIPO_APERTURA);
    }

    public function scopeCierres($query)
    {
        return $query->where('tipo', self::TIPO_CIERRE);
    }

    public function getTipoLabelAttribute(): string
    {
        return match ($this->tipo) {
            self::TIPO_APERTURA => 'Apertura',
            self::TIPO_CIERRE => 'Cierre',
            self::TIPO_INGRESO => 'Ingreso de efectivo',
            self::TIPO_RETIRO => 'Retiro de efectivo',
            self::TIPO_VENTA => 'Venta',
            self::TIPO_ANULACION => 'Anulación',
            default => $this->tipo,
        };
    }

    public function getTipoColorAttribute(): string
    {
        return match ($this->tipo) {
            self::TIPO_APERTURA => 'green',
            self::TIPO_CIERRE => 'red',
            self::TIPO_INGRESO => 'blue',
            self::TIPO_RETIRO => 'orange',
            self::TIPO_VENTA => 'emerald',
            self::TIPO_ANULACION => 'red',
            default => 'gray',
        };
    }
}
