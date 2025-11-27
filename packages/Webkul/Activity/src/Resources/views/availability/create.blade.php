<x-admin::layouts>
    <x-slot:title>
        Add Staff Availability
    </x-slot>

    <x-admin::form
    :action="route('admin.activity.availability.store')"
    method="POST"
    id="availability-form">
       

        <!-- Header -->
        <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
            <div class="flex flex-col gap-2">
                <div class="text-sm text-gray-500">
                    <a href="{{ route('admin.dashboard.index') }}" class="hover:text-blue-600">Dashboard</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('admin.activity.availability.index') }}" class="hover:text-blue-600">Staff Availability</a>
                    <span class="mx-2">/</span>
                    <span>Add Availability</span>
                </div>
                
                <div class="text-xl font-bold dark:text-white">
                    Add Staff Availability
                </div>
            </div>

            <div class="flex items-center gap-x-2.5">
                <button type="submit" class="primary-button">
                    Save Availability
                </button>
                <a href="{{ route('admin.activity.availability.index') }}" class="secondary-button">
                    Cancel
                </a>
            </div>
        </div>

        <!-- Content -->
        <div class="mt-3.5 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                
                <!-- Staff Member -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="user_id">
                        Staff Member <span class="text-red-600">*</span>
                    </label>
                    <select 
                        name="user_id" 
                        id="user_id"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                        required>
                        <option value="">-- Select Staff --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $selectedUserId) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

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
                        <option value="">-- Select Type --</option>
                        <option value="working_hours" {{ old('type') === 'working_hours' ? 'selected' : '' }}>
                            Working Hours (Regular Schedule)
                        </option>
                        <option value="time_off" {{ old('type') === 'time_off' ? 'selected' : '' }}>
                            Time Off (Vacation/Sick)
                        </option>
                        <option value="unavailable" {{ old('type') === 'unavailable' ? 'selected' : '' }}>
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
                               {{ old('is_recurring') ? 'checked' : '' }}
                               onchange="toggleFields()"
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                            Recurring (Weekly schedule)
                        </span>
                    </label>
                </div>

                <!-- Day of Week (for recurring) -->
                <div id="day-field" style="display: none;">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="day_of_week">
                        Day of Week
                    </label>
                    <select 
                        name="day_of_week" 
                        id="day_of_week"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800">
                        <option value="">-- Select Day --</option>
                        <option value="monday" {{ old('day_of_week') === 'monday' ? 'selected' : '' }}>Monday</option>
                        <option value="tuesday" {{ old('day_of_week') === 'tuesday' ? 'selected' : '' }}>Tuesday</option>
                        <option value="wednesday" {{ old('day_of_week') === 'wednesday' ? 'selected' : '' }}>Wednesday</option>
                        <option value="thursday" {{ old('day_of_week') === 'thursday' ? 'selected' : '' }}>Thursday</option>
                        <option value="friday" {{ old('day_of_week') === 'friday' ? 'selected' : '' }}>Friday</option>
                        <option value="saturday" {{ old('day_of_week') === 'saturday' ? 'selected' : '' }}>Saturday</option>
                        <option value="sunday" {{ old('day_of_week') === 'sunday' ? 'selected' : '' }}>Sunday</option>
                    </select>
                    @error('day_of_week')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Specific Date (for non-recurring) -->
                <div id="date-field" style="display: none;">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="date">
                        Date
                    </label>
                    <input 
                        type="date" 
                        name="date" 
                        id="date"
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                        value="{{ old('date') }}">
                    @error('date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- All Day -->
                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="all_day" 
                               id="all_day"
                               value="1"
                               {{ old('all_day') ? 'checked' : '' }}
                               onchange="toggleTimeFields()"
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                            All Day
                        </span>
                    </label>
                </div>

                <!-- Time Fields -->
                <div id="time-fields" class="md:col-span-2">
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Start Time -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="start_time">
                                Start Time
                            </label>
                            <input 
                                type="time" 
                                name="start_time" 
                                id="start_time"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                                value="{{ old('start_time', '09:00') }}">
                            @error('start_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- End Time -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="end_time">
                                End Time
                            </label>
                            <input 
                                type="time" 
                                name="end_time" 
                                id="end_time"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800" 
                                value="{{ old('end_time', '17:00') }}">
                            @error('end_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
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
                        rows="3"
                        placeholder="Optional notes...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

             <x-activity::conflict-checker :activity-id="$activity->id ?? null" />
              <x-activity::conflict-alert :activity="$activity" />
        </div>
    </x-admin::form>

    <script>
        function toggleFields() {
            const type = document.getElementById('type').value;
            const isRecurring = document.getElementById('is_recurring').checked;
            
            const dayField = document.getElementById('day-field');
            const dateField = document.getElementById('date-field');
            
            if (isRecurring || type === 'working_hours') {
                dayField.style.display = 'block';
                dateField.style.display = 'none';
                document.getElementById('is_recurring').checked = true;
            } else {
                dayField.style.display = 'none';
                dateField.style.display = 'block';
            }
        }

        function toggleTimeFields() {
            const allDay = document.getElementById('all_day').checked;
            const timeFields = document.getElementById('time-fields');
            
            if (allDay) {
                timeFields.style.display = 'none';
            } else {
                timeFields.style.display = 'block';
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleFields();
            toggleTimeFields();
        });
    </script>
</x-admin::layouts>
