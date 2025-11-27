@props(['activity'])

@if($activity->has_conflict)
    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-800 dark:bg-red-900/20">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3 flex-1">
                <h3 class="text-sm font-medium text-red-800 dark:text-red-300">
                    ⚠️ Scheduling Conflict Detected
                </h3>
                <div class="mt-2 text-sm text-red-700 dark:text-red-400">
                    @php
                        $reasons = json_decode($activity->conflict_reason, true) ?? [];
                    @endphp
                    <ul class="list-inside list-disc space-y-1">
                        @foreach($reasons as $reason)
                            <li>{{ $reason }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.activity.availability.index', ['user_id' => $activity->assigned_user_id]) }}" 
                       class="text-sm font-medium text-red-800 hover:text-red-900 dark:text-red-300">
                        View Staff Availability →
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif