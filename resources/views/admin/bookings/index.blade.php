@extends('layouts.app')

@section('title', 'All Member Bookings · Admin Panel')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Member Bookings Directory</h1>
            <p class="page-subtitle">Monitor reservations across all yoga classes and manage member seats.</p>
        </div>
        <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">&larr; Back to Classes</a>
    </div>

    <section class="card" style="margin-bottom: 20px;">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.bookings.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
                <div class="field" style="flex:1; min-width:240px;">
                    <label for="q" class="label">Search by Member Name, Email, Class, or Style</label>
                    <input type="search" id="q" name="q" class="input" value="{{ $search }}" placeholder="Search bookings...">
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
                @if ($search !== '')
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </form>
        </div>
    </section>

    <section class="card">
        @if ($bookings->isEmpty())
            <div class="empty-state">
                <h2 style="margin:0 0 8px; color:var(--ink); font-size:1.2rem;">No bookings found</h2>
                <p style="margin:0;">Member reservations will appear here once classes are booked.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Class &amp; Style</th>
                            <th>Schedule</th>
                            <th>Payment</th>
                            <th>Reserved On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td>
                                    <div style="font-weight:700;">{{ $booking->user?->name ?? 'Unknown' }}</div>
                                    <div style="font-size:0.83rem; color:var(--muted);">{{ $booking->user?->email ?? '' }}</div>
                                </td>
                                <td>
                                    @if ($booking->yogaClass)
                                        <a href="{{ route('admin.classes.show', $booking->yogaClass) }}" style="font-weight:600;">
                                            {{ $booking->yogaClass->class_name }}
                                        </a>
                                        <div style="margin-top:4px;">
                                            <span class="badge badge-{{ $booking->yogaClass->styleColorKey() }}">{{ $booking->yogaClass->yoga_style }}</span>
                                        </div>
                                    @else
                                        <span>Deleted Class</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $booking->yogaClass?->scheduled_at->format('D, d M Y · h:i A') ?? '—' }}
                                </td>
                                <td>
                                    @if ($booking->payment)
                                        <div style="font-weight:700;">{{ $booking->payment->formattedAmount() }}</div>
                                        <span class="badge {{ $booking->payment->payment_status === 'paid' ? 'badge-emerald' : 'badge-today' }}">
                                            {{ $booking->payment->statusLabel() }}
                                        </span>
                                    @else
                                        <span>—</span>
                                    @endif
                                </td>
                                <td>{{ $booking->created_at->format('d M Y, h:i A') }}</td>
                                <td>
                                    <div class="actions">
                                        @if ($booking->payment)
                                            <a href="{{ route('payments.receipt', $booking->payment) }}" class="btn btn-secondary btn-sm">Receipt</a>
                                        @endif
                                        <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" onsubmit="return confirm('Cancel this member booking?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Cancel Booking</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($bookings->hasPages())
                {{ $bookings->links('vendor.pagination.yoga') }}
            @endif
        @endif
    </section>
@endsection
