<x-admin::layouts>
    <!-- Page Title -->
  <x-slot:title>
         {{ $inventory->product->name }} - Inventory Details
    </x-slot>



    <div class="flex flex-col gap-4">
        <!-- Header -->
        <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
            <div class="flex flex-col gap-2">
               

                <div class="flex flex-col gap-2">
            <div class="text-sm text-gray-500">
                <a href="{{ route('admin.dashboard.index') }}" class="hover:text-blue-600">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('admin.inventory.index') }}" class="hover:text-blue-600">Inventory</a>
                <span class="mx-2">/</span>
                <span>{{ $inventory->product->name }}</span>
            </div>

              
                
                <div class="text-xl font-bold dark:text-white">
                  {{ $inventory->product->name }}
                </div>

                <p class="text-sm text-gray-600 dark:text-gray-400">
                    SKU: {{ $inventory->product->sku ?? 'N/A' }}
                </p>
            </div>

            <div class="flex items-center gap-x-2.5">
               

                <!-- Action Buttons -->
                <a href="{{ route('admin.inventory.adjust', $inventory->id) }}" class="primary-button">
                     Adjust Stock
                </a>
                <a href="{{ route('admin.inventory.edit', $inventory->id) }}" class="secondary-button">
                       Edit Settings
                </a>
                <a href="{{ route('admin.inventory.movements', $inventory->id) }}" class="secondary-button">
                     View History
                </a>
            </div>
        </div>

        <!-- Content Layout -->
        <div class="flex gap-2.5 max-xl:flex-wrap">
            <!-- Left: Stock Status & Details -->
            <div class="flex flex-1 flex-col gap-2 max-xl:flex-auto">
              

                <!-- Stock Status Card -->
                <div class="box-shadow rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                           Stock Status
                        </p>
                        <span class="px-2 py-1 rounded-full text-xs font-medium badge badge-{{ $inventory->status_color }}{ $inventory->status_color }}">
                            {{ $inventory->status_label }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex flex-col items-center p-4 bg-gray-50 rounded-lg dark:bg-gray-800">
                            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($inventory->quantity_on_hand, 2) }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Quantity on Hand</div>
                        </div>
                        <div class="flex flex-col items-center p-4 bg-gray-50 rounded-lg dark:bg-gray-800">
                            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($inventory->quantity_reserved, 2) }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Reserved</div>
                        </div>
                        <div class="flex flex-col items-center p-4 bg-gray-50 rounded-lg dark:bg-gray-800">
                            <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ number_format($inventory->quantity_available, 2) }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Available</div>
                        </div>
                        <div class="flex flex-col items-center p-4 bg-gray-50 rounded-lg dark:bg-gray-800">
                            <div class="text-2xl font-bold text-gray-900 dark:text-white">${{ number_format($inventory->total_value, 2) }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Total Value</div>
                        </div>
                    </div>
                </div>


                <!-- Inventory Details Card -->
                <div class="box-shadow rounded-lg border border-gray-200 bg-white p-4 mt-4 dark:border-gray-800 dark:bg-gray-900">
                    <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        Inventory Details
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                               Storage Location:
                            </label>
                            <p class="text-gray-900 dark:text-white">{{ $inventory->location }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Cost Per Unit:
                            </label>
                            <p class="text-gray-900 dark:text-white">${{ number_format($inventory->cost_per_unit, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Reorder Level:
                            </label>
                            <p class="text-gray-900 dark:text-white">{{ number_format($inventory->reorder_level, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Reorder Quantity:
                            </label>
                            <p class="text-gray-900 dark:text-white">{{ number_format($inventory->reorder_quantity, 2) }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                               Last Restocked:
                            </label>
                            <p class="text-gray-900 dark:text-white">
                                @if($inventory->last_restock_date)
                                    {{ $inventory->last_restock_date->format('M d, Y') }}
                                    <span class="text-gray-500 dark:text-gray-400 ml-2">
                                        ({{ $inventory->last_restock_date->diffForHumans() }})
                                    </span>
                                @else
                                    <span class="text-gray-500 dark:text-gray-400">@lang('inventory::app.admin.inventory.show.never')</span>
                                @endif
                            </p>
                        </div>
                        @if($inventory->notes)
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Notes:
                            </label>
                            <p class="text-gray-900 dark:text-white">{{ $inventory->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>

             
            </div>

            <!-- Right: Recent Movements (If Applicable) -->
            @if($inventory->movements->count() > 0)
            <div class="flex w-[360px] max-w-full flex-col gap-2 max-sm:w-full">
           

                <div class="box-shadow rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-base font-semibold text-gray-800 dark:text-white">
                            Recent Stock Movements
                        </p>
                        <a href="{{ route('admin.inventory.movements', $inventory->id) }}" class="text-sm text-blue-600 hover:text-blue-500 dark:text-blue-400">
                           View All
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full table-auto border-collapse">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-800">
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Date
                                    </th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                       Type
                                    </th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                       Quantity
                                    </th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                       Before
                                    </th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                       After
                                    </th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        User
                                    </th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                       Notes
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-900 dark:divide-gray-700">
                                @foreach($inventory->movements->take(5) as $movement) {{-- Limit to 5 for sidebar --}}
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">
                                        {{ $movement->created_at->format('M d, Y H:i') }}
                                    </td>
                                    <td class="px-4 py-2 text-sm">
                                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $movement->direction === 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} dark:{{ $movement->direction === 'in' ? 'bg-green-900 text-green-100' : 'bg-red-900 text-red-100' }}">
                                            {{ $movement->type_label }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">
                                        {{ $movement->direction === 'in' ? '+' : '-' }}{{ number_format($movement->quantity, 2) }}
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">
                                        {{ number_format($movement->quantity_before, 2) }}
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">
                                        {{ number_format($movement->quantity_after, 2) }}
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">
                                        {{ $movement->user->name ?? 'System' }}
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">
                                        {{ $movement->notes ?? '-' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            @endif
        </div>

        <!-- Reorder Alert -->
        @if($inventory->needsReorder())
        <div class="mt-4 p-4 rounded-lg border border-yellow-200 bg-yellow-50 dark:border-yellow-800 dark:bg-yellow-900/20">
            <div class="flex items-center">
                <span class="mr-2 text-2xl">⚠️</span>
                <div>
                    <p class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
                        <strong>@lang('inventory::app.admin.inventory.show.low-stock-alert')</strong>
                    </p>
                    <p class="text-sm text-yellow-700 dark:text-yellow-300">
                        @lang('inventory::app.admin.inventory.show.low-stock-message', [
                            'level' => number_format($inventory->reorder_level, 2),
                            'quantity' => number_format($inventory->reorder_quantity, 2)
                        ])
                    </p>
                </div>
            </div>
        </div>
        @endif
    </div>


</x-admin::layouts>