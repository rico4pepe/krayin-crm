<x-admin::layouts>
    <x-slot:title>
        Edit Staff Availability
    </x-slot>

    <x-admin::form
        :action="route('admin.activity.availability.update', $availability->id)"
        method="PUT"
    >
        

        <!-- Header -->
        <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
            <div class="flex flex-col gap-2">
                <div class="text-sm text-gray-500">
                    <a href="{{ route('admin.dashboard.index') }}" class="hover:text-blue-600">Dashboard</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('admin.activity.availability.index') }}" class="hover:text-blue-600">Staff Availability</a>
                    <span class="mx-2">/</span>
                    <span>Edit</span>
                </div>
                
                <div class="text-xl font-bold dark:text-white">
                    Edit Staff Availability
                </div>
                <div class="text-sm text-gray-500">
                    {{ $availability->user->name }}
                </div>
            </div>

            <div class="flex items-center gap-x-2.5">
                <button type="submit" class="primary-button">
                    Update Availability
                </button>
                <a href="{{ route('admin.activity.availability.index', ['user_id' => $availability->user_id]) }}" class="secondary-button">
                    Cancel
                </a>
            </div>
        </div>

        <!-- Content -->
        <div class="mt-3.5 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                
                <!-- Type -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="type">
                        Type <span class="text-red-600">*</span>
                    </label>
                    <select 
                        name="type" 
                        id="type"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                        required
                        onchange="toggleFields()">
                        <option value="working_hours" {{ $availability->type === 'working_hours' ? 'selected' : '' }}>
                            Working Hours (Regular Schedule)
                        </option>
                        <option value="time_off" {{ $availability->type === 'time_off' ? 'selected' : '' }}>
                            Time Off (Vacation/Sick)
                        </option>
                        <option value="unavailable" {{ $availability->type === 'unavailable' ? 'selected' : '' }}>
                            Unavailable (Other)
                        </option>
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Recurring Toggle -->
                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="is_recurring" 
                               id="is_recurring"
                               value="1"
                               {{ $availability->is_recurring ? 'checked' : '' }}
                               onchange="toggleFields()"
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                            Recurring (Weekly schedule)
                        </span>
                    </label>
                </div>

                <!-- Day of Week -->
                <div id="day-field">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="day_of_week">
                        Day of Week
                    </label>
                    <select 
                        name="day_of_week" 
                        id="day_of_week"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800">
                        <option value="">-- Select Day --</option>
                        <option value="monday" {{ $availability->day_of_week === 'monday' ? 'selected' : '' }}>Monday</option>
                        <option value="tuesday" {{ $availability->day_of_week === 'tuesday' ? 'selected' : '' }}>Tuesday</option>
                        <option value="wednesday" {{ $availability->day_of_week === 'wednesday' ? 'selected' : '' }}>Wednesday</option>
                        <option value="thursday" {{ $availability->day_of_week === 'thursday' ? 'selected' : '' }}>Thursday</option>
                        <option value="friday" {{ $availability->day_of_week === 'friday' ? 'selected' : '' }}>Friday</option>
                        <option value="saturday" {{ $availability->day_of_week === 'saturday' ? 'selected' : '' }}>Saturday</option>
                        <option value="sunday" {{ $availability->day_of_week === 'sunday' ? 'selected' : '' }}>Sunday</option>
                    </select>
                </div>

                <!-- Date -->
                <div id="date-field">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="date">
                        Date
                    </label>
                    <input 
                        type="date" 
                        name="date" 
                        id="date"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                        value="{{ $availability->date?->format('Y-m-d') }}">
                </div>

                <!-- All Day -->
                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="all_day" 
                               id="all_day"
                               value="1"
                               {{ $availability->all_day ? 'checked' : '' }}
                               onchange="toggleTimeFields()"
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                            All Day
                        </span>
                    </label>
                </div>

                <!-- Times -->
                <div id="time-fields" class="md:col-span-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="start_time">
                                Start Time
                            </label>
                            <input 
                                type="time" 
                                name="start_time" 
                                id="start_time"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                                value="{{ $availability->start_time?->format('H:i') }}">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="end_time">
                                End Time
                            </label>
                            <input 
                                type="time" 
                                name="end_time" 
                                id="end_time"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                                value="{{ $availability->end_time?->format('H:i') }}">
                        </div>
                    </div>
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
                        rows="3">{{ $availability->notes }}</textarea>
                </div>

            </div>
             <x-activity::conflict-checker :activity-id="$activity->id ?? null" />
              <x-activity::conflict-alert :activity="$activity" />
        </div>
    </x-admin::form>

    <script>
        function toggleFields() {
            const isRecurring = document.getElementById('is_recurring').checked;
            const dayField = document.getElementById('day-field');
            const dateField = document.getElementById('date-field');
            
            if (isRecurring) {
                dayField.style.display = 'block';
                dateField.style.display = 'none';
            } else {
                dayField.style.display = 'none';
                dateField.style.display = 'block';
            }
        }

        function toggleTimeFields() {
            const allDay = document.getElementById('all_day').checked;
            const timeFields = document.getElementById('time-fields');
            
            timeFields.style.display = allDay ? 'none' : 'block';
        }

        document.addEventListener('DOMContentLoaded', function() {
            toggleFields();
            toggleTimeFields();
        });
    </script>
</x-admin::layouts>
