@extends('layouts.app')

@section('title', $yogaClass->class_name . ' - Yoga Class Management System')

@section('content')
    @php
        $status = $yogaClass->scheduleStatus();
        $statusClass = match ($status) {
            'Today' => 'badge-today',
            'Completed' => 'badge-completed',
            default => 'badge-upcoming',
        };
        $colorKey = $yogaClass->styleColorKey();
        $remaining = $yogaClass->remainingSeats();
        $occupancy = $yogaClass->occupancyPercent();
    @endphp

    <div class="page-header">
        <div>
            <a href="{{ route('classes.index') }}" class="btn btn-secondary btn-sm">&larr; Back to Classes</a>
        </div>
        @if (auth()->check() && auth()->user()->isAdmin())
            <a href="{{ route('admin.classes.edit', $yogaClass) }}" class="btn btn-secondary">Edit in Admin</a>
        @endif
    </div>

    <div class="card" style="overflow:hidden;">
        <div class="show-hero">
            <img src="{{ asset($yogaClass->categoryImage()) }}" alt="{{ $yogaClass->yoga_style }} yoga session banner">
            <div class="show-hero-overlay">
                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:10px;">
                    <span class="badge badge-{{ $colorKey }}">{{ $yogaClass->yoga_style }}</span>
                    <span class="badge {{ $statusClass }}">{{ $status }}</span>
                </div>
                <h1 class="page-title" style="color:#ffffff;">{{ $yogaClass->class_name }}</h1>
                <p style="margin:6px 0 0; color:rgba(255,255,255,0.92);">
                    Led by <strong>{{ $yogaClass->instructor }}</strong> at {{ $yogaClass->venue }}
                </p>
            </div>
        </div>

        <div class="card-body">
            <div class="detail-grid">
                <div class="detail-box">
                    <div class="detail-label">Yoga Style</div>
                    <div class="detail-value">{{ $yogaClass->yoga_style }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Instructor</div>
                    <div class="detail-value">{{ $yogaClass->instructor }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Venue</div>
                    <div class="detail-value">{{ $yogaClass->venue }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Class Date</div>
                    <div class="detail-value">{{ $yogaClass->scheduled_at->format('l, d F Y') }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Time Slot</div>
                    <div class="detail-value">
                        {{ $yogaClass->scheduled_at->format('h:i A') }} – {{ $yogaClass->endsAt()->format('h:i A') }}
                    </div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Duration</div>
                    <div class="detail-value">{{ $yogaClass->duration_minutes }} minutes</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Seats Available</div>
                    <div class="detail-value">{{ $remaining }} / {{ $yogaClass->capacity }} seats</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Class Fee</div>
                    <div class="detail-value">{{ $yogaClass->formattedFee() }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Occupancy</div>
                    <div class="detail-value">{{ $occupancy }}%</div>
                </div>
            </div>

            @if ($yogaClass->description)
                <div style="margin-top:20px; padding-top:18px; border-top:1px solid var(--border);">
                    <div class="detail-label" style="margin-bottom:6px;">Class Focus &amp; Notes</div>
                    <p style="margin:0; color:var(--ink); white-space:pre-line;">{{ $yogaClass->description }}</p>
                </div>
            @endif

            <div style="margin-top:22px; padding-top:18px; border-top:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
                <div style="font-size:0.9rem; color:var(--muted);">
                    @if ($userBooking)
                        You have a confirmed reservation for this session.
                    @elseif ($status === 'Completed')
                        This session has already taken place.
                    @elseif ($remaining === 0)
                        All mats for this class are currently reserved.
                    @else
                        Reserve your mat now — {{ $remaining }} {{ $remaining === 1 ? 'seat' : 'seats' }} remaining.
                    @endif
                </div>

                <div>
                    @if ($userBooking)
                        <form method="POST" action="{{ route('bookings.destroy', $userBooking) }}" onsubmit="return confirm('Cancel your reservation for this class?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Cancel My Booking</button>
                        </form>
                    @elseif ($status === 'Completed')
                        <span class="btn btn-disabled">Session Completed</span>
                    @elseif ($remaining === 0)
                        <span class="btn btn-disabled">Class Full</span>
                    @elseif (auth()->check())
                        @if ((float) $yogaClass->fee > 0)
                            <a href="{{ route('checkout.show', $yogaClass) }}" class="btn btn-primary">
                                Proceed to Payment ({{ $yogaClass->formattedFee() }})
                            </a>
                        @else
                            <form method="POST" action="{{ route('bookings.store', $yogaClass) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary">Reserve Free Seat</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Sign In to Book Seat</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
