<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'batch_id', 'user_id',
        'quantity_before', 'quantity_after', 'adjustment',
        'reason', 'notes',
    ];

    protected $casts = [
        'quantity_before' => 'integer',
        'quantity_after' => 'integer',
        'adjustment' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getReasonLabelAttribute(): string
    {
        return match ($this->reason) {
            'merma' => 'Merma',
            'robo' => 'Robo/Pérdida',
            'vencimiento' => 'Vencimiento',
            'conteo_fisico' => 'Conteo Físico',
            'donacion' => 'Donación',
            'otro' => 'Otro',
            default => 'Desconocido',
        };
    }
}
