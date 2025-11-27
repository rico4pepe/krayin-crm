<?php

namespace Webkul\Activity\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Webkul\Activity\Models\StaffAvailability;
use Webkul\User\Repositories\UserRepository;

class StaffAvailabilityController extends Controller
{
    public function __construct(
        protected UserRepository $userRepository
    ) {}

    /**
     * Display staff availability calendar.
     */
    public function index(Request $request)
    {
        $users = $this->userRepository->all();
        $selectedUser = $request->get('user_id')
            ? $this->userRepository->find($request->get('user_id'))
            : $users->first();

        if ($selectedUser) {
            $availability = StaffAvailability::where('user_id', $selectedUser->id)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get();
        } else {
            $availability = collect();
        }

        return view('activity::availability.index', compact('users', 'selectedUser', 'availability'));
    }

    /**
     * Show form to create availability.
     */
    public function create(Request $request)
    {
        $users = $this->userRepository->all();
        $selectedUserId = $request->get('user_id');

        return view('activity::availability.create', compact('users', 'selectedUserId'));
    }

    /**
     * Store availability.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'              => 'required|exists:users,id',
            'type'                 => 'required|in:working_hours,time_off,unavailable',
            'date'                 => 'nullable|date',
            'day_of_week'          => 'nullable|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time'           => 'nullable|date_format:H:i',
            'end_time'             => 'nullable|date_format:H:i',
            'all_day'              => 'boolean',
            'is_recurring'         => 'boolean',
            'recurring_start_date' => 'nullable|date',
            'recurring_end_date'   => 'nullable|date|after_or_equal:recurring_start_date',
            'notes'                => 'nullable|string',
        ]);

        StaffAvailability::create($validated);

        return redirect()->route('admin.activity.availability.index', ['user_id' => $validated['user_id']])
            ->with('success', 'Availability added successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit($id)
    {
        $availability = StaffAvailability::with('user')->findOrFail($id);
        $users = $this->userRepository->all();

        return view('activity::availability.edit', compact('availability', 'users'));
    }

    /**
     * Update availability.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'type'                 => 'required|in:working_hours,time_off,unavailable',
            'date'                 => 'nullable|date',
            'day_of_week'          => 'nullable|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time'           => 'nullable|date_format:H:i',
            'end_time'             => 'nullable|date_format:H:i',
            'all_day'              => 'boolean',
            'is_recurring'         => 'boolean',
            'recurring_start_date' => 'nullable|date',
            'recurring_end_date'   => 'nullable|date|after_or_equal:recurring_start_date',
            'notes'                => 'nullable|string',
        ]);

        $availability = StaffAvailability::findOrFail($id);
        $availability->update($validated);

        return redirect()->route('admin.activity.availability.index', ['user_id' => $availability->user_id])
            ->with('success', 'Availability updated successfully.');
    }

    /**
     * Delete availability.
     */
    public function destroy($id)
    {
        $availability = StaffAvailability::findOrFail($id);
        $userId = $availability->user_id;

        $availability->delete();

        return redirect()->route('admin.activity.availability.index', ['user_id' => $userId])
            ->with('success', 'Availability deleted successfully.');
    }

    /**
     * Get available staff for a time slot (API).
     */
    public function getAvailableStaff(Request $request)
    {
        $validated = $request->validate([
            'datetime' => 'required|date',
            'duration' => 'nullable|integer|min:1',
        ]);

        $dateTime = Carbon::parse($validated['datetime']);
        $duration = $validated['duration'] ?? 60;

        $availableStaff = StaffAvailability::getAvailableStaff($dateTime, $duration);

        return response()->json([
            'success'         => true,
            'available_staff' => $availableStaff->map(function ($user) {
                return [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                ];
            }),
        ]);
    }
}
