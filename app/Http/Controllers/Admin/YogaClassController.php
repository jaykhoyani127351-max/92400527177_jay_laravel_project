<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\YogaClassRequest;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Models\YogaClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class YogaClassController extends Controller
{
    /**
     * Display the admin dashboard with class management table, search, and filters.
     */
    public function index(Request $request): View
    {
        $schedule = $request->string('schedule', 'all')->toString();

        if (! array_key_exists($schedule, YogaClass::SCHEDULE_FILTERS)) {
            $schedule = 'all';
        }

        $filters = [
            'q' => $request->string('q')->toString(),
            'style' => $request->string('style')->toString(),
            'schedule' => $schedule,
            'date' => $request->string('date')->toString(),
        ];

        $classes = YogaClass::filteredScheduleQuery($filters)
            ->paginate(10)
            ->withQueryString();

        $totalCapacity = (int) YogaClass::query()->where('scheduled_at', '>=', now())->sum('capacity');
        $upcomingBooked = Booking::query()
            ->where('status', 'confirmed')
            ->whereHas('yogaClass', fn ($query) => $query->where('scheduled_at', '>=', now()))
            ->count();

        $stats = [
            'total_classes' => YogaClass::query()->count(),
            'upcoming_classes' => YogaClass::query()->where('scheduled_at', '>=', now())->count(),
            'confirmed_bookings' => Booking::query()->where('status', 'confirmed')->count(),
            'collected_revenue' => (float) Payment::query()->where('payment_status', 'paid')->sum('amount'),
            'occupancy_rate' => $totalCapacity > 0 ? (int) round(($upcomingBooked / $totalCapacity) * 100) : 0,
        ];

        return view('admin.classes.index', [
            'classes' => $classes,
            'styles' => YogaClass::availableStyles(),
            'scheduleFilters' => YogaClass::SCHEDULE_FILTERS,
            'stats' => $stats,
            'filters' => $filters,
        ]);
    }

    /**
     * Show the form for creating a new yoga class.
     */
    public function create(): View
    {
        return view('admin.classes.create', [
            'styles' => YogaClass::STYLES,
        ]);
    }

    /**
     * Store a newly created yoga class in storage.
     */
    public function store(YogaClassRequest $request): RedirectResponse
    {
        $yogaClass = YogaClass::create($request->classAttributes());

        return redirect()
            ->route('admin.classes.show', $yogaClass)
            ->with('success', "Class \"{$yogaClass->class_name}\" scheduled successfully.");
    }

    /**
     * Display the specified yoga class and its enrolled members for admins.
     */
    public function show(YogaClass $yogaClass): View
    {
        $yogaClass->load([
            'confirmedBookings.user',
        ])->loadCount('confirmedBookings');

        return view('admin.classes.show', [
            'yogaClass' => $yogaClass,
        ]);
    }

    /**
     * Show the form for editing the specified yoga class.
     */
    public function edit(YogaClass $yogaClass): View
    {
        return view('admin.classes.edit', [
            'yogaClass' => $yogaClass,
            'styles' => YogaClass::STYLES,
        ]);
    }

    /**
     * Update the specified yoga class in storage.
     */
    public function update(YogaClassRequest $request, YogaClass $yogaClass): RedirectResponse
    {
        $yogaClass->update($request->classAttributes());

        return redirect()
            ->route('admin.classes.show', $yogaClass)
            ->with('success', "Class \"{$yogaClass->class_name}\" updated successfully.");
    }

    /**
     * Remove the specified yoga class from storage.
     */
    public function destroy(YogaClass $yogaClass): RedirectResponse
    {
        $className = $yogaClass->class_name;
        $yogaClass->delete();

        return redirect()
            ->route('admin.classes.index')
            ->with('success', "Class \"{$className}\" has been deleted.");
    }
}
