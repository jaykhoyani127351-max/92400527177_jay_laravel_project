<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\YogaClass;
use Illuminate\Http\Request;
use Illuminate\View\View;

class YogaClassController extends Controller
{
    /**
     * Display the public/member yoga class portal with search and schedule filters.
     */
    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);

        $classes = YogaClass::filteredScheduleQuery($filters)
            ->paginate(9)
            ->withQueryString();

        $userBookedIds = $request->user()
            ? Booking::query()
                ->where('user_id', $request->user()->id)
                ->where('status', 'confirmed')
                ->pluck('id', 'yoga_class_id')
                ->all()
            : [];

        $stats = [
            'total_classes' => YogaClass::query()->count(),
            'upcoming_classes' => YogaClass::query()->where('scheduled_at', '>=', now())->count(),
            'today_classes' => YogaClass::query()->whereDate('scheduled_at', today())->count(),
            'upcoming_seats' => (int) YogaClass::query()->where('scheduled_at', '>=', now())->sum('capacity'),
        ];

        return view('yoga_classes.index', [
            'classes' => $classes,
            'styles' => YogaClass::availableStyles(),
            'scheduleFilters' => YogaClass::SCHEDULE_FILTERS,
            'stats' => $stats,
            'filters' => $filters,
            'userBookedIds' => $userBookedIds,
        ]);
    }

    /**
     * Display the specified yoga class details and booking status for members.
     */
    public function show(Request $request, YogaClass $yogaClass): View
    {
        $yogaClass->loadCount('confirmedBookings');

        $userBooking = $request->user()
            ? Booking::query()
                ->where('yoga_class_id', $yogaClass->id)
                ->where('user_id', $request->user()->id)
                ->where('status', 'confirmed')
                ->first()
            : null;

        return view('yoga_classes.show', [
            'yogaClass' => $yogaClass,
            'userBooking' => $userBooking,
        ]);
    }

    /**
     * Extract and normalize search and schedule query parameters.
     *
     * @return array{q: string, style: string, schedule: string, date: string}
     */
    private function extractFilters(Request $request): array
    {
        $schedule = $request->string('schedule', 'all')->toString();

        if (! array_key_exists($schedule, YogaClass::SCHEDULE_FILTERS)) {
            $schedule = 'all';
        }

        return [
            'q' => $request->string('q')->toString(),
            'style' => $request->string('style')->toString(),
            'schedule' => $schedule,
            'date' => $request->string('date')->toString(),
        ];
    }
}
