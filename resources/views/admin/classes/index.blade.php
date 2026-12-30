@extends('layouts.app')

@section('title', 'Admin Panel · Manage Yoga Classes')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Admin Studio Schedule Manager</h1>
            <p class="page-subtitle">Create, update, inspect bookings, and manage all yoga classes across your studio.</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">View All Bookings</a>
            <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">+ Schedule New Class</a>
        </div>
    </div>

    <section class="stats-grid" aria-label="Admin KPIs">
        <div class="stat-card">
            <div class="stat-label">Total Classes</div>
            <div class="stat-value">{{ $stats['total_classes'] }}</div>
        </div>
        <div class="stat-card stat-emerald">
            <div class="stat-label">Upcoming Sessions</div>
            <div class="stat-value">{{ $stats['upcoming_classes'] }}</div>
        </div>
        <div class="stat-card stat-amber">
            <div class="stat-label">Confirmed Bookings</div>
            <div class="stat-value">{{ $stats['confirmed_bookings'] }}</div>
        </div>
        <div class="stat-card stat-plum">
            <div class="stat-label">Collected Revenue</div>
            <div class="stat-value">₹{{ number_format($stats['collected_revenue'], 0) }}</div>
        </div>
        <div class="stat-card stat-coral">
            <div class="stat-label">Upcoming Occupancy</div>
            <div class="stat-value">{{ $stats['occupancy_rate'] }}%</div>
        </div>
    </section>

    <section class="card" style="margin-bottom: 20px;">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.classes.index') }}" class="filter-grid">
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
                    <button type="submit" class="btn btn-primary">Filter</button>
                    @if ($filters['q'] !== '' || $filters['style'] !== '' || $filters['schedule'] !== 'all' || $filters['date'] !== '')
                        <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="tabs" role="navigation" aria-label="Admin quick schedule filters">
                @foreach ($scheduleFilters as $key => $label)
                    <a
                        href="{{ route('admin.classes.index', array_filter([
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

    <section class="card">
        @if ($classes->isEmpty())
            <div class="empty-state">
                <h2 style="margin:0 0 8px; color:var(--ink); font-size:1.2rem;">No yoga classes found</h2>
                <p style="margin:0 0 18px;">
                    Adjust your filters or schedule a new class to populate this list.
                </p>
                <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">+ Schedule New Class</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Class &amp; Style</th>
                            <th>Instructor</th>
                            <th>Date &amp; Time</th>
                            <th>Duration</th>
                            <th>Venue</th>
                            <th>Booked / Capacity</th>
                            <th>Fee</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($classes as $yogaClass)
                            @php
                                $status = $yogaClass->scheduleStatus();
                                $statusClass = match ($status) {
                                    'Today' => 'badge-today',
                                    'Completed' => 'badge-completed',
                                    default => 'badge-upcoming',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:12px;">
                                        <img src="{{ asset($yogaClass->categoryImage()) }}" alt="{{ $yogaClass->yoga_style }}" class="class-thumb">
                                        <div>
                                            <div style="font-weight:700; color:var(--ink);">
                                                <a href="{{ route('admin.classes.show', $yogaClass) }}">{{ $yogaClass->class_name }}</a>
                                            </div>
                                            <div style="margin-top:4px;">
                                                <span class="badge badge-{{ $yogaClass->styleColorKey() }}">{{ $yogaClass->yoga_style }}</span>
                                            </div>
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
                                <td>{{ $yogaClass->duration_minutes }} min</td>
                                <td>{{ $yogaClass->venue }}</td>
                                <td>
                                    <div style="font-weight:600;">{{ $yogaClass->bookedCount() }} / {{ $yogaClass->capacity }}</div>
                                    <div style="font-size:0.78rem; color:var(--muted);">{{ $yogaClass->remainingSeats() }} left</div>
                                </td>
                                <td style="font-weight:600;">{{ $yogaClass->formattedFee() }}</td>
                                <td>
                                    <span class="badge {{ $statusClass }}">{{ $status }}</span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('admin.classes.show', $yogaClass) }}" class="btn btn-secondary btn-sm">Roster</a>
                                        <a href="{{ route('admin.classes.edit', $yogaClass) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.classes.destroy', $yogaClass) }}"
                                            onsubmit="return confirm('Delete class &quot;{{ addslashes($yogaClass->class_name) }}&quot;? All associated bookings will also be removed.');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($classes->hasPages())
                {{ $classes->links('vendor.pagination.yoga') }}
            @endif
        @endif
    </section>
@endsection
