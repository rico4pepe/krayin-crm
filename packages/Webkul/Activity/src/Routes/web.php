<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Webkul\Activity\Http\Controllers\StaffAvailabilityController;
use Webkul\Activity\Services\ConflictDetectionService;

Route::group([
    'middleware' => ['web', 'user'],
    'prefix'     => 'admin/activities/availability',
    'as'         => 'admin.activity.availability.',
], function () {
    Route::get('/', [StaffAvailabilityController::class, 'index'])->name('index');
    Route::get('/create', [StaffAvailabilityController::class, 'create'])->name('create');
    Route::post('/store', [StaffAvailabilityController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [StaffAvailabilityController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [StaffAvailabilityController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [StaffAvailabilityController::class, 'destroy'])->name('delete');

    // API endpoint
    Route::post('/get-available-staff', [StaffAvailabilityController::class, 'getAvailableStaff'])
        ->name('get-available-staff');
});

// API endpoint for checking conflicts before saving
Route::post('admin/activities/check-conflicts', function (Request $request) {
    $validated = $request->validate([
        'assigned_user_id'   => 'required|exists:users,id',
        'schedule_from'      => 'required|date',
        'estimated_duration' => 'nullable|integer',
        'activity_id'        => 'nullable|exists:activities,id',
    ]);

    // Create temporary activity for conflict check
    $tempActivity = new \Webkul\Activity\Models\Activity([
        'assigned_user_id'   => $validated['assigned_user_id'],
        'schedule_from'      => $validated['schedule_from'],
        'estimated_duration' => $validated['estimated_duration'] ?? 60,
    ]);

    if (isset($validated['activity_id'])) {
        $tempActivity->id = $validated['activity_id'];
    }

    $conflictService = app(ConflictDetectionService::class);
    $conflicts = $conflictService->checkConflicts($tempActivity);

    return response()->json([
        'has_conflicts'   => ! empty($conflicts),
        'conflicts'       => $conflicts,
        'available_staff' => empty($conflicts) ? [] :
            \Webkul\Activity\Models\StaffAvailability::getAvailableStaff(
                \Carbon\Carbon::parse($validated['schedule_from']),
                $validated['estimated_duration'] ?? 60
            )->map(fn ($u) => ['id' => $u->id, 'name' => $u->name])->values(),
    ]);
})->name('admin.activities.check-conflicts')->middleware(['web', 'user']);
