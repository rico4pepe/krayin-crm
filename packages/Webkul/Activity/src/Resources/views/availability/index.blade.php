<x-admin::layouts>
    <x-slot:title>
        Staff Availability Management
    </x-slot>

    <!-- Header -->
    <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
        <div class="flex flex-col gap-2">
            <div class="text-sm text-gray-500">
                <a href="{{ route('admin.dashboard.index') }}" class="hover:text-blue-600">Dashboard</a>
                <span class="mx-2">/</span>
                <a href="{{ route('admin.activities.index') }}" class="hover:text-blue-600">Activities</a>
                <span class="mx-2">/</span>
                <span>Staff Availability</span>
            </div>
            
            <div class="text-xl font-bold dark:text-white">
                Staff Availability Management
            </div>
        </div>

        <div class="flex items-center gap-x-2.5">
            <a href="{{ route('admin.activity.availability.create', ['user_id' => $selectedUser?->id]) }}" class="primary-button">
                Add Availability
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="mt-3.5">
        <!-- Staff Selector -->
        <div class="mb-4 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Select Staff Member
            </label>
            <select 
                id="staff-selector"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 md:w-1/3"
                onchange="window.location.href='{{ route('admin.activity.availability.index') }}?user_id=' + this.value">
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $selectedUser && $selectedUser->id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        @if($selectedUser)
            <!-- Working Hours -->
            <div class="mb-4 rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-800">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-300">
                        Regular Working Hours
                    </h2>
                    <p class="text-sm text-gray-500">Recurring weekly schedule</p>
                </div>
                <div class="p-6">
                    @php
                        $workingHours = $availability->where('type', 'working_hours')->where('is_recurring', true);
                        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                    @endphp

                    @if($workingHours->count() > 0)
                        <div class="space-y-3">
                            @foreach($days as $day)
                                @php
                                    $daySchedule = $workingHours->where('day_of_week', $day);
                                @endphp
                                @if($daySchedule->count() > 0)
                                    <div class="flex items-center justify-between rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                                        <div>
                                            <span class="font-medium capitalize text-gray-800 dark:text-gray-300">
                                                {{ $day }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            @foreach($daySchedule as $schedule)
                                                <div class="text-sm text-gray-600 dark:text-gray-400">
                                                    {{ Carbon\Carbon::parse($schedule->start_time)->format('g:i A') }} - 
                                                    {{ Carbon\Carbon::parse($schedule->end_time)->format('g:i A') }}
                                                </div>
                                                <div class="flex gap-2">
                                                    <a href="{{ route('admin.activity.availability.edit', $schedule->id) }}" 
                                                       class="text-blue-600 hover:text-blue-700">
                                                        Edit
                                                    </a>
                                                    <form method="POST" action="{{ route('admin.activity.availability.delete', $schedule->id) }}" 
                                                          onsubmit="return confirm('Are you sure?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-700">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-950">
                                        <div>
                                            <span class="capitalize text-gray-500">{{ $day }}</span>
                                        </div>
                                        <div class="text-sm text-gray-400">Not Available</div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-gray-500">
                            <p>No regular working hours set.</p>
                            <a href="{{ route('admin.activity.availability.create', ['user_id' => $selectedUser->id]) }}" 
                               class="mt-2 inline-block text-blue-600 hover:underline">
                                Add Working Hours
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Time Off / Unavailability -->
            <div class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-800">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-300">
                        Time Off & Unavailability
                    </h2>
                    <p class="text-sm text-gray-500">Specific dates when staff is unavailable</p>
                </div>
                <div class="p-6">
                    @php
                        $timeOff = $availability->whereIn('type', ['time_off', 'unavailable'])->sortBy('date');
                    @endphp

                    @if($timeOff->count() > 0)
                        <div class="space-y-3">
                            @foreach($timeOff as $off)
                                <div class="flex items-center justify-between rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                                    <div class="flex-1">
                                        <div class="font-medium text-gray-800 dark:text-gray-300">
                                            {{ $off->date ? $off->date->format('M d, Y') : 'Recurring' }}
                                        </div>
                                        @if($off->all_day)
                                            <div class="text-sm text-gray-600 dark:text-gray-400">All Day</div>
                                        @else
                                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                                {{ Carbon\Carbon::parse($off->start_time)->format('g:i A') }} - 
                                                {{ Carbon\Carbon::parse($off->end_time)->format('g:i A') }}
                                            </div>
                                        @endif
                                        @if($off->notes)
                                            <div class="mt-1 text-sm text-gray-500">{{ $off->notes }}</div>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="mr-4 rounded-full px-2 py-1 text-xs font-semibold {{ $off->type === 'time_off' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst(str_replace('_', ' ', $off->type)) }}
                                        </span>
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="{{ route('admin.activity.availability.edit', $off->id) }}" 
                                           class="text-blue-600 hover:text-blue-700">
                                            Edit
                                        </a>
                                        <x-admin::form 
                                        :action="route('admin.activity.availability.delete', $off->id)"
                                        method="DELETE"
                                        onsubmit="return confirm('Are you sure?')">
                                
                                         
                                            <button type="submit" class="text-red-600 hover:text-red-700">
                                                Delete
                                            </button>
                                        </x-admin::form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-gray-500">
                            <p>No time off recorded.</p>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <div class="rounded-lg border border-gray-200 bg-white p-6 text-center dark:border-gray-800 dark:bg-gray-900">
                <p class="text-gray-500">No staff members found. Please add users first.</p>
            </div>
        @endif
    </div>
</x-admin::layouts>
