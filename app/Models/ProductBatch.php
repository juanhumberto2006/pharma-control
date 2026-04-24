<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductBatch extends Model
{
    use HasFactory;

    protected $table = 'product_batches';

    protected $fillable = [
        'product_id', 'batch_id', 'stock_actual', 'stock_reservado'
    ];

    protected $casts = [
        'stock_actual' => 'integer',
        'stock_reservado' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function scopeConStock($query)
    {
        return $query->where('stock_actual', '>', 0);
    }

    public function scopeVigentes($query)
    {
        return $query->whereHas('batch', function ($q) {
            $q->where('estado', 'vigente')
              ->where('expiration_date', '>', now());
        });
    }

    public function scopeFefo($query)
    {
        return $query->join('batches', 'product_batches.batch_id', '=', 'batches.id')
                     ->orderBy('batches.expiration_date', 'asc')
                     ->select('product_batches.*');
    }

    public function getStockDisponibleAttribute(): int
    {
        return max(0, $this->stock_actual - $this->stock_reservado);
    }

    public function getDiasParaVencerAttribute(): ?int
    {
        if (!$this->batch || !$this->batch->expiration_date) {
            return null;
        }
        return now()->diffInDays($this->batch->expiration_date, false);
    }
}
