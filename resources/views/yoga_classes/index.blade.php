@extends('layouts.app')

@section('title', 'Explore Yoga Classes - Yoga Class Management System')

@section('content')
    <section class="hero">
        <div>
            <span class="hero-eyebrow">Mindful Movement &amp; Daily Schedules</span>
            <h1 class="hero-title">Find Your Flow &amp; Reserve Your Mat</h1>
            <p class="hero-copy">
                Browse vibrant studio schedules by yoga style, instructor, or date. View real-time seat availability and reserve your spot in seconds.
            </p>
            <div class="hero-actions">
                <a href="{{ route('classes.index', ['schedule' => 'upcoming']) }}" class="btn btn-light">
                    Browse Upcoming Classes
                </a>
                @auth
                    <a href="{{ route('bookings.index') }}" class="btn btn-ghost-light">
                        My Bookings
                    </a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.classes.index') }}" class="btn btn-ghost-light">
                            Open Admin Panel
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost-light">
                        Member / Admin Sign In
                    </a>
                @endauth
            </div>
        </div>

        <div class="hero-metrics" aria-label="Studio schedule metrics">
            <div class="hero-metric">
                <div class="hero-metric-label">Total Classes</div>
                <div class="hero-metric-value">{{ $stats['total_classes'] }}</div>
            </div>
            <div class="hero-metric">
                <div class="hero-metric-label">Upcoming Sessions</div>
                <div class="hero-metric-value">{{ $stats['upcoming_classes'] }}</div>
            </div>
            <div class="hero-metric">
                <div class="hero-metric-label">Today's Classes</div>
                <div class="hero-metric-value">{{ $stats['today_classes'] }}</div>
            </div>
            <div class="hero-metric">
                <div class="hero-metric-label">Upcoming Capacity</div>
                <div class="hero-metric-value">{{ $stats['upcoming_seats'] }}</div>
            </div>
        </div>
    </section>

    <section class="card" style="margin-bottom: 24px;">
        <div class="card-body">
            <form method="GET" action="{{ route('classes.index') }}" class="filter-grid">
                <div class="field">
                    <label for="q" class="label">Search by Style, Instructor, or Class</label>
                    <input
                        type="search"
                        id="q"
                        name="q"
                        class="input"
                        value="{{ $filters['q'] }}"
                        placeholder="e.g., Vinyasa, Ananya, Sunrise..."
                    >
                </div>

                <div class="field">
                    <label for="style" class="label">Yoga Style</label>
                    <select id="style" name="style" class="select">
                        <option value="">All Styles</option>
                        @foreach ($styles as $styleOption)
                            <option value="{{ $styleOption }}" @selected($filters['style'] === $styleOption)>
                                {{ $styleOption }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="schedule" class="label">Schedule Window</label>
                    <select id="schedule" name="schedule" class="select">
                        @foreach ($scheduleFilters as $key => $label)
                            <option value="{{ $key }}" @selected($filters['schedule'] === $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="date" class="label">Specific Date</label>
                    <input
                        type="date"
                        id="date"
                        name="date"
                        class="input"
                        value="{{ $filters['date'] }}"
                    >
                </div>

                <div style="display:flex; gap:8px;">
                    <button type="submit" class="btn btn-primary">Search</button>
                    @if ($filters['q'] !== '' || $filters['style'] !== '' || $filters['schedule'] !== 'all' || $filters['date'] !== '')
                        <a href="{{ route('classes.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="tabs" role="navigation" aria-label="Quick schedule filters">
                @foreach ($scheduleFilters as $key => $label)
                    <a
                        href="{{ route('classes.index', array_filter([
                            'q' => $filters['q'] ?: null,
                            'style' => $filters['style'] ?: null,
                            'schedule' => $key,
                            'date' => $filters['date'] ?: null,
                        ])) }}"
                        class="tab {{ $filters['schedule'] === $key ? 'active' : '' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    @if ($classes->isEmpty())
        <section class="card">
            <div class="empty-state">
                <h2 style="margin:0 0 8px; color:var(--ink); font-size:1.25rem;">No yoga classes match your filters</h2>
                <p style="margin:0 0 18px;">
                    Try clearing your search or choosing another schedule window.
                </p>
                <a href="{{ route('classes.index') }}" class="btn btn-primary">Show All Schedules</a>
            </div>
        </section>
    @else
        <section class="class-grid" aria-label="Yoga class schedule cards">
            @foreach ($classes as $yogaClass)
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
                    $fillClass = $remaining === 0 ? 'full' : ($occupancy >= 80 ? 'near-full' : '');
                    $bookingId = $userBookedIds[$yogaClass->id] ?? null;
                @endphp
                <article class="class-card">
                    <div class="class-cover">
                        <img
                            src="{{ asset($yogaClass->categoryImage()) }}"
                            alt="{{ $yogaClass->yoga_style }} yoga session cover"
                            loading="lazy"
                        >
                        <div class="class-cover-overlay">
                            <div class="class-cover-top">
                                <span class="badge badge-{{ $colorKey }}">{{ $yogaClass->yoga_style }}</span>
                                <span class="badge {{ $statusClass }}">{{ $status }}</span>
                            </div>
                            <div class="class-cover-bottom">
                                <span class="cover-venue">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    {{ $yogaClass->venue }}
                                </span>
                                <span class="cover-fee">{{ $yogaClass->formattedFee() }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="class-card-body">
                        <div>
                            <h2 class="class-title">
                                <a href="{{ route('classes.show', $yogaClass) }}">{{ $yogaClass->class_name }}</a>
                            </h2>
                            <div style="font-size:0.88rem; color:var(--muted); margin-top:4px;">
                                Instructor: <strong style="color:var(--ink);">{{ $yogaClass->instructor }}</strong>
                            </div>
                        </div>

                        <div class="meta-list">
                            <div class="meta-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                <span><strong>{{ $yogaClass->scheduled_at->format('D, d M Y') }}</strong></span>
                            </div>
                            <div class="meta-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <span>{{ $yogaClass->scheduled_at->format('h:i A') }} – {{ $yogaClass->endsAt()->format('h:i A') }} ({{ $yogaClass->duration_minutes }} min)</span>
                            </div>
                        </div>

                        <div class="seat-meter">
                            <div class="seat-meter-row">
                                <span>{{ $remaining }} of {{ $yogaClass->capacity }} seats left</span>
                                <span>{{ $occupancy }}% full</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill {{ $fillClass }}" style="width: {{ $occupancy }}%;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="class-card-footer">
                        <span class="price-tag">{{ $yogaClass->formattedFee() }}</span>
                        <div class="actions">
                            <a href="{{ route('classes.show', $yogaClass) }}" class="btn btn-secondary btn-sm">Details</a>
                            @if ($bookingId !== null)
                                <form method="POST" action="{{ route('bookings.destroy', $bookingId) }}" onsubmit="return confirm('Cancel your seat in this class?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Cancel Seat</button>
                                </form>
                            @elseif ($status === 'Completed')
                                <span class="btn btn-disabled btn-sm">Ended</span>
                            @elseif ($remaining === 0)
                                <span class="btn btn-disabled btn-sm">Full</span>
                            @elseif (auth()->check())
                                @if ((float) $yogaClass->fee > 0)
                                    <a href="{{ route('checkout.show', $yogaClass) }}" class="btn btn-primary btn-sm">Pay &amp; Book</a>
                                @else
                                    <form method="POST" action="{{ route('bookings.store', $yogaClass) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm">Book Free</button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Sign in to Book</a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        @if ($classes->hasPages())
            <div class="card" style="margin-top: 22px;">
                {{ $classes->links('vendor.pagination.yoga') }}
            </div>
        @endif
    @endif
@endsection
