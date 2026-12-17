<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_number', 'product_id', 'supplier_id', 'quantity', 'current_stock',
        'expiration_date', 'manufacture_date', 'purchase_price', 'is_verified',
        'verified_by', 'verified_at', 'purchase_order_id',
    ];

    protected $casts = [
        'expiration_date' => 'date',
        'manufacture_date' => 'date',
        'verified_at' => 'datetime',
        'purchase_price' => 'decimal:2',
        'is_verified' => 'boolean',
        'quantity' => 'integer',
        'current_stock' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function scopeNotExpired($query)
    {
        return $query->where('expiration_date', '>', now()->toDateString())
                     ->where('current_stock', '>', 0);
    }

    public function scopeOrderByFefo($query)
    {
        return $query->orderBy('expiration_date', 'asc');
    }

    public function getDaysToExpiryAttribute(): int
    {
        return now()->diffInDays($this->expiration_date, false);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiration_date->isPast();
    }

    public function getExpiryStatusAttribute(): string
    {
        $days = $this->days_to_expiry;
        if ($days < 0) return 'vencido';
        if ($days <= 30) return 'critico';
        if ($days <= 90) return 'proximo';
        return 'saludable';
    }

    public function getExpiryStatusColorAttribute(): string
    {
        return match ($this->expiry_status) {
            'vencido' => 'bg-red-600 text-white',
            'critico' => 'bg-red-100 text-red-800',
            'proximo' => 'bg-yellow-100 text-yellow-800',
            'saludable' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getExpiryStatusLabelAttribute(): string
    {
        return match ($this->expiry_status) {
            'vencido' => 'Vencido',
            'critico' => 'Crítico - Vence pronto',
            'proximo' => 'Próximo a vencer',
            'saludable' => 'Saludable',
            default => 'Desconocido',
        };
    }
}
