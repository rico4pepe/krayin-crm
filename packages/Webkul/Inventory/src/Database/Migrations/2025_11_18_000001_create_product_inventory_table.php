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
        Schema::create('product_inventory', function (Blueprint $table) {
            $table->id();
            
            // Link to Krayin's products table
            $table->unsignedInteger('product_id');
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('cascade');
            
            // Stock tracking
            $table->decimal('quantity_on_hand', 12, 2)->default(0);
            $table->decimal('quantity_reserved', 12, 2)->default(0)->comment('Reserved for scheduled jobs');
            
            // Reorder management
            $table->decimal('reorder_level', 12, 2)->default(0)->comment('Alert when stock falls below this');
            $table->decimal('reorder_quantity', 12, 2)->default(0)->comment('Suggested reorder quantity');
            
            // Cost tracking
            $table->decimal('cost_per_unit', 12, 2)->default(0);
            $table->decimal('total_value', 12, 2)->default(0)->comment('quantity_on_hand * cost_per_unit');
            
            // Location (simple text field for now)
            $table->string('location')->default('Main Warehouse');
            
            // Metadata
            $table->date('last_restock_date')->nullable();
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('product_id');
            $table->index('location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_inventory');
    }
};
