<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    const ESTADO_PENDIENTE = 'pendiente';
    const ESTADO_RECIBIDA_PARCIAL = 'recibida_parcial';
    const ESTADO_RECIBIDA = 'recibida';
    const ESTADO_CANCELADA = 'cancelada';

    protected $fillable = [
        'numero', 'supplier_id', 'user_id', 'fecha_compra',
        'fecha_recepcion', 'subtotal', 'impuesto', 'total', 'estado', 'observaciones'
    ];

    protected $casts = [
        'fecha_compra' => 'date',
        'fecha_recepcion' => 'date',
        'subtotal' => 'decimal:2',
        'impuesto' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public static function generarNumero(): string
    {
        $ultimo = self::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->orderBy('id', 'desc')
            ->first();

        $consecutivo = $ultimo ? (int) substr($ultimo->numero, -5) + 1 : 1;

        return 'COMP-' . now()->format('Ym') . '-' . str_pad($consecutivo, 5, '0', STR_PAD_LEFT);
    }

    public function scopePendientes($query)
    {
        return $query->whereIn('estado', [self::ESTADO_PENDIENTE, self::ESTADO_RECIBIDA_PARCIAL]);
    }

    public function scopeRecibidas($query)
    {
        return $query->where('estado', self::ESTADO_RECIBIDA);
    }

    public function getEstadoLabelAttribute(): string
    {
        return match($this->estado) {
            self::ESTADO_PENDIENTE => 'Pendiente',
            self::ESTADO_RECIBIDA_PARCIAL => 'Recibida Parcial',
            self::ESTADO_RECIBIDA => 'Recibida',
            self::ESTADO_CANCELADA => 'Cancelada',
            default => $this->estado
        };
    }

    public function getEstadoColorAttribute(): string
    {
        return match($this->estado) {
            self::ESTADO_PENDIENTE => 'yellow',
            self::ESTADO_RECIBIDA_PARCIAL => 'orange',
            self::ESTADO_RECIBIDA => 'green',
            self::ESTADO_CANCELADA => 'red',
            default => 'gray'
        };
    }
}
