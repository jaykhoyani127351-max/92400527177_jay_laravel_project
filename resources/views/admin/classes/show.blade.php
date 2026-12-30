@extends('layouts.app')

@section('title', $yogaClass->class_name . ' Roster · Admin Panel')

@section('content')
    @php
        $status = $yogaClass->scheduleStatus();
        $statusClass = match ($status) {
            'Today' => 'badge-today',
            'Completed' => 'badge-completed',
            default => 'badge-upcoming',
        };
    @endphp

    <div class="page-header">
        <div>
            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:8px;">
                <span class="badge badge-{{ $yogaClass->styleColorKey() }}">{{ $yogaClass->yoga_style }}</span>
                <span class="badge {{ $statusClass }}">{{ $status }}</span>
            </div>
            <h1 class="page-title">{{ $yogaClass->class_name }}</h1>
            <p class="page-subtitle">Instructor: <strong>{{ $yogaClass->instructor }}</strong> &middot; {{ $yogaClass->venue }}</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">&larr; All Classes</a>
            <a href="{{ route('admin.classes.edit', $yogaClass) }}" class="btn btn-primary">Edit Class</a>
            <form
                method="POST"
                action="{{ route('admin.classes.destroy', $yogaClass) }}"
                onsubmit="return confirm('Delete class &quot;{{ addslashes($yogaClass->class_name) }}&quot;?');"
            >
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete Class</button>
            </form>
        </div>
    </div>

    <div class="card" style="margin-bottom:24px;">
        <div class="card-body">
            <div class="detail-grid">
                <div class="detail-box">
                    <div class="detail-label">Date &amp; Time</div>
                    <div class="detail-value">
                        {{ $yogaClass->scheduled_at->format('D, d M Y') }}<br>
                        <span style="font-size:0.88rem; color:var(--muted);">
                            {{ $yogaClass->scheduled_at->format('h:i A') }} – {{ $yogaClass->endsAt()->format('h:i A') }} ({{ $yogaClass->duration_minutes }} min)
                        </span>
                    </div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Bookings / Capacity</div>
                    <div class="detail-value">{{ $yogaClass->bookedCount() }} / {{ $yogaClass->capacity }} seats</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Class Fee</div>
                    <div class="detail-value">{{ $yogaClass->formattedFee() }}</div>
                </div>
            </div>

            @if ($yogaClass->description)
                <div style="margin-top:18px; padding-top:16px; border-top:1px solid var(--border);">
                    <div class="detail-label" style="margin-bottom:6px;">Notes</div>
                    <p style="margin:0;">{{ $yogaClass->description }}</p>
                </div>
            @endif
        </div>
    </div>

    <section class="card">
        <div class="card-body" style="padding-bottom:10px;">
            <h2 style="margin:0; font-size:1.15rem;">Enrolled Members ({{ $yogaClass->confirmedBookings->count() }})</h2>
        </div>

        @if ($yogaClass->confirmedBookings->isEmpty())
            <div class="empty-state" style="padding:36px 20px;">
                <p style="margin:0;">No members have booked this class yet.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Member Name</th>
                            <th>Email</th>
                            <th>Reserved On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($yogaClass->confirmedBookings as $booking)
                            <tr>
                                <td style="font-weight:600;">{{ $booking->user?->name ?? 'Unknown User' }}</td>
                                <td>{{ $booking->user?->email ?? '—' }}</td>
                                <td>{{ $booking->created_at->format('d M Y, h:i A') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" onsubmit="return confirm('Remove this member booking?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
