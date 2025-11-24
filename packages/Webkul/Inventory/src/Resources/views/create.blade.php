<x-admin::layouts>
    <x-slot:title>
        Setup Inventory - {{ $product->name }}
    </x-slot>

   <x-admin::form
        :action="route('admin.inventory.store')"
        method="POST"
    >
        <input type="hidden" name="product_id" value="{{ $product->id }}">

    <div class="flex flex-col gap-4">
        <!-- Header -->
        <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
            <div class="flex flex-col gap-2">
                {{-- <x-admin::breadcrumbs name="inventory" /> --}}
                
                <div class="text-xl font-bold dark:text-white">
                    Setup Inventory: {{ $product->name }}
                </div>
            </div>

            <div class="flex items-center gap-x-2.5">
                <button type="submit" class="primary-button">
                    Create Inventory
                </button>
                <a href="{{ route('admin.inventory.index') }}" class="secondary-button">
                    Cancel
                </a>
            </div>
        </div>

        <!-- Content -->
       <div class="flex gap-2.5 max-xl:flex-wrap">
                <!-- Left: General Inventory Section -->
                <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
                    <div class="box-shadow rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                        <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                          
                        </p>


                        <!-- Initial Stock & Cost Fields (Mirroring Attributes Style) -->
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="quantity_on_hand">
                                     Initial Stock Quantity  <span class="text-red-600">*</span>
                                </label>
                                <input type="number" name="quantity_on_hand" id="quantity_on_hand"
                                       class="mt-1 w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800"
                                       step="0.01" min="0" value="{{ old('quantity_on_hand', 0) }}" required>
                                @error('quantity_on_hand')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="cost_per_unit">
                                      Cost Per Unit ($) <span class="text-red-600">*</span>
                                </label>
                                <input type="number" name="cost_per_unit" id="cost_per_unit"
                                       class="mt-1 w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800"
                                       step="0.01" min="0" value="{{ old('cost_per_unit', 0) }}" required>
                                @error('cost_per_unit')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="location">
                                    Storage Location  <span class="text-red-600">*</span>
                                </label>
                                <input type="text" name="location" id="location"
                                       class="mt-1 w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800"
                                       value="{{ old('location', 'Main Warehouse') }}" required>
                                <p class="mt-1 text-xs text-gray-500">e.g., Main Warehouse, Van #1, Site Storage</p>
                                @error('location')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="notes">
                                     Notes
                                </label>
                                <textarea name="notes" id="notes"
                                          class="mt-1 w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800"
                                          rows="3">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                      
                    </div>
                </div>

                <!-- Right: Reorder Accordion (Mirroring Price Accordion) -->
                <div class="flex w-[360px] max-w-full flex-col gap-2 max-sm:w-full">
                  

                    <x-admin::accordion>
                        <x-slot:header>
                        

                            <div class="flex items-center justify-between">
                                <p class="p-2.5 text-base font-semibold text-gray-800 dark:text-white">
                                 
                                </p>
                            </div>

                        
                        </x-slot>

                        <x-slot:content>
                       

                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="reorder_level">
                                        Reorder Level  <span class="text-red-600">*</span>
                                    </label>
                                    <input type="number" name="reorder_level" id="reorder_level"
                                           class="mt-1 w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800"
                                           step="0.01" min="0" value="{{ old('reorder_level', 10) }}" required>
                                    <p class="mt-1 text-xs text-gray-500">Alert when stock falls below this level</p>
                                    @error('reorder_level')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="reorder_quantity">
                                        Suggested Reorder Quantity <span class="text-red-600">*</span>
                                    </label>
                                    <input type="number" name="reorder_quantity" id="reorder_quantity"
                                           class="mt-1 w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800"
                                           step="0.01" min="0" value="{{ old('reorder_quantity', 20) }}" required>
                                    @error('reorder_quantity')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                          
                        </x-slot>
                    </x-admin::accordion>

                    {!! view_render_event('admin.inventory.create.accordion.after') !!}
                </div>
            </div>
    </div>
    </x-admin::form>
</x-admin::layouts>
