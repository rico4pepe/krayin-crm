<x-admin::layouts>
    <x-slot:title>
        Stock Movement History - {{ $inventory->product->name }}
    </x-slot>

    <!-- Header -->
    <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
        <div class="flex flex-col gap-2">
            <div class="text-sm text-gray-500">
                <a href="{{ route('admin.dashboard.index') }}" class="hover:text-blue-600">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('admin.inventory.index') }}" class="hover:text-blue-600">Inventory</a>
                <span class="mx-2">/</span>
                <span>Movement History</span>
            </div>
            
            <div class="text-xl font-bold dark:text-white">
                Stock Movement History
            </div>
            <div class="text-sm text-gray-500">
                {{ $inventory->product->name }}
            </div>
        </div>

        <div class="flex items-center gap-x-2.5">
            <a href="{{ route('admin.inventory.show', $inventory->id) }}" class="secondary-button">
                Back to Inventory
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="mt-3.5 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-950">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">Date & Time</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">Type</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">Quantity</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">Before</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">After</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-600 dark:text-gray-300">Cost</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">User</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">Location</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 dark:text-gray-300">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($movements as $movement)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-950">
                            <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                {{ $movement->created_at->format('M d, Y H:i A') }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $movement->direction === 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $movement->direction === 'in' ? '↑' : '↓' }} {{ $movement->type_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right text-sm font-medium {{ $movement->direction === 'in' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $movement->direction === 'in' ? '+' : '-' }}{{ number_format($movement->quantity, 2) }}
                            </td>
                            <td class="px-4 py-3 text-right text-sm text-gray-600 dark:text-gray-400">
                                {{ number_format($movement->quantity_before, 2) }}
                            </td>
                            <td class="px-4 py-3 text-right text-sm font-medium text-gray-800 dark:text-gray-300">
                                {{ number_format($movement->quantity_after, 2) }}
                            </td>
                            <td class="px-4 py-3 text-right text-sm text-gray-600 dark:text-gray-400">
                                ${{ number_format($movement->total_cost, 2) }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                {{ $movement->user->name ?? 'System' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                @if($movement->location_from && $movement->location_to)
                                    {{ $movement->location_from }} → {{ $movement->location_to }}
                                @elseif($movement->location_to)
                                    → {{ $movement->location_to }}
                                @elseif($movement->location_from)
                                    {{ $movement->location_from }} →
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                {{ $movement->notes ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-sm text-gray-500">
                                No movements recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($movements->hasPages())
        <div class="border-t border-gray-200 px-4 py-3 dark:border-gray-800">
            {{ $movements->links() }}
        </div>
        @endif
    </div>
</x-admin::layouts>
