<?php
namespace Webkul\Inventory\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Inventory\Models\ProductInventory;
use Webkul\Inventory\Models\StockMovement;

class InventoryController extends Controller
{
    public function __construct(
        protected ProductRepository $productRepository
    ) {}

    /**
     * Display inventory listing.
     */
    public function index(Request $request)
    {
        // Get all products with their inventory
        $products = $this->productRepository->all();
        
        $inventoryData = [];
        
        foreach ($products as $product) {
            $inventory = ProductInventory::where('product_id', $product->id)->first();
            
            $inventoryData[] = [
                'product' => $product,
                'inventory' => $inventory,
                'has_inventory' => $inventory !== null,
            ];
        }
        
        // Filter options
        $filter = $request->get('filter', 'all');
        
        if ($filter === 'low_stock') {
            $inventoryData = array_filter($inventoryData, function($item) {
                return $item['inventory'] && $item['inventory']->needsReorder();
            });
        } elseif ($filter === 'out_of_stock') {
            $inventoryData = array_filter($inventoryData, function($item) {
                return $item['inventory'] && $item['inventory']->quantity_on_hand <= 0;
            });
        } elseif ($filter === 'no_inventory') {
            $inventoryData = array_filter($inventoryData, function($item) {
                return !$item['has_inventory'];
            });
        }
        
        return view('inventory::index', compact('inventoryData', 'filter'));
    }

    /**
     * Show single product inventory details.
     */
    public function show($id)
    {
        $inventory = ProductInventory::with(['product', 'movements' => function($query) {
            $query->latest()->limit(20);
        }])->findOrFail($id);
        
        return view('inventory::show', compact('inventory'));
    }

    /**
     * Show form to create initial inventory for a product.
     */
    public function create($productId)
    {
        $product = $this->productRepository->find($productId);
        
        if (!$product) {
            return redirect()->route('admin.inventory.index')
                           ->with('error', 'Product not found.');
        }
        
        // Check if inventory already exists
        $existing = ProductInventory::where('product_id', $productId)->first();
        
        if ($existing) {
            return redirect()->route('admin.inventory.show', $existing->id)
                           ->with('info', 'Inventory already exists for this product.');
        }
        
        return view('inventory::create', compact('product'));
    }

    /**
     * Store initial inventory.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity_on_hand' => 'required|numeric|min:0',
            'reorder_level' => 'required|numeric|min:0',
            'reorder_quantity' => 'required|numeric|min:0',
            'cost_per_unit' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Create inventory record
            $inventory = ProductInventory::create([
                'product_id' => $validated['product_id'],
                'quantity_on_hand' => $validated['quantity_on_hand'],
                'reorder_level' => $validated['reorder_level'],
                'reorder_quantity' => $validated['reorder_quantity'],
                'cost_per_unit' => $validated['cost_per_unit'],
                'location' => $validated['location'],
                'notes' => $validated['notes'] ?? null,
                'last_restock_date' => now(),
            ]);
            
            $inventory->updateTotalValue();
            
            // Record initial stock movement
            if ($validated['quantity_on_hand'] > 0) {
                StockMovement::create([
                    'product_id' => $inventory->product_id,
                    'product_inventory_id' => $inventory->id,
                    'type' => 'initial',
                    'quantity' => $validated['quantity_on_hand'],
                    'direction' => 'in',
                    'quantity_before' => 0,
                    'quantity_after' => $validated['quantity_on_hand'],
                    'cost_per_unit' => $validated['cost_per_unit'],
                    'total_cost' => $validated['quantity_on_hand'] * $validated['cost_per_unit'],
                    'user_id' => auth()->id(),
                    'location_to' => $validated['location'],
                    'notes' => 'Initial stock entry',
                ]);
            }
            
            DB::commit();
            
            return redirect()->route('admin.inventory.show', $inventory->id)
                           ->with('success', 'Inventory created successfully.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Failed to create inventory: ' . $e->getMessage());
        }
    }

    /**
     * Show form to edit inventory settings.
     */
    public function edit($id)
    {
        $inventory = ProductInventory::with('product')->findOrFail($id);
        
        return view('inventory::edit', compact('inventory'));
    }

