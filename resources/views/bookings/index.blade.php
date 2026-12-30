@extends('layouts.app')

@section('title', 'My Bookings - Yoga Class Management System')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">My Booked Yoga Classes</h1>
            <p class="page-subtitle">Manage your upcoming studio reservations and review past sessions.</p>
        </div>
        <a href="{{ route('classes.index') }}" class="btn btn-primary">Explore More Classes</a>
    </div>

    <section class="card" style="margin-bottom:24px;">
        <div class="card-body" style="padding-bottom:10px;">
            <h2 style="margin:0; font-size:1.15rem;">Upcoming Reservations ({{ $upcomingBookings->count() }})</h2>
        </div>

        @if ($upcomingBookings->isEmpty())
            <div class="empty-state" style="padding:36px 20px;">
                <p style="margin:0 0 14px;">You don't have any upcoming class reservations yet.</p>
                <a href="{{ route('classes.index', ['schedule' => 'upcoming']) }}" class="btn btn-primary">Browse Upcoming Classes</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Class &amp; Style</th>
                            <th>Instructor</th>
                            <th>Date &amp; Time</th>
                            <th>Venue</th>
                            <th>Payment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($upcomingBookings as $booking)
                            @php($yogaClass = $booking->yogaClass)
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:12px;">
                                        <img src="{{ asset($yogaClass->categoryImage()) }}" alt="{{ $yogaClass->yoga_style }}" class="class-thumb">
                                        <div>
                                            <div style="font-weight:700;">
                                                <a href="{{ route('classes.show', $yogaClass) }}">{{ $yogaClass->class_name }}</a>
                                            </div>
                                            <span class="badge badge-{{ $yogaClass->styleColorKey() }}" style="margin-top:4px;">{{ $yogaClass->yoga_style }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $yogaClass->instructor }}</td>
                                <td>
                                    <div style="font-weight:600;">{{ $yogaClass->scheduled_at->format('D, d M Y') }}</div>
                                    <div style="font-size:0.84rem; color:var(--muted);">
                                        {{ $yogaClass->scheduled_at->format('h:i A') }} – {{ $yogaClass->endsAt()->format('h:i A') }}
                                    </div>
                                </td>
                                <td>{{ $yogaClass->venue }}</td>
                                <td>
                                    <div style="font-weight:700;">{{ $yogaClass->formattedFee() }}</div>
                                    @if ($booking->payment)
                                        <span class="badge {{ $booking->payment->payment_status === 'paid' ? 'badge-emerald' : 'badge-today' }}" style="margin-top:4px;">
                                            {{ $booking->payment->statusLabel() }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('classes.show', $yogaClass) }}" class="btn btn-secondary btn-sm">View</a>
                                        @if ($booking->payment)
                                            <a href="{{ route('payments.receipt', $booking->payment) }}" class="btn btn-secondary btn-sm">Receipt</a>
                                        @endif
                                        <form method="POST" action="{{ route('bookings.destroy', $booking) }}" onsubmit="return confirm('Cancel your seat in &quot;{{ addslashes($yogaClass->class_name) }}&quot;?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($pastBookings->isNotEmpty())
        <section class="card">
            <div class="card-body" style="padding-bottom:10px;">
                <h2 style="margin:0; font-size:1.15rem;">Past Attended Sessions ({{ $pastBookings->count() }})</h2>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Class &amp; Style</th>
                            <th>Instructor</th>
                            <th>Date &amp; Time</th>
                            <th>Venue</th>
                            <th>Fee</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pastBookings as $booking)
                            @php($yogaClass = $booking->yogaClass)
                            <tr>
                                <td>
                                    <div style="font-weight:700;">{{ $yogaClass->class_name }}</div>
                                    <span class="badge badge-{{ $yogaClass->styleColorKey() }}" style="margin-top:4px;">{{ $yogaClass->yoga_style }}</span>
                                </td>
                                <td>{{ $yogaClass->instructor }}</td>
                                <td>{{ $yogaClass->scheduled_at->format('D, d M Y · h:i A') }}</td>
                                <td>{{ $yogaClass->venue }}</td>
                                <td>{{ $yogaClass->formattedFee() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
