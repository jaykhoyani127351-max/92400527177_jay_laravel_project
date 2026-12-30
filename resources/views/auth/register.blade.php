@extends('layouts.app')

@section('title', 'Join Studio - Yoga Class Management System')

@section('content')
    <div class="auth-shell">
        <div class="auth-aside">
            <div>
                <span class="hero-eyebrow">New Member Registration</span>
                <h1 style="margin:0 0 10px; font-size:1.7rem; line-height:1.2;">Start Your Practice With Us</h1>
                <p style="margin:0; color:rgba(255,255,255,0.86); font-size:0.93rem;">
                    Create a free member account to reserve mats across Hatha, Vinyasa, Ashtanga, Yin, and Restorative sessions.
                </p>
            </div>
            <div class="demo-box">
                Already registered or testing the Admin Panel?
                <div style="margin-top:10px;">
                    <a href="{{ route('login') }}" class="btn btn-light btn-sm">Go to Sign In</a>
                </div>
            </div>
        </div>

        <div class="auth-form-pane">
            <h2 style="margin:0 0 6px; font-size:1.45rem;">Create Member Account</h2>
            <p style="margin:0 0 22px; color:var(--muted); font-size:0.9rem;">
                Fill in your details to join the studio portal.
            </p>

            <form method="POST" action="{{ route('register.store') }}" style="display:grid; gap:15px;">
                @csrf

                <div class="field">
                    <label for="name" class="label">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="input @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        required
                        autofocus
                    >
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="email" class="label">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="input @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        required
                    >
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password" class="label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="input @error('password') is-invalid @enderror"
                        minlength="6"
                        required
                    >
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation" class="label">Confirm Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="input"
                        minlength="6"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Create Account</button>
            </form>
        </div>
    </div>
@endsection
