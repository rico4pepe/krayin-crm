<?php

namespace Webkul\Inventory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id',
        'product_inventory_id',
        'type',
        'quantity',
        'direction',
        'quantity_before',
        'quantity_after',
        'reference_type',
        'reference_id',
        'cost_per_unit',
        'total_cost',
        'user_id',
        'location_from',
        'location_to',
        'notes',
    ];

    protected $casts = [
        'quantity'        => 'decimal:2',
        'quantity_before' => 'decimal:2',
        'quantity_after'  => 'decimal:2',
        'cost_per_unit'   => 'decimal:2',
        'total_cost'      => 'decimal:2',
    ];

    /**
     * Get the product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(\Webkul\Product\Models\Product::class);
    }

    /**
     * Get the inventory record.
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(ProductInventory::class, 'product_inventory_id');
    }

    /**
     * Get the user who made this movement.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\Webkul\User\Models\User::class);
    }

    /**
     * Get the reference (activity, quote, etc.).
     */
    public function reference()
    {
        if (! $this->reference_type || ! $this->reference_id) {
            return null;
        }

        $modelClass = $this->getReferencedModel();

        return $modelClass ? $modelClass::find($this->reference_id) : null;
    }

    /**
     * Get the model class for the reference.
     */
    protected function getReferencedModel(): ?string
    {
        return match ($this->reference_type) {
            'activity' => \Webkul\Activity\Models\Activity::class,
            'quote'    => \Webkul\Quote\Models\Quote::class,
            default    => null,
        };
    }

    /**
     * Get formatted type for display.
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'purchase'   => 'Purchase',
            'adjustment' => 'Manual Adjustment',
            'usage'      => 'Used on Job',
            'transfer'   => 'Transfer',
            'return'     => 'Return/Damaged',
            'initial'    => 'Initial Stock',
            default      => ucfirst($this->type),
        };
    }
}
