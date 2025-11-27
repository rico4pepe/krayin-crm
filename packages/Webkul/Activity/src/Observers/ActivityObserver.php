<?php
namespace Webkul\Activity\Observers;

use Webkul\Activity\Models\Activity;
use Webkul\Activity\Services\ConflictDetectionService;


class ActivityObserver
{
    protected $conflictService;

    public function __construct(ConflictDetectionService $conflictService)
    {
        $this->conflictService = $conflictService;
    }

    /**
     * Handle the Activity "created" event.
     */
    public function created(Activity $activity): void
    {
        // Only check if it has assigned staff and schedule
        if ($activity->assigned_user_id && $activity->schedule_from) {
            $this->checkConflicts($activity);
        }
    }

    /**
     * Handle the Activity "updated" event.
     */
    public function updated(Activity $activity): void
    {
        // Only check if scheduling-related fields changed
        if ($activity->isDirty([
            'assigned_user_id', 
            'schedule_from', 
            'schedule_to',
            'estimated_duration',
            'travel_time_buffer'
        ])) {
            $this->checkConflicts($activity);
        }
    }

    /**
     * Check for conflicts and update activity.
     */
    protected function checkConflicts(Activity $activity): void
    {
        $this->conflictService->updateConflictStatus($activity);
    }
}
