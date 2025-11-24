<x-admin::layouts>
    <x-slot:title>
        Inventory Management
    </x-slot>

    <!-- Header -->
    <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                <div class="text-sm text-gray-500">
            <a href="{{ route('admin.dashboard.index') }}" class="hover:text-blue-600">Dashboard</a>
            <span class="mx-2">/</span>
            <span>Inventory</span>
        </div>
            
            <div class="text-xl font-bold dark:text-white">
                Inventory Management
            </div>
        </div>

        <div class="flex items-center gap-x-2.5">
            <a href="{{ route('admin.inventory.reports.low-stock') }}" class="primary-button">
                Low Stock Report
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="mt-3.5">
        <!-- Filter Tabs -->
        <div class="mb-4 flex gap-2 border-b border-gray-200 dark:border-gray-800">
            <a href="{{ route('admin.inventory.index', ['filter' => 'all']) }}" 
               class="px-4 py-2 {{ $filter === 'all' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600' }}">
                All Products
            </a>
            <a href="{{ route('admin.inventory.index', ['filter' => 'low_stock']) }}" 
               class="px-4 py-2 {{ $filter === 'low_stock' ? 'border-b-2 border-orange-600 text-orange-600' : 'text-gray-600' }}">
                Low Stock
            </a>
            <a href="{{ route('admin.inventory.index', ['filter' => 'out_of_stock']) }}" 
               class="px-4 py-2 {{ $filter === 'out_of_stock' ? 'border-b-2 border-red-600 text-red-600' : 'text-gray-600' }}">
                Out of Stock
            </a>
            <a href="{{ route('admin.inventory.index', ['filter' => 'no_inventory']) }}" 
               class="px-4 py-2 {{ $filter === 'no_inventory' ? 'border-b-2 border-gray-600 text-gray-600' : 'text-gray-600' }}">
                No Inventory Setup
            </a>
        </div>

        <!-- Inventory Table -->
        <div class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-950">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">Product</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">SKU</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">Location</th>
                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">On Hand</th>
                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">Available</th>
                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">Reorder Level</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">Status</th>
                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">Value</th>
                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse($inventoryData as $item)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-950">
                                <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-300">
                                    {{ $item['product']->name }}
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $item['product']->sku ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                    @if($item['has_inventory'])
                                        {{ $item['inventory']->location }}
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right text-sm text-gray-800 dark:text-gray-300">
                                    @if($item['has_inventory'])
                                        {{ number_format($item['inventory']->quantity_on_hand, 2) }}
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right text-sm text-gray-800 dark:text-gray-300">
                                    @if($item['has_inventory'])
                                        {{ number_format($item['inventory']->quantity_available, 2) }}
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right text-sm text-gray-600 dark:text-gray-400">
                                    @if($item['has_inventory'])
                                        {{ number_format($item['inventory']->reorder_level, 2) }}
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    @if($item['has_inventory'])
                                        @if($item['inventory']->status === 'out_of_stock')
                                            <span class="rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-800">
                                                Out of Stock
                                            </span>
                                        @elseif($item['inventory']->status === 'low_stock')
                                            <span class="rounded-full bg-orange-100 px-2 py-1 text-xs font-semibold text-orange-800">
                                                Low Stock
                                            </span>
                                        @else
                                            <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">
                                                In Stock
                                            </span>
                                        @endif
                                    @else
                                        <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800">
                                            Not Setup
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right text-sm font-medium text-gray-800 dark:text-gray-300">
                                    @if($item['has_inventory'])
                                        ${{ number_format($item['inventory']->total_value, 2) }}
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex justify-center gap-2">
                                        @if($item['has_inventory'])
                                            <a href="{{ route('admin.inventory.show', $item['inventory']->id) }}" 
                                               class="rounded bg-blue-600 px-3 py-1 text-xs font-semibold text-white hover:bg-blue-700">
                                                View
                                            </a>
                                            <a href="{{ route('admin.inventory.adjust', $item['inventory']->id) }}" 
                                               class="rounded bg-gray-600 px-3 py-1 text-xs font-semibold text-white hover:bg-gray-700">
                                                Adjust
                                            </a>
                                        @else
                                            <a href="{{ route('admin.inventory.create', $item['product']->id) }}" 
                                               class="rounded bg-green-600 px-3 py-1 text-xs font-semibold text-white hover:bg-green-700">
                                                Setup
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-8 text-center text-sm text-gray-500">
                                    No inventory records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin::layouts>
