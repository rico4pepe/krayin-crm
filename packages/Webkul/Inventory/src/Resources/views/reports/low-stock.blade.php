<x-admin::layouts>
    <x-slot:title>
        Low Stock Report
    </x-slot>

    <!-- Header -->
    <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
        <div class="flex flex-col gap-2">
            <div class="text-sm text-gray-500">
                <a href="{{ route('admin.dashboard.index') }}" class="hover:text-blue-600">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('admin.inventory.index') }}" class="hover:text-blue-600">Inventory</a>
                <span class="mx-2">/</span>
                <span>Low Stock Report</span>
            </div>
            
            <div class="text-xl font-bold dark:text-white">
                Low Stock Report
            </div>
            <div class="text-sm text-gray-500">
                Products that need reordering
            </div>
        </div>

        <div class="flex items-center gap-x-2.5">
            <a href="{{ route('admin.inventory.index') }}" class="secondary-button">
                Back to Inventory
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="mt-3.5">
        @if($lowStock->count() > 0)
            <!-- Alert -->
            <div class="mb-4 rounded-lg border border-orange-200 bg-orange-50 p-4 dark:border-orange-800 dark:bg-orange-900/20">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-orange-800 dark:text-orange-300">
                            ⚠️ {{ $lowStock->count() }} product(s) need reordering!
                        </h3>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-950">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">Product</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">SKU</th>
                                <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">Current Stock</th>
                                <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">Reorder Level</th>
                                <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">Suggested Order</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">Status</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">Location</th>
                                <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @foreach($lowStock as $item)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-950">
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-300">
                                        {{ $item->product->name }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                        {{ $item->product->sku ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm font-bold text-red-600">
                                        {{ number_format($item->quantity_on_hand, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm text-gray-600 dark:text-gray-400">
                                        {{ number_format($item->reorder_level, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm text-gray-800 dark:text-gray-300">
                                        <div class="font-medium">{{ number_format($item->reorder_quantity, 2) }} units</div>
                                        <div class="text-xs text-gray-500">
                                            (≈ ${{ number_format($item->reorder_quantity * $item->cost_per_unit, 2) }})
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        @if($item->quantity_on_hand <= 0)
                                            <span class="rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-800">
                                                Out of Stock
                                            </span>
                                        @else
                                            <span class="rounded-full bg-orange-100 px-2 py-1 text-xs font-semibold text-orange-800">
                                                Low Stock
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                        {{ $item->location }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('admin.inventory.adjust', $item->id) }}" 
                                               class="rounded bg-green-600 px-3 py-1 text-xs font-semibold text-white hover:bg-green-700">
                                                Restock
                                            </a>
                                            <a href="{{ route('admin.inventory.show', $item->id) }}" 
                                               class="rounded bg-blue-600 px-3 py-1 text-xs font-semibold text-white hover:bg-blue-700">
                                                View
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t-2 border-gray-300 bg-gray-50 dark:border-gray-700 dark:bg-gray-950">
                            <tr>
                                <td colspan="4" class="px-4 py-3 text-right text-sm font-bold text-gray-800 dark:text-gray-300">
                                    Total Estimated Reorder Cost:
                                </td>
                                <td colspan="4" class="px-4 py-3 text-right text-lg font-bold text-blue-600">
                                    ${{ number_format($lowStock->sum(function($item) {
                                        return $item->reorder_quantity * $item->cost_per_unit;
                                    }), 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @else
            <!-- Success Message -->
            <div class="rounded-lg border border-green-200 bg-green-50 p-6 text-center dark:border-green-800 dark:bg-green-900/20">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-green-100 dark:bg-green-900">
                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h3 class="mb-2 text-lg font-semibold text-green-800 dark:text-green-300">
                    ✓ All products are adequately stocked!
                </h3>
                <p class="text-sm text-green-700 dark:text-green-400">
                    No items currently need reordering.
                </p>
            </div>
        @endif
    </div>
</x-admin::layouts>
