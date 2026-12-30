@extends('layouts.app')

@section('title', 'My Payments - Yoga Class Management System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">My Payments &amp; Receipts</h1>
            <p class="page-subtitle">Total paid across studio sessions: <strong>₹{{ number_format($totalSpent, 2) }}</strong></p>
        </div>
        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">View My Bookings</a>
    </div>

    <section class="card">
        @if ($payments->isEmpty())
            <div class="empty-state">
                <h2 style="margin:0 0 8px; color:var(--ink); font-size:1.2rem;">No payment records yet</h2>
                <p style="margin:0 0 18px;">When you reserve or pay for a yoga class, your transaction receipts will appear here.</p>
                <a href="{{ route('classes.index') }}" class="btn btn-primary">Explore Classes</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Class</th>
                            <th>Method &amp; Details</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Receipt</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            @php
                                $statusBadge = match ($payment->payment_status) {
                                    'paid' => 'badge-emerald',
                                    'pending' => 'badge-today',
                                    default => 'badge-terracotta',
                                };
                            @endphp
                            <tr>
                                <td style="font-weight:700; font-family:monospace;">{{ $payment->transaction_id }}</td>
                                <td>
                                    @if ($payment->yogaClass)
                                        <div style="font-weight:700;">{{ $payment->yogaClass->class_name }}</div>
                                        <span class="badge badge-{{ $payment->yogaClass->styleColorKey() }}">{{ $payment->yogaClass->yoga_style }}</span>
                                    @else
                                        <span>Deleted Class</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-weight:600;">{{ $payment->methodLabel() }}</div>
                                    <div style="font-size:0.82rem; color:var(--muted);">{{ $payment->payment_details }}</div>
                                </td>
                                <td style="font-weight:700;">{{ $payment->formattedAmount() }}</td>
                                <td><span class="badge {{ $statusBadge }}">{{ $payment->statusLabel() }}</span></td>
                                <td>{{ ($payment->paid_at ?? $payment->created_at)->format('d M Y, h:i A') }}</td>
                                <td>
                                    <a href="{{ route('payments.receipt', $payment) }}" class="btn btn-secondary btn-sm">Receipt</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($payments->hasPages())
                {{ $payments->links('vendor.pagination.yoga') }}
            @endif
        @endif
    </section>
@endsection
