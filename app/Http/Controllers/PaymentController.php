<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutPaymentRequest;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\YogaClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Display the authenticated member's payment history.
     */
    public function index(Request $request): View
    {
        $payments = Payment::query()
            ->with('yogaClass')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        $totalSpent = (float) Payment::query()
            ->where('user_id', $request->user()->id)
            ->where('payment_status', 'paid')
            ->sum('amount');

        return view('payments.index', [
            'payments' => $payments,
            'totalSpent' => $totalSpent,
        ]);
    }

    /**
     * Show the checkout page for reserving a paid yoga class.
     */
    public function checkout(Request $request, YogaClass $yogaClass): View|RedirectResponse
    {
        if ((float) $yogaClass->fee <= 0.0) {
            return redirect()
                ->route('classes.show', $yogaClass)
                ->with('error', 'This is a free community class and does not require payment.');
        }

        if ($yogaClass->endsAt()->isPast()) {
            return redirect()
                ->route('classes.show', $yogaClass)
                ->with('error', 'This class has already ended and cannot be booked.');
        }

        $alreadyBooked = Booking::query()
            ->where('yoga_class_id', $yogaClass->id)
            ->where('user_id', $request->user()->id)
            ->where('status', 'confirmed')
            ->exists();

        if ($alreadyBooked) {
            return redirect()
                ->route('classes.show', $yogaClass)
                ->with('error', 'You already have a confirmed seat in this class.');
        }

        $yogaClass->loadCount('confirmedBookings');

        if ($yogaClass->remainingSeats() === 0) {
            return redirect()
                ->route('classes.show', $yogaClass)
                ->with('error', 'Sorry, this class has reached full capacity.');
        }

        return view('payments.checkout', [
            'yogaClass' => $yogaClass,
            'methods' => Payment::METHODS,
            'banks' => CheckoutPaymentRequest::BANKS,
        ]);
    }

    /**
     * Process checkout payment and confirm the member's class booking.
     */
    public function process(CheckoutPaymentRequest $request, YogaClass $yogaClass): RedirectResponse
    {
        if ($yogaClass->endsAt()->isPast()) {
            return redirect()
                ->route('classes.show', $yogaClass)
                ->with('error', 'This class has already ended and cannot be booked.');
        }

        $userId = $request->user()->id;
        $method = (string) $request->validated('payment_method');

        $result = DB::transaction(function () use ($yogaClass, $userId, $method, $request): array {
            $lockedClass = YogaClass::query()->whereKey($yogaClass->id)->lockForUpdate()->firstOrFail();

            $alreadyBooked = Booking::query()
                ->where('yoga_class_id', $lockedClass->id)
                ->where('user_id', $userId)
                ->where('status', 'confirmed')
                ->exists();

            if ($alreadyBooked) {
                return ['status' => 'already_booked'];
            }

            $bookedCount = Booking::query()
                ->where('yoga_class_id', $lockedClass->id)
                ->where('status', 'confirmed')
                ->count();

            if ($bookedCount >= $lockedClass->capacity) {
                return ['status' => 'full'];
            }

            $booking = Booking::create([
                'yoga_class_id' => $lockedClass->id,
                'user_id' => $userId,
                'status' => 'confirmed',
            ]);

            $isStudioCash = $method === 'studio_cash';

            $payment = Payment::create([
                'booking_id' => $booking->id,
                'user_id' => $userId,
                'yoga_class_id' => $lockedClass->id,
                'amount' => $lockedClass->fee,
                'payment_method' => $method,
                'payment_status' => $isStudioCash ? 'pending' : 'paid',
                'transaction_id' => Payment::generateTransactionId(),
                'payment_details' => $request->paymentSummary(),
                'paid_at' => $isStudioCash ? null : now(),
            ]);

            return [
                'status' => 'success',
                'payment' => $payment,
            ];
        });

        if ($result['status'] === 'already_booked') {
            return redirect()
                ->route('classes.show', $yogaClass)
                ->with('error', 'You already have a confirmed seat in this class.');
        }

        if ($result['status'] === 'full') {
            return redirect()
                ->route('classes.show', $yogaClass)
                ->with('error', 'Sorry, this class has reached full capacity.');
        }

        /** @var Payment $payment */
        $payment = $result['payment'];
        $message = $payment->payment_status === 'pending'
            ? "Seat reserved for \"{$yogaClass->class_name}\"! Please pay {$payment->formattedAmount()} at the studio desk."
            : "Payment successful! Your seat in \"{$yogaClass->class_name}\" is confirmed.";

        return redirect()
            ->route('payments.receipt', $payment)
            ->with('success', $message);
    }

    /**
     * Display the payment receipt for the owning member or an admin.
     */
    public function receipt(Request $request, Payment $payment): View
    {
        if ($payment->user_id !== $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403);
        }

        $payment->load(['user', 'yogaClass', 'booking']);

        return view('payments.receipt', [
            'payment' => $payment,
        ]);
    }
}
