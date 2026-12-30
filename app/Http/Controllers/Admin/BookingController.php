<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display all member class bookings for administrators.
     */
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());

        $bookings = Booking::query()
            ->with(['user', 'yogaClass', 'payment'])
            ->when($search !== '', function ($query) use ($search): void {
                $pattern = '%'.$search.'%';
                $query->whereHas('user', fn ($q) => $q->where('name', 'like', $pattern)->orWhere('email', 'like', $pattern))
                    ->orWhereHas('yogaClass', fn ($q) => $q->where('class_name', 'like', $pattern)->orWhere('yoga_style', 'like', $pattern));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'search' => $search,
        ]);
    }

    /**
     * Cancel and remove a member booking from the admin panel.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $memberName = $booking->user?->name ?? 'Member';
        $className = $booking->yogaClass?->class_name ?? 'Class';
        $booking->delete();

        return back()->with('success', "Removed {$memberName}'s booking for \"{$className}\".");
    }
}
