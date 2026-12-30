@extends('layouts.app')

@section('title', 'Checkout · ' . $yogaClass->class_name)

@section('content')
    @php
        $selectedMethod = old('payment_method', 'upi');
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">Complete Class Booking &amp; Payment</h1>
            <p class="page-subtitle">Choose your preferred payment method to confirm your seat.</p>
        </div>
        <a href="{{ route('classes.show', $yogaClass) }}" class="btn btn-secondary">&larr; Back to Class</a>
    </div>

    <div style="display:grid; grid-template-columns: 1.35fr 0.95fr; gap:24px; align-items:start;">
        <section class="card">
            <div class="card-body">
                <h2 style="margin:0 0 16px; font-size:1.2rem;">Select Payment Method</h2>

                <form method="POST" action="{{ route('checkout.process', $yogaClass) }}" id="checkout-form">
                    @csrf

                    <div style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:10px; margin-bottom:20px;">
                        @foreach ($methods as $key => $label)
                            <label
                                class="detail-box method-option"
                                data-method="{{ $key }}"
                                style="cursor:pointer; display:flex; align-items:center; gap:10px; border-width:2px; border-color: {{ $selectedMethod === $key ? 'var(--primary)' : 'var(--border)' }}; background: {{ $selectedMethod === $key ? 'var(--primary-soft)' : 'var(--surface)' }};"
                            >
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="{{ $key }}"
                                    @checked($selectedMethod === $key)
                                    onchange="togglePaymentFields(this.value)"
                                >
                                <span style="font-weight:700; font-size:0.93rem;">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>

                    @error('payment_method')
                        <span class="field-error" style="display:block; margin-bottom:12px;">{{ $message }}</span>
                    @enderror

                    <div id="panel-upi" class="method-panel" style="display: {{ $selectedMethod === 'upi' ? 'block' : 'none' }};">
                        <div class="field">
                            <label for="upi_id" class="label">UPI ID / VPA <span class="required-mark">*</span></label>
                            <input
                                type="text"
                                id="upi_id"
                                name="upi_id"
                                class="input @error('upi_id') is-invalid @enderror"
                                value="{{ old('upi_id', 'aarav@okaxis') }}"
                                placeholder="e.g., yourname@okaxis or 9876543210@upi"
                            >
                            @error('upi_id')
                                <span class="field-error">{{ $message }}</span>
                            @else
                                <span class="field-hint">Supports Google Pay, PhonePe, Paytm, and BHIM UPI IDs.</span>
                            @enderror
                        </div>
                    </div>

                    <div id="panel-card" class="method-panel" style="display: {{ $selectedMethod === 'card' ? 'block' : 'none' }};">
                        <div class="form-grid">
                            <div class="field form-full">
                                <label for="card_holder" class="label">Cardholder Name <span class="required-mark">*</span></label>
                                <input
                                    type="text"
                                    id="card_holder"
                                    name="card_holder"
                                    class="input @error('card_holder') is-invalid @enderror"
                                    value="{{ old('card_holder', auth()->user()->name) }}"
                                    placeholder="Name printed on card"
                                >
                                @error('card_holder')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field form-full">
                                <label for="card_number" class="label">Card Number <span class="required-mark">*</span></label>
                                <input
                                    type="text"
                                    id="card_number"
                                    name="card_number"
                                    class="input @error('card_number') is-invalid @enderror"
                                    value="{{ old('card_number') }}"
                                    placeholder="4242 4242 4242 4242"
                                    maxlength="23"
                                >
                                @error('card_number')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="card_expiry" class="label">Expiry (MM/YY) <span class="required-mark">*</span></label>
                                <input
                                    type="text"
                                    id="card_expiry"
                                    name="card_expiry"
                                    class="input @error('card_expiry') is-invalid @enderror"
                                    value="{{ old('card_expiry') }}"
                                    placeholder="08/28"
                                    maxlength="5"
                                >
                                @error('card_expiry')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="card_cvv" class="label">CVV <span class="required-mark">*</span></label>
                                <input
                                    type="password"
                                    id="card_cvv"
                                    name="card_cvv"
                                    class="input @error('card_cvv') is-invalid @enderror"
                                    placeholder="123"
                                    maxlength="4"
                                >
                                @error('card_cvv')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div id="panel-netbanking" class="method-panel" style="display: {{ $selectedMethod === 'netbanking' ? 'block' : 'none' }};">
                        <div class="field">
                            <label for="bank_name" class="label">Select Your Bank <span class="required-mark">*</span></label>
                            <select id="bank_name" name="bank_name" class="select @error('bank_name') is-invalid @enderror">
                                <option value="">Choose Bank</option>
                                @foreach ($banks as $bank)
                                    <option value="{{ $bank }}" @selected(old('bank_name') === $bank)>{{ $bank }}</option>
                                @endforeach
                            </select>
                            @error('bank_name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div id="panel-studio_cash" class="method-panel" style="display: {{ $selectedMethod === 'studio_cash' ? 'block' : 'none' }};">
                        <div class="detail-box" style="background: var(--amber-soft); border-color: #f6cd97;">
                            <div style="font-weight:700; color:#9a3412;">Reserve Now &amp; Pay at Studio Desk</div>
                            <p style="margin:6px 0 0; font-size:0.88rem; color:#7c2d12;">
                                Your seat will be reserved immediately with status <strong>Pending (Studio)</strong>. Pay {{ $yogaClass->formattedFee() }} at the reception desk before class starts.
                            </p>
                        </div>
                    </div>

                    <div style="margin-top:24px; padding-top:18px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
                        <span style="font-size:0.86rem; color:var(--muted);">Instant digital receipt generated on confirmation.</span>
                        <button type="submit" class="btn btn-primary" id="submit-payment-btn">
                            {{ $selectedMethod === 'studio_cash' ? 'Reserve Seat (Pay at Studio)' : 'Pay ' . $yogaClass->formattedFee() . ' & Confirm' }}
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <aside class="card" style="overflow:hidden;">
            <div class="class-cover" style="height:165px;">
                <img src="{{ asset($yogaClass->categoryImage()) }}" alt="{{ $yogaClass->yoga_style }}">
                <div class="class-cover-overlay">
                    <div class="class-cover-top">
                        <span class="badge badge-{{ $yogaClass->styleColorKey() }}">{{ $yogaClass->yoga_style }}</span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <h2 style="margin:0 0 6px; font-size:1.2rem;">{{ $yogaClass->class_name }}</h2>
                <p style="margin:0 0 16px; color:var(--muted); font-size:0.9rem;">
                    Instructor: <strong style="color:var(--ink);">{{ $yogaClass->instructor }}</strong>
                </p>

                <div class="meta-list" style="margin-bottom:16px;">
                    <div class="meta-item">
                        <span>Date: <strong>{{ $yogaClass->scheduled_at->format('D, d M Y') }}</strong></span>
                    </div>
                    <div class="meta-item">
                        <span>Time: <strong>{{ $yogaClass->scheduled_at->format('h:i A') }} – {{ $yogaClass->endsAt()->format('h:i A') }}</strong></span>
                    </div>
                    <div class="meta-item">
                        <span>Duration: <strong>{{ $yogaClass->duration_minutes }} min</strong></span>
                    </div>
                    <div class="meta-item">
                        <span>Venue: <strong>{{ $yogaClass->venue }}</strong></span>
                    </div>
                    <div class="meta-item">
                        <span>Seats Left: <strong>{{ $yogaClass->remainingSeats() }} / {{ $yogaClass->capacity }}</strong></span>
                    </div>
                </div>

                <div style="padding-top:14px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-weight:700; color:var(--muted);">Total Payable</span>
                    <span style="font-size:1.45rem; font-weight:800; color:var(--primary);">{{ $yogaClass->formattedFee() }}</span>
                </div>
            </div>
        </aside>
    </div>

    <script>
        function togglePaymentFields(method) {
            document.querySelectorAll('.method-panel').forEach(function (panel) {
                panel.style.display = 'none';
            });
            const activePanel = document.getElementById('panel-' + method);
            if (activePanel) {
                activePanel.style.display = 'block';
            }

            document.querySelectorAll('.method-option').forEach(function (card) {
                const isSelected = card.dataset.method === method;
                card.style.borderColor = isSelected ? 'var(--primary)' : 'var(--border)';
                card.style.background = isSelected ? 'var(--primary-soft)' : 'var(--surface)';
            });

            const btn = document.getElementById('submit-payment-btn');
            if (btn) {
                btn.textContent = method === 'studio_cash'
                    ? 'Reserve Seat (Pay at Studio)'
                    : 'Pay {{ $yogaClass->formattedFee() }} & Confirm';
            }
        }
    </script>
@endsection
