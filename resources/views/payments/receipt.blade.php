@extends('layouts.app')

@section('title', 'Payment Receipt · ' . $payment->transaction_id)

@section('content')
    @php
        $statusBadge = match ($payment->payment_status) {
            'paid' => 'badge-emerald',
            'pending' => 'badge-today',
            default => 'badge-terracotta',
        };
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Payment Receipt</h1>
            <p class="page-subtitle">Transaction Reference: <strong>{{ $payment->transaction_id }}</strong></p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <button type="button" onclick="window.print()" class="btn btn-secondary">Print Receipt</button>
            <a href="{{ route('bookings.index') }}" class="btn btn-primary">My Bookings</a>
        </div>
    </div>

    <div class="card" style="max-width:820px; margin:0 auto; overflow:hidden;">
        <div style="padding:24px 28px; background:linear-gradient(125deg, #0f524c, #0f766e, #059669); color:#ffffff; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
            <div>
                <div style="font-size:0.78rem; text-transform:uppercase; letter-spacing:0.06em; opacity:0.85; font-weight:700;">
                    Yoga Class Management System
                </div>
                <div style="font-size:1.5rem; font-weight:800; margin-top:4px;">{{ $payment->formattedAmount() }}</div>
            </div>
            <span class="badge {{ $statusBadge }}" style="font-size:0.85rem; padding:6px 14px;">
                {{ $payment->statusLabel() }}
            </span>
        </div>

        <div class="card-body" style="padding:28px;">
            <div class="detail-grid">
                <div class="detail-box">
                    <div class="detail-label">Transaction ID</div>
                    <div class="detail-value" style="font-size:0.93rem;">{{ $payment->transaction_id }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Payment Method</div>
                    <div class="detail-value">{{ $payment->methodLabel() }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Payment Details</div>
                    <div class="detail-value" style="font-size:0.93rem;">{{ $payment->payment_details ?? '—' }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Member</div>
                    <div class="detail-value">{{ $payment->user?->name ?? 'Member' }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Email</div>
                    <div class="detail-value" style="font-size:0.93rem;">{{ $payment->user?->email ?? '—' }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Date Recorded</div>
                    <div class="detail-value" style="font-size:0.93rem;">
                        {{ ($payment->paid_at ?? $payment->created_at)->format('d M Y, h:i A') }}
                    </div>
                </div>
            </div>

            @if ($payment->yogaClass)
                <div style="margin-top:22px; padding:18px; border:1px solid var(--border); border-radius:14px; background:var(--surface-soft); display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
                    <div style="display:flex; align-items:center; gap:14px;">
                        <img src="{{ asset($payment->yogaClass->categoryImage()) }}" alt="{{ $payment->yogaClass->yoga_style }}" class="class-thumb" style="width:74px; height:52px;">
                        <div>
                            <div style="font-weight:800; font-size:1.05rem;">{{ $payment->yogaClass->class_name }}</div>
                            <div style="font-size:0.86rem; color:var(--muted);">
                                {{ $payment->yogaClass->yoga_style }} &middot; {{ $payment->yogaClass->instructor }} &middot; {{ $payment->yogaClass->venue }}
                            </div>
                            <div style="font-size:0.86rem; color:var(--muted);">
                                {{ $payment->yogaClass->scheduled_at->format('D, d M Y · h:i A') }}
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('classes.show', $payment->yogaClass) }}" class="btn btn-secondary btn-sm">View Class</a>
                </div>
            @endif
        </div>
    </div>
@endsection
