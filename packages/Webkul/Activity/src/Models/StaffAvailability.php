<?php

namespace Webkul\Activity\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffAvailability extends Model
{
    protected $table = 'staff_availability';

    protected $fillable = [
        'user_id',
        'type',
        'date',
        'day_of_week',
        'start_time',
        'end_time',
        'all_day',
        'is_recurring',
        'recurring_start_date',
        'recurring_end_date',
        'notes',
    ];

    protected $casts = [
        'date'                 => 'date',
        'start_time'           => 'datetime:H:i:s',
        'end_time'             => 'datetime:H:i:s',
        'all_day'              => 'boolean',
        'is_recurring'         => 'boolean',
        'recurring_start_date' => 'date',
        'recurring_end_date'   => 'date',
    ];

    /**
     * Get the user (staff member).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\Webkul\User\Models\User::class);
    }

    /**
     * Check if staff is available at a given date/time.
     */
    public static function isAvailable(int $userId, Carbon $dateTime, int $durationMinutes = 60): bool
    {
        $date = $dateTime->format('Y-m-d');
        $time = $dateTime->format('H:i:s');
        $endTime = $dateTime->copy()->addMinutes($durationMinutes)->format('H:i:s');
        $dayOfWeek = strtolower($dateTime->format('l'));

        // Check for specific date unavailability
        $unavailable = self::where('user_id', $userId)
            ->where('type', '!=', 'working_hours')
            ->where('date', $date)
            ->where(function ($query) use ($time, $endTime) {
                $query->where('all_day', true)
                    ->orWhere(function ($q) use ($time, $endTime) {
                        $q->where(function ($sq) use ($time) {
                            $sq->where('start_time', '<=', $time)
                                ->where('end_time', '>=', $time);
                        })
                            ->orWhere(function ($sq) use ($endTime) {
                                $sq->where('start_time', '<=', $endTime)
                                    ->where('end_time', '>=', $endTime);
                            });
                    });
            })
            ->exists();

        if ($unavailable) {
            return false;
        }

        // Check if within working hours
        $workingHours = self::where('user_id', $userId)
            ->where('type', 'working_hours')
            ->where(function ($query) use ($date, $dayOfWeek) {
                $query->where('date', $date) // Specific date
                    ->orWhere(function ($q) use ($dayOfWeek) { // Or recurring
                        $q->where('is_recurring', true)
                            ->where('day_of_week', $dayOfWeek);
                    });
            })
            ->where('start_time', '<=', $time)
            ->where('end_time', '>=', $endTime)
            ->exists();

        return $workingHours;
    }

    /**
     * Get available staff for a time slot.
     */
    public static function getAvailableStaff(Carbon $dateTime, int $durationMinutes = 60)
    {
        $allStaff = \Webkul\User\Models\User::where('status', 1)->get();

        return $allStaff->filter(function ($user) use ($dateTime, $durationMinutes) {
            return self::isAvailable($user->id, $dateTime, $durationMinutes);
        });
    }
}