    /**
     * Update inventory settings (not stock quantity).
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'reorder_level' => 'required|numeric|min:0',
            'reorder_quantity' => 'required|numeric|min:0',
            'cost_per_unit' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);
        
        $inventory = ProductInventory::findOrFail($id);
        
        $inventory->update($validated);
        $inventory->updateTotalValue();
        
        return redirect()->route('admin.inventory.show', $inventory->id)
                       ->with('success', 'Inventory settings updated successfully.');
    }

    /**
     * Show stock adjustment form.
     */
    public function adjustForm($id)
    {
        $inventory = ProductInventory::with('product')->findOrFail($id);
        
        return view('inventory::adjust', compact('inventory'));
    }

    /**
     * Process stock adjustment.
     */
    public function adjust(Request $request, $id)
    {
        $validated = $request->validate([
            'adjustment_type' => 'required|in:add,remove',
            'quantity' => 'required|numeric|min:0.01',
            'reason' => 'required|in:purchase,adjustment,usage,return,damage',
            'notes' => 'nullable|string|max:1000',
            'cost_per_unit' => 'nullable|numeric|min:0',
        ]);
        
        $inventory = ProductInventory::findOrFail($id);
        
        DB::beginTransaction();
        
        try {
            $quantity = $validated['quantity'];
            $quantityBefore = $inventory->quantity_on_hand;
            
            // Determine movement type and direction
            $direction = $validated['adjustment_type'] === 'add' ? 'in' : 'out';
            $type = $validated['reason'];
            
            // Calculate new quantity
            if ($direction === 'in') {
                $quantityAfter = $quantityBefore + $quantity;
            } else {
                // Check if we have enough stock
                if ($quantityBefore < $quantity) {
                    return redirect()->back()
                                   ->with('error', 'Insufficient stock. Available: ' . $quantityBefore);
                }
                $quantityAfter = $quantityBefore - $quantity;
            }
            
            // Update inventory
            $inventory->quantity_on_hand = $quantityAfter;
            
            // Update cost if provided (for purchases)
            if ($validated['cost_per_unit'] && $direction === 'in') {
                $inventory->cost_per_unit = $validated['cost_per_unit'];
                $inventory->last_restock_date = now();
            }
            
            $inventory->save();
            $inventory->updateTotalValue();
            
            // Record movement
            StockMovement::create([
                'product_id' => $inventory->product_id,
                'product_inventory_id' => $inventory->id,
                'type' => $type,
                'quantity' => $quantity,
                'direction' => $direction,
                'quantity_before' => $quantityBefore,
                'quantity_after' => $quantityAfter,
                'cost_per_unit' => $validated['cost_per_unit'] ?? $inventory->cost_per_unit,
                'total_cost' => $quantity * ($validated['cost_per_unit'] ?? $inventory->cost_per_unit),
                'user_id' => auth()->id(),
                'location_to' => $direction === 'in' ? $inventory->location : null,
                'location_from' => $direction === 'out' ? $inventory->location : null,
                'notes' => $validated['notes'],
            ]);
            
            DB::commit();
            
            $message = $direction === 'in' 
                ? "Added {$quantity} units to stock" 
                : "Removed {$quantity} units from stock";
            
            return redirect()->route('admin.inventory.show', $inventory->id)
                           ->with('success', $message);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Failed to adjust stock: ' . $e->getMessage());
        }
    }

    /**
     * Low stock report.
     */
    public function lowStockReport()
    {
        $lowStock = ProductInventory::with('product')
            ->whereRaw('quantity_on_hand <= reorder_level')
            ->orderBy('quantity_on_hand', 'asc')
            ->get();
        
        return view('inventory::reports.low-stock', compact('lowStock'));
    }
}
