<x-admin::layouts>
    <x-slot:title>
        Adjust Stock - {{ $inventory->product->name }}
    </x-slot>


<div class="flex flex-col gap-4">
<x-admin::form
        :action="route('admin.inventory.store')"
        method="POST"
    >
        <!-- Header -->
        <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
            <div class="flex flex-col gap-2">
                <div class="text-sm text-gray-500">
                    <a href="{{ route('admin.dashboard.index') }}" class="hover:text-blue-600">Dashboard</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('admin.inventory.index') }}" class="hover:text-blue-600">Inventory</a>
                    <span class="mx-2">/</span>
                    <span>Adjust Stock</span>
                </div>
                
                <div class="text-xl font-bold dark:text-white">
                    Adjust Stock
                </div>
                <div class="text-sm text-gray-500">
                    {{ $inventory->product->name }}
                </div>
        </div>

            <div class="flex items-center gap-x-2.5">
                <button type="submit" class="primary-button">
                    Apply Adjustment
                </button>
                <a href="{{ route('admin.inventory.show', $inventory->id) }}" class="secondary-button">
                    Cancel
                </a>
            </div>
        </div>

        <!-- Content -->
        <div class="mt-3.5 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            
            <!-- Current Stock Info -->
            <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
                <div class="grid grid-cols-1 gap-2 md:grid-cols-3">
                    <div>
                        <span class="text-sm font-medium text-blue-800 dark:text-blue-300">Current Stock:</span>
                        <span class="ml-2 text-sm font-bold text-blue-900 dark:text-blue-200">
                            {{ number_format($inventory->quantity_on_hand, 2) }} units
                        </span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-blue-800 dark:text-blue-300">Available:</span>
                        <span class="ml-2 text-sm font-bold text-blue-900 dark:text-blue-200">
                            {{ number_format($inventory->quantity_available, 2) }} units
                        </span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-blue-800 dark:text-blue-300">Location:</span>
                        <span class="ml-2 text-sm font-bold text-blue-900 dark:text-blue-200">
                            {{ $inventory->location }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                
                <!-- Adjustment Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="adjustment_type">
                        Adjustment Type <span class="text-red-600">*</span>
                    </label>
                    <select 
                        name="adjustment_type" 
                        id="adjustment_type" 
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                        required>
                        <option value="">-- Select Type --</option>
                        <option value="add" {{ old('adjustment_type') === 'add' ? 'selected' : '' }}>
                            Add Stock (Stock In)
                        </option>
                        <option value="remove" {{ old('adjustment_type') === 'remove' ? 'selected' : '' }}>
                            Remove Stock (Stock Out)
                        </option>
                    </select>
                    @error('adjustment_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Quantity -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="quantity">
                        Quantity <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="number" 
                        name="quantity" 
                        id="quantity"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                        step="0.01"
                        min="0.01"
                        value="{{ old('quantity') }}"
                        required>
                    @error('quantity')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Reason -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="reason">
                        Reason <span class="text-red-600">*</span>
                    </label>
                    <select 
                        name="reason" 
                        id="reason" 
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                        required>
                        <option value="">-- Select Reason --</option>
                        <option value="purchase" {{ old('reason') === 'purchase' ? 'selected' : '' }}>
                            Purchase (Stock received from supplier)
                        </option>
                        <option value="adjustment" {{ old('reason') === 'adjustment' ? 'selected' : '' }}>
                            Manual Adjustment (Correction)
                        </option>
                        <option value="usage" {{ old('reason') === 'usage' ? 'selected' : '' }}>
                            Used on Job
                        </option>
                        <option value="return" {{ old('reason') === 'return' ? 'selected' : '' }}>
                            Return to Supplier
                        </option>
                        <option value="damage" {{ old('reason') === 'damage' ? 'selected' : '' }}>
                            Damaged/Lost
                        </option>
                    </select>
                    @error('reason')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cost Per Unit (for purchases) -->
                <div id="cost_field" style="display: none;">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="cost_per_unit">
                        Cost Per Unit ($)
                    </label>
                    <input 
                        type="number" 
                        name="cost_per_unit" 
                        id="cost_per_unit"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                        step="0.01"
                        min="0"
                        value="{{ old('cost_per_unit', $inventory->cost_per_unit) }}">
                    <p class="mt-1 text-xs text-gray-500">Update cost if price changed from last purchase</p>
                    @error('cost_per_unit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="notes">
                        Notes
                    </label>
                    <textarea 
                        name="notes" 
                        id="notes"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800"
                        rows="3"
                        placeholder="Additional details about this adjustment...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>
    </x-admin::form>
</div>

    <script>
        // Show cost field only for purchase reason
        document.getElementById('reason').addEventListener('change', function() {
            const costField = document.getElementById('cost_field');
            costField.style.display = this.value === 'purchase' ? 'block' : 'none';
        });

        // Trigger on page load if reason already selected
        if (document.getElementById('reason').value === 'purchase') {
            document.getElementById('cost_field').style.display = 'block';
        }
    </script>
</x-admin::layouts>
