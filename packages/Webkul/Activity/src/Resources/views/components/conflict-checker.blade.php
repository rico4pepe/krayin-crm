@props(['activityId' => null])

<div id="conflict-check-container">
    <!-- Conflict warning will be injected here -->
</div>

<script>
let conflictCheckTimeout;

function checkConflicts() {
    const assignedUserId = document.querySelector('[name="assigned_user_id"]')?.value;
    const scheduleFrom = document.querySelector('[name="schedule_from"]')?.value;
    const estimatedDuration = document.querySelector('[name="estimated_duration"]')?.value || 60;
    
    if (!assignedUserId || !scheduleFrom) {
        document.getElementById('conflict-check-container').innerHTML = '';
        return;
    }
    
    // Clear previous timeout
    clearTimeout(conflictCheckTimeout);
    
    // Debounce - check after 500ms of no changes
    conflictCheckTimeout = setTimeout(() => {
        fetch('{{ route("admin.activities.check-conflicts") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                assigned_user_id: assignedUserId,
                schedule_from: scheduleFrom,
                estimated_duration: estimatedDuration,
                activity_id: {{ $activityId ?? 'null' }}
            })
        })
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('conflict-check-container');
            
            if (data.has_conflicts) {
                let conflictHtml = `
                    <div class="mb-4 rounded-lg border border-orange-200 bg-orange-50 p-4 dark:border-orange-800 dark:bg-orange-900/20">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3 flex-1">
                                <h3 class="text-sm font-medium text-orange-800 dark:text-orange-300">
                                    ⚠️ Potential Scheduling Conflict
                                </h3>
                                <div class="mt-2 text-sm text-orange-700 dark:text-orange-400">
                                    <ul class="list-inside list-disc space-y-1">
                `;
                
                data.conflicts.forEach(conflict => {
                    conflictHtml += `<li>${conflict.message}</li>`;
                });
                
                conflictHtml += `
                                    </ul>
                                </div>
                `;
                
                if (data.available_staff && data.available_staff.length > 0) {
                    conflictHtml += `
                        <div class="mt-3 text-sm">
                            <strong class="text-orange-800 dark:text-orange-300">Available staff:</strong>
                            ${data.available_staff.map(s => s.name).join(', ')}
                        </div>
                    `;
                }
                
                conflictHtml += `
                            </div>
                        </div>
                    </div>
                `;
                
                container.innerHTML = conflictHtml;
            } else {
                container.innerHTML = `
                    <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-3 dark:border-green-800 dark:bg-green-900/20">
                        <div class="flex items-center">
                            <svg class="h-4 w-4 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="ml-2 text-sm text-green-800 dark:text-green-300">
                                ✓ No scheduling conflicts detected
                            </span>
                        </div>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Conflict check error:', error);
        });
    }, 500);
}

// Attach to form fields
document.addEventListener('DOMContentLoaded', function() {
    const fieldsToWatch = [
        '[name="assigned_user_id"]',
        '[name="schedule_from"]',
        '[name="estimated_duration"]'
    ];
    
    fieldsToWatch.forEach(selector => {
        const field = document.querySelector(selector);
        if (field) {
            field.addEventListener('change', checkConflicts);
            field.addEventListener('input', checkConflicts);
        }
    });
});
</script>