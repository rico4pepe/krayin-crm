<?php

namespace Webkul\Inventory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductInventory extends Model
{
    protected $table = 'product_inventory';

    protected $fillable = [
        'product_id',
        'quantity_on_hand',
        'quantity_reserved',
        'reorder_level',
        'reorder_quantity',
        'cost_per_unit',
        'total_value',
        'location',
        'last_restock_date',
        'notes',
    ];

    protected $casts = [
        'quantity_on_hand'  => 'decimal:2',
        'quantity_reserved' => 'decimal:2',
        'reorder_level'     => 'decimal:2',
        'reorder_quantity'  => 'decimal:2',
        'cost_per_unit'     => 'decimal:2',
        'total_value'       => 'decimal:2',
        'last_restock_date' => 'date',
    ];

    /**
     * Get the product that owns this inventory.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(\Webkul\Product\Models\Product::class);
    }

    /**
     * Get all stock movements for this inventory.
     */
    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Get available quantity (on hand - reserved).
     */
    public function getQuantityAvailableAttribute(): float
    {
        return $this->quantity_on_hand - $this->quantity_reserved;
    }

    /**
     * Check if stock needs reordering.
     */
    public function needsReorder(): bool
    {
        return $this->quantity_available <= $this->reorder_level;
    }

    /**
     * Get stock status.
     */
    public function getStatusAttribute(): string
    {
        if ($this->quantity_on_hand <= 0) {
            return 'out_of_stock';
        }

        if ($this->needsReorder()) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    /**
     * Get status label for display.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'out_of_stock' => 'Out of Stock',
            'low_stock'    => 'Low Stock',
            'in_stock'     => 'In Stock',
            default        => 'Unknown',
        };
    }

    /**
     * Get status color for UI.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'out_of_stock' => 'red',
            'low_stock'    => 'orange',
            'in_stock'     => 'green',
            default        => 'gray',
        };
    }

    /**
     * Calculate and update total value.
     */
    public function updateTotalValue(): void
    {
        $this->total_value = $this->quantity_on_hand * $this->cost_per_unit;
        $this->save();
    }
}
