@extends('layouts.app')

@section('title', 'Payments & Revenue · Admin Panel')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Payments &amp; Revenue Management</h1>
            <p class="page-subtitle">Track collected fees, pending Pay-at-Studio reservations, and refunds.</p>
        </div>
        <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">&larr; Back to Classes</a>
    </div>

    <section class="stats-grid" style="grid-template-columns: repeat(4, minmax(0, 1fr));">
        <div class="stat-card stat-emerald">
            <div class="stat-label">Collected Revenue</div>
            <div class="stat-value">₹{{ number_format($stats['collected_revenue'], 2) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Paid Transactions</div>
            <div class="stat-value">{{ $stats['paid_count'] }}</div>
        </div>
        <div class="stat-card stat-amber">
            <div class="stat-label">Pending Studio Desk</div>
            <div class="stat-value">₹{{ number_format($stats['pending_amount'], 2) }}</div>
        </div>
        <div class="stat-card stat-coral">
            <div class="stat-label">Refunded Total</div>
            <div class="stat-value">₹{{ number_format($stats['refunded_amount'], 2) }}</div>
        </div>
    </section>

    <section class="card" style="margin-bottom:20px;">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.payments.index') }}" class="filter-grid" style="grid-template-columns: 2fr 1fr 1fr auto;">
                <div class="field">
                    <label for="q" class="label">Search Transaction, Member, or Class</label>
                    <input type="search" id="q" name="q" class="input" value="{{ $filters['q'] }}" placeholder="YOG-..., member name, class...">
                </div>

                <div class="field">
                    <label for="status" class="label">Payment Status</label>
                    <select id="status" name="status" class="select">
                        <option value="">All Statuses</option>
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($filters['status'] === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="method" class="label">Payment Method</label>
                    <select id="method" name="method" class="select">
                        <option value="">All Methods</option>
                        @foreach ($methods as $key => $label)
                            <option value="{{ $key }}" @selected($filters['method'] === $key)>{{ $label }}</option>
                        @endforeach
                        <option value="free" @selected($filters['method'] === 'free')>Free Pass</option>
                    </select>
                </div>

                <div style="display:flex; gap:8px;">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    @if ($filters['q'] !== '' || $filters['status'] !== '' || $filters['method'] !== '')
                        <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <section class="card">
        @if ($payments->isEmpty())
            <div class="empty-state">
                <h2 style="margin:0 0 8px; color:var(--ink); font-size:1.2rem;">No payment records found</h2>
                <p style="margin:0;">Transactions will appear here when members book classes.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Member</th>
                            <th>Class</th>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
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
                                    <div style="font-weight:700;">{{ $payment->user?->name ?? 'Unknown' }}</div>
                                    <div style="font-size:0.82rem; color:var(--muted);">{{ $payment->user?->email ?? '' }}</div>
                                </td>
                                <td>
                                    @if ($payment->yogaClass)
                                        <a href="{{ route('admin.classes.show', $payment->yogaClass) }}" style="font-weight:600;">
                                            {{ $payment->yogaClass->class_name }}
                                        </a>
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
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('payments.receipt', $payment) }}" class="btn btn-secondary btn-sm">Receipt</a>
                                        @if ($payment->payment_status === 'pending')
                                            <form method="POST" action="{{ route('admin.payments.markPaid', $payment) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-primary btn-sm">Mark Paid</button>
                                            </form>
                                        @elseif ($payment->payment_status === 'paid' && (float) $payment->amount > 0)
                                            <form method="POST" action="{{ route('admin.payments.refund', $payment) }}" onsubmit="return confirm('Refund {{ $payment->transaction_id }} and release seat?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-danger btn-sm">Refund</button>
                                            </form>
                                        @endif
                                    </div>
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
