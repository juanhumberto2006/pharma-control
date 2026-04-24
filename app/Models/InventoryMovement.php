<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'batch_id', 'type', 'previous_quantity', 
        'quantity_moved', 'new_quantity', 'reference_document',
        'user_id', 'reason'
    ];

    protected $casts = [
        'previous_quantity' => 'integer',
        'quantity_moved' => 'integer',
        'new_quantity' => 'integer',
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

    public static function record($productId, $batchId, $type, $previousQty, $movedQty, $newQty, $reason = null)
    {
        return self::create([
            'product_id' => $productId,
            'batch_id' => $batchId,
            'type' => $type,
            'previous_quantity' => $previousQty,
            'quantity_moved' => $movedQty,
            'new_quantity' => $newQty,
            'user_id' => auth()->id(),
            'reason' => $reason,
        ]);
    }
}
