<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_number', 'user_id', 'cash_register_id', 'patient_name', 'patient_id',
        'patient_id_ref', 'prescription_id', 'subtotal', 'tax', 'discount',
        'total', 'payment_method', 'status',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function cashRegister(): BelongsTo
    {
        return $this->belongsTo(CashRegister::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id_ref');
    }

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    /**
     * Siguiente número de venta consecutivo (VNT-000001, VNT-000002...).
     * Se basa en el último número emitido, no en el conteo, para no repetir.
     */
    public static function nextNumber(): string
    {
        $last = static::where('sale_number', 'like', 'VNT-%')
            ->orderByDesc('id')
            ->value('sale_number');

        $next = $last ? ((int) substr($last, 4)) + 1 : 1;

        return 'VNT-' . str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'efectivo' => 'Efectivo',
            'tarjeta' => 'Tarjeta',
            'transferencia' => 'Transferencia',
            default => 'Desconocido',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'completada' => 'Completada',
            'anulada' => 'Anulada',
            'pendiente' => 'Pendiente',
            default => 'Desconocido',
        };
    }
}
