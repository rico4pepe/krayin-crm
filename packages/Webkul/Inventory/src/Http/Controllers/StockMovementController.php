<?php
namespace Webkul\Inventory\Http\Controllers;

use Illuminate\Routing\Controller;
use Webkul\Inventory\Models\ProductInventory;

class StockMovementController extends Controller
{
    /**
     * Display stock movement history.
     */
    public function index($inventoryId)
    {
        $inventory = ProductInventory::with('product')->findOrFail($inventoryId);
        
        $movements = $inventory->movements()
            ->with('user')
            ->latest()
            ->paginate(50);
        
        return view('inventory::movements.index', compact('inventory', 'movements'));
    }
}

