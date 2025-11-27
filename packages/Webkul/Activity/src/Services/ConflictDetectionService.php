<?php

namespace Webkul\Activity\Services;

use Carbon\Carbon;
use Webkul\Activity\Models\Activity;
use Webkul\Activity\Models\StaffAvailability;

class ConflictDetectionService
{
    /**
     * Check if activity has scheduling conflicts.
     */
    public function checkConflicts(Activity $activity): array
    {
        $conflicts = [];

        if (! $activity->assigned_user_id || ! $activity->schedule_from) {
            return $conflicts;
        }

        // 1. Check staff availability
        if (! $this->isStaffAvailable($activity)) {
            $conflicts[] = [
                'type'    => 'unavailable',
                'message' => 'Staff member is not available at this time',
            ];
        }

        // 2. Check for overlapping jobs
        $overlapping = $this->getOverlappingActivities($activity);
        if ($overlapping->count() > 0) {
            $conflicts[] = [
                'type'       => 'overlap',
                'message'    => 'Staff member has '.$overlapping->count().' overlapping job(s)',
                'activities' => $overlapping,
            ];
        }

        // 3. Check travel time buffer
        $bufferConflicts = $this->checkTravelTimeBuffer($activity);
        if (! empty($bufferConflicts)) {
            $conflicts = array_merge($conflicts, $bufferConflicts);
        }

        return $conflicts;
    }

    /**
     * Check if staff is available.
     */
    protected function isStaffAvailable(Activity $activity): bool
    {
        $scheduleFrom = Carbon::parse($activity->schedule_from);
        $duration = $activity->estimated_duration ?? 60;

        return StaffAvailability::isAvailable(
            $activity->assigned_user_id,
            $scheduleFrom,
            $duration
        );
    }

    /**
     * Get overlapping activities.
     */
    protected function getOverlappingActivities(Activity $activity)
    {
        $scheduleFrom = Carbon::parse($activity->schedule_from);
        $scheduleTo = $activity->schedule_to
            ? Carbon::parse($activity->schedule_to)
            : $scheduleFrom->copy()->addMinutes($activity->estimated_duration ?? 60);

        return Activity::where('assigned_user_id', $activity->assigned_user_id)
            ->where('id', '!=', $activity->id)
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->where(function ($query) use ($scheduleFrom, $scheduleTo) {
                $query->whereBetween('schedule_from', [$scheduleFrom, $scheduleTo])
                    ->orWhereBetween('schedule_to', [$scheduleFrom, $scheduleTo])
                    ->orWhere(function ($q) use ($scheduleFrom, $scheduleTo) {
                        $q->where('schedule_from', '<=', $scheduleFrom)
                            ->where('schedule_to', '>=', $scheduleTo);
                    });
            })
            ->get();
    }

    /**
     * Check travel time buffer between jobs.
     */
    protected function checkTravelTimeBuffer(Activity $activity): array
    {
        $conflicts = [];
        $buffer = $activity->travel_time_buffer ?? 30; // Default 30 minutes

        if ($buffer <= 0) {
            return $conflicts;
        }

        $scheduleFrom = Carbon::parse($activity->schedule_from);
        $scheduleTo = $activity->schedule_to
            ? Carbon::parse($activity->schedule_to)
            : $scheduleFrom->copy()->addMinutes($activity->estimated_duration ?? 60);

        // Check jobs before this one
        $beforeJob = Activity::where('assigned_user_id', $activity->assigned_user_id)
            ->where('id', '!=', $activity->id)
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->where('schedule_to', '>', $scheduleFrom->copy()->subMinutes($buffer))
            ->where('schedule_to', '<=', $scheduleFrom)
            ->first();

        if ($beforeJob) {
            $conflicts[] = [
                'type'     => 'insufficient_buffer_before',
                'message'  => "Insufficient travel time from previous job (need {$buffer} min buffer)",
                'activity' => $beforeJob,
            ];
        }

        // Check jobs after this one
        $afterJob = Activity::where('assigned_user_id', $activity->assigned_user_id)
            ->where('id', '!=', $activity->id)
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->where('schedule_from', '<', $scheduleTo->copy()->addMinutes($buffer))
            ->where('schedule_from', '>=', $scheduleTo)
            ->first();

        if ($afterJob) {
            $conflicts[] = [
                'type'     => 'insufficient_buffer_after',
                'message'  => "Insufficient travel time to next job (need {$buffer} min buffer)",
                'activity' => $afterJob,
            ];
        }

        return $conflicts;
    }

    /**
     * Update activity conflict status.
     */
    public function updateConflictStatus(Activity $activity): void
    {
        $conflicts = $this->checkConflicts($activity);

        $activity->has_conflict = ! empty($conflicts);
        $activity->conflict_reason = ! empty($conflicts)
            ? json_encode(array_column($conflicts, 'message'))
            : null;

        $activity->save();
    }

    /**
     * Get all activities with conflicts.
     */
    public function getAllConflicts()
    {
        return Activity::where('has_conflict', true)
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->with(['assignedUser', 'user'])
            ->get();
    }
}
