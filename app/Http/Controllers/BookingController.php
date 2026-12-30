<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\YogaClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display the authenticated member's booked classes.
     */
    public function index(Request $request): View
    {
        $bookings = Booking::query()
            ->with([
                'yogaClass' => fn ($query) => $query->withCount('confirmedBookings'),
                'payment',
            ])
            ->where('user_id', $request->user()->id)
            ->join('yoga_classes', 'bookings.yoga_class_id', '=', 'yoga_classes.id')
            ->orderBy('yoga_classes.scheduled_at')
            ->select('bookings.*')
            ->get();

        $upcomingBookings = $bookings->filter(
            fn (Booking $booking): bool => $booking->yogaClass !== null && ! $booking->yogaClass->endsAt()->isPast()
        );

        $pastBookings = $bookings->filter(
            fn (Booking $booking): bool => $booking->yogaClass !== null && $booking->yogaClass->endsAt()->isPast()
        );

        return view('bookings.index', [
            'upcomingBookings' => $upcomingBookings,
            'pastBookings' => $pastBookings,
        ]);
    }

    /**
     * Book a free class directly, or redirect paid classes to checkout.
     */
    public function store(Request $request, YogaClass $yogaClass): RedirectResponse
    {
        if ($yogaClass->endsAt()->isPast()) {
            return back()->with('error', 'This class has already ended and can no longer be booked.');
        }

        if ((float) $yogaClass->fee > 0.0) {
            return redirect()->route('checkout.show', $yogaClass);
        }

        $userId = $request->user()->id;

        $outcome = DB::transaction(function () use ($yogaClass, $userId): string {
            $lockedClass = YogaClass::query()->whereKey($yogaClass->id)->lockForUpdate()->firstOrFail();

            $alreadyBooked = Booking::query()
                ->where('yoga_class_id', $lockedClass->id)
                ->where('user_id', $userId)
                ->where('status', 'confirmed')
                ->exists();

            if ($alreadyBooked) {
                return 'already_booked';
            }

            $bookedCount = Booking::query()
                ->where('yoga_class_id', $lockedClass->id)
                ->where('status', 'confirmed')
                ->count();

            if ($bookedCount >= $lockedClass->capacity) {
                return 'full';
            }

            $booking = Booking::create([
                'yoga_class_id' => $lockedClass->id,
                'user_id' => $userId,
                'status' => 'confirmed',
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'user_id' => $userId,
                'yoga_class_id' => $lockedClass->id,
                'amount' => 0,
                'payment_method' => 'free',
                'payment_status' => 'paid',
                'transaction_id' => Payment::generateTransactionId(),
                'payment_details' => 'Free Community Pass',
                'paid_at' => now(),
            ]);

            return 'booked';
        });

        return match ($outcome) {
            'already_booked' => back()->with('error', 'You already have a confirmed seat in this class.'),
            'full' => back()->with('error', 'Sorry, this class has reached full capacity.'),
            default => back()->with('success', "Seat confirmed for \"{$yogaClass->class_name}\"!"),
        };
    }

    /**
     * Cancel an authenticated member's booking and mark any paid transaction refunded.
     */
    public function destroy(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403);
        }

        $className = $booking->yogaClass?->class_name ?? 'the yoga class';

        DB::transaction(function () use ($booking): void {
            $payment = $booking->payment;

            if ($payment !== null) {
                if ($payment->payment_status === 'paid' && (float) $payment->amount > 0.0) {
                    $payment->update([
                        'payment_status' => 'refunded',
                        'booking_id' => null,
                    ]);
                } else {
                    $payment->delete();
                }
            }

            $booking->delete();
        });

        return back()->with('success', "Booking for \"{$className}\" has been cancelled.");
    }
}
