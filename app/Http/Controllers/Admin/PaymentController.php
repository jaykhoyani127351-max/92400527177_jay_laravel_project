<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Display all studio payments, revenue metrics, and filters for admins.
     */
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $status = $request->string('status')->toString();
        $method = $request->string('method')->toString();

        $payments = Payment::query()
            ->with(['user', 'yogaClass'])
            ->when($search !== '', function ($query) use ($search): void {
                $pattern = '%'.$search.'%';
                $query->where('transaction_id', 'like', $pattern)
                    ->orWhereHas('user', fn ($q) => $q->where('name', 'like', $pattern)->orWhere('email', 'like', $pattern))
                    ->orWhereHas('yogaClass', fn ($q) => $q->where('class_name', 'like', $pattern)->orWhere('yoga_style', 'like', $pattern));
            })
            ->when(array_key_exists($status, Payment::STATUSES), fn ($query) => $query->where('payment_status', $status))
            ->when(array_key_exists($method, Payment::METHODS) || $method === 'free', fn ($query) => $query->where('payment_method', $method))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'collected_revenue' => (float) Payment::query()->where('payment_status', 'paid')->sum('amount'),
            'paid_count' => Payment::query()->where('payment_status', 'paid')->count(),
            'pending_amount' => (float) Payment::query()->where('payment_status', 'pending')->sum('amount'),
            'refunded_amount' => (float) Payment::query()->where('payment_status', 'refunded')->sum('amount'),
        ];

        return view('admin.payments.index', [
            'payments' => $payments,
            'stats' => $stats,
            'statuses' => Payment::STATUSES,
            'methods' => Payment::METHODS,
            'filters' => [
                'q' => $search,
                'status' => $status,
                'method' => $method,
            ],
        ]);
    }

    /**
     * Mark a pending studio payment as paid.
     */
    public function markPaid(Payment $payment): RedirectResponse
    {
        if ($payment->payment_status !== 'pending') {
            return back()->with('error', 'Only pending studio payments can be marked as paid.');
        }

        $payment->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        return back()->with('success', "Payment {$payment->transaction_id} marked as paid.");
    }

    /**
     * Refund a paid transaction and release any active booking seat.
     */
    public function refund(Payment $payment): RedirectResponse
    {
        if ($payment->payment_status !== 'paid' || (float) $payment->amount <= 0.0) {
            return back()->with('error', 'Only paid non-zero transactions can be refunded.');
        }

        DB::transaction(function () use ($payment): void {
            $booking = $payment->booking;

            $payment->update([
                'payment_status' => 'refunded',
                'booking_id' => null,
            ]);

            if ($booking !== null) {
                $booking->delete();
            }
        });

        return back()->with('success', "Payment {$payment->transaction_id} has been refunded.");
    }
}
