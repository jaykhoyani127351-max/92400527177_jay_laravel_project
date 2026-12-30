@extends('layouts.app')

@section('title', 'Sign In - Yoga Class Management System')

@section('content')
    <div class="auth-shell">
        <div class="auth-aside">
            <div>
                <span class="hero-eyebrow">Member &amp; Admin Access</span>
                <h1 style="margin:0 0 10px; font-size:1.7rem; line-height:1.2;">Welcome Back to Your Yoga Studio Portal</h1>
                <p style="margin:0; color:rgba(255,255,255,0.86); font-size:0.93rem;">
                    Sign in as a studio member to book and manage your classes, or sign in as an administrator to create, edit, and oversee schedules.
                </p>
            </div>

            <div class="demo-box">
                <div style="font-weight:700; margin-bottom:8px;">Quick Demo Credentials</div>
                <div style="margin-bottom:8px;">
                    <strong>Admin:</strong> <code>admin@yogaportal.test</code> / <code>password</code>
                </div>
                <div style="margin-bottom:12px;">
                    <strong>Member:</strong> <code>user@yogaportal.test</code> / <code>password</code>
                </div>
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <button type="button" class="btn btn-light btn-sm" onclick="fillCredentials('admin@yogaportal.test', 'password')">
                        Fill Admin
                    </button>
                    <button type="button" class="btn btn-ghost-light btn-sm" onclick="fillCredentials('user@yogaportal.test', 'password')">
                        Fill Member
                    </button>
                </div>
            </div>
        </div>

        <div class="auth-form-pane">
            <h2 style="margin:0 0 6px; font-size:1.45rem;">Sign In</h2>
            <p style="margin:0 0 22px; color:var(--muted); font-size:0.9rem;">
                Enter your email and password to continue.
            </p>

            <form method="POST" action="{{ route('login.attempt') }}" style="display:grid; gap:16px;">
                @csrf

                <div class="field">
                    <label for="email" class="label">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="input @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        required
                        autofocus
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
                        required
                    >
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <label style="display:inline-flex; align-items:center; gap:8px; font-size:0.88rem; color:var(--muted); cursor:pointer;">
                    <input type="checkbox" name="remember" value="1">
                    Keep me signed in
                </label>

                <button type="submit" class="btn btn-primary" style="width:100%;">Sign In</button>
            </form>

            <p style="margin:20px 0 0; font-size:0.88rem; color:var(--muted); text-align:center;">
                New member? <a href="{{ route('register') }}" style="color:var(--primary); font-weight:700;">Create an account</a>
            </p>
        </div>
    </div>

    <script>
        function fillCredentials(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
@endsection
