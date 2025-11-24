<x-admin::layouts>

 <x-slot:title>
    Edit Inventory Settings - {{ $inventory->product->name }}
</x-slot>

<div class="flex flex-col gap-4">

      <x-admin::form
        :action="route('admin.inventory.store')"
        method="POST"
    >

    <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
       

             <!-- Header -->
        <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
            <div class="flex flex-col gap-2">
                <div class="text-sm text-gray-500">
                    <a href="{{ route('admin.dashboard.index') }}" class="hover:text-blue-600">Dashboard</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('admin.inventory.index') }}" class="hover:text-blue-600">Inventory</a>
                    <span class="mx-2">/</span>
                    <span>Edit Settings</span>
                </div>
                
                <div class="text-xl font-bold dark:text-white">
                    Edit Inventory Settings
                </div>
                <div class="text-sm text-gray-500">
                    {{ $inventory->product->name }}
                </div>
            </div>

            <div class="flex items-center gap-x-2.5">
                <button type="submit" class="primary-button">
                    Update Settings
                </button>
                <a href="{{ route('admin.inventory.show', $inventory->id) }}" class="secondary-button">
                    Cancel
                </a>
            </div>
    </div>

        
           <div class="mt-3.5 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            
            <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20">
                <p class="text-sm text-blue-800 dark:text-blue-300">
                    <strong>Note:</strong> This form updates inventory settings only. 
                    To adjust stock quantities, use the "Adjust Stock" feature.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                
                <!-- Current Stock (Read-only) -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Current Stock Quantity
                    </label>
                    <input 
                        type="text" 
                        class="mt-1 w-full rounded-md border-gray-300 bg-gray-100 shadow-sm dark:border-gray-700 dark:bg-gray-800" 
                        value="{{ number_format($inventory->quantity_on_hand, 2) }}"
                        disabled>
                    <p class="mt-1 text-xs text-gray-500">Use "Adjust Stock" to change quantity</p>
                </div>

                <!-- Cost Per Unit -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="cost_per_unit">
                        Cost Per Unit ($) <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="number" 
                        name="cost_per_unit" 
                        id="cost_per_unit"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                        step="0.01"
                        min="0"
                        value="{{ old('cost_per_unit', $inventory->cost_per_unit) }}"
                        required>
                    @error('cost_per_unit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Reorder Level -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="reorder_level">
                        Reorder Level <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="number" 
                        name="reorder_level" 
                        id="reorder_level"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                        step="0.01"
                        min="0"
                        value="{{ old('reorder_level', $inventory->reorder_level) }}"
                        required>
                    <p class="mt-1 text-xs text-gray-500">Alert when stock falls below this level</p>
                    @error('reorder_level')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Reorder Quantity -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="reorder_quantity">
                        Reorder Quantity <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="number" 
                        name="reorder_quantity" 
                        id="reorder_quantity"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                        step="0.01"
                        min="0"
                        value="{{ old('reorder_quantity', $inventory->reorder_quantity) }}"
                        required>
                    <p class="mt-1 text-xs text-gray-500">Suggested quantity to order when low</p>
                    @error('reorder_quantity')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Location -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="location">
                        Storage Location <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="location" 
                        id="location"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                        value="{{ old('location', $inventory->location) }}"
                        required>
                    @error('location')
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
                        rows="3">{{ old('notes', $inventory->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

        </x-admin::form>

 </div>
</x-admin::layouts>
