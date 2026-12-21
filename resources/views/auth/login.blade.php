@extends('layouts.site')

@section('title', 'Log in | MediFind')

@section('content')
<div class="mf-auth">
    <div class="mf-auth-side">
        <span class="mf-kicker" style="color:#9fe6c4">Welcome back</span>
        <h2>Log in to reserve medicines and track your pickups.</h2>
        <p>One account for customers, pharmacy staff, pharmacy owners and admins. You will be taken to your own dashboard.</p>
        <ul>
            <li>Log in with your email address or phone number</li>
            <li>See stock, prices and opening hours in real time</li>
            <li>Get directions with car, bike and walking time</li>
            <li>Forgot your password? Reset it by email</li>
        </ul>
    </div>

    <div class="mf-auth-card">
        <h1 class="mf-h1">Log in</h1>
        <p class="mf-lead">Use the email or phone number you registered with.</p>

        @if (session('status'))
            <div class="mf-alert mf-alert-ok" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mf-alert mf-alert-err" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" novalidate>
            @csrf

            <div class="mf-field">
                <label for="login">Email or phone number</label>
                <input class="mf-input" type="text" id="login" name="login"
                       value="{{ old('login') }}" placeholder="you@example.com or 01712345678"
                       autocomplete="username" maxlength="255" required autofocus>
            </div>

            <div class="mf-field">
                <label for="password">Password</label>
                <input class="mf-input" type="password" id="password" name="password"
                       placeholder="Your password" autocomplete="current-password" required>
            </div>

            <div class="mf-row-between">
                <label style="display:flex;align-items:center;gap:8px;font-weight:500;margin:0">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    Remember me
                </label>
                <a class="mf-link-text" href="{{ route('password.request') }}">Forgot password?</a>
            </div>

            <button type="submit" class="mf-button mf-block">Log in</button>
        </form>

        <div class="mf-alert mf-alert-info" style="margin:20px 0 0;font-size:13.5px">
            <b>MediFind staff:</b> log in with the account a MediFind admin created for you.
            You will be taken to the staff dashboard for your assigned pharmacies.
        </div>

        <p class="mf-muted" style="text-align:center;margin:16px 0 0">
            New to MediFind?
            <a class="mf-link-text" href="{{ route('customer.register') }}">Create a customer account</a>
            or <a class="mf-link-text" href="{{ route('register') }}">register your pharmacy</a>.
        </p>
    </div>
</div>
@endsection
