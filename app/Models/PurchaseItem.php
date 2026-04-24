<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id', 'product_id', 'batch_id', 'cantidad_pedida',
        'cantidad_recibida', 'precio_unitario', 'subtotal', 'fecha_vencimiento'
    ];

    protected $casts = [
        'cantidad_pedida' => 'integer',
        'cantidad_recibida' => 'integer',
        'precio_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'fecha_vencimiento' => 'date',
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function getPendienteAttribute(): int
    {
        return $this->cantidad_pedida - $this->cantidad_recibida;
    }
}
