<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            
            // Link to product and inventory
            $table->unsignedInteger('product_id');
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('cascade');
            
            $table->unsignedBigInteger('product_inventory_id');
            $table->foreign('product_inventory_id')
                  ->references('id')
                  ->on('product_inventory')
                  ->onDelete('cascade');
            
            // Movement details
            $table->enum('type', [
                'purchase',      // Stock added from supplier
                'adjustment',    // Manual stock adjustment
                'usage',         // Used on a job
                'transfer',      // Moved between locations
                'return',        // Returned/damaged
                'initial'        // Initial stock entry
            ]);
            
            $table->decimal('quantity', 12, 2);
            $table->enum('direction', ['in', 'out']); // Stock in or out
            
            // Before/after snapshot
            $table->decimal('quantity_before', 12, 2);
            $table->decimal('quantity_after', 12, 2);
            
            // Reference to source (job, activity, etc.)
            $table->string('reference_type')->nullable(); // activity, quote, manual
            $table->unsignedInteger('reference_id')->nullable();
            
            // Cost at time of movement
            $table->decimal('cost_per_unit', 12, 2)->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);
            
            // Who made the change
            $table->unsignedInteger('user_id')->nullable();
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
            
            // Additional info
            $table->string('location_from')->nullable();
            $table->string('location_to')->nullable();
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('product_id');
            $table->index('type');
            $table->index(['reference_type', 'reference_id']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};