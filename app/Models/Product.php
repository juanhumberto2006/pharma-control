<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_code', 'name', 'description', 'presentation', 'category_id',
        'unit_price', 'cost_price', 'min_stock', 'max_stock', 'barcode',
        'requires_prescription', 'is_active',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'requires_prescription' => 'boolean',
        'is_active' => 'boolean',
        'min_stock' => 'integer',
        'max_stock' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }

    public function saleDetails(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function activeBatches()
    {
        return $this->batches()
            ->where('current_stock', '>', 0)
            ->where('expiration_date', '>', now()->toDateString())
            ->orderBy('expiration_date', 'asc');
    }

    public function getTotalStockAttribute(): int
    {
        // Use pre-loaded sum if available (from withSum)
        if (isset($this->attributes['total_stock_sum'])) {
            return (int) $this->attributes['total_stock_sum'];
        }
        // Fallback: query active batches sum directly
        return (int) $this->batches()
            ->where('current_stock', '>', 0)
            ->where('expiration_date', '>', now()->toDateString())
            ->sum('current_stock');
    }

    public function getStockStatusAttribute(): string
    {
        $stock = $this->total_stock;
        if ($stock <= 0) return 'sin_stock';
        if ($stock <= $this->min_stock) return 'critico';
        if ($stock <= $this->min_stock * 2) return 'reorden';
        return 'optimo';
    }

    public function getStockStatusLabelAttribute(): string
    {
        return match ($this->stock_status) {
            'sin_stock' => 'Sin Stock',
            'critico' => 'Stock Crítico',
            'reorden' => 'Reordenar Pronto',
            'optimo' => 'Óptimo',
            default => 'Desconocido',
        };
    }

    public function getStockStatusColorAttribute(): string
    {
        return match ($this->stock_status) {
            'sin_stock' => 'bg-red-100 text-red-800',
            'critico' => 'bg-red-100 text-red-800',
            'reorden' => 'bg-yellow-100 text-yellow-800',
            'optimo' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getNextExpiringBatchAttribute(): ?Batch
    {
        return $this->activeBatches()->first();
    }
}
