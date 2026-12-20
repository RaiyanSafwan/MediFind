@extends('layouts.site')

@section('title', 'Forgot password | MediFind')

@section('content')
<div class="mf-auth-single">
    <div class="mf-auth-card">
        <h1 class="mf-h1">Forgot your password?</h1>
        <p class="mf-lead">Enter your email or phone number. We will email you a link to choose a new password.</p>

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

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mf-field">
                <label for="login">Email or phone number</label>
                <input class="mf-input" type="text" id="login" name="login" value="{{ old('login') }}"
                       placeholder="you@example.com or 01712345678" autocomplete="username" maxlength="255" required autofocus>
            </div>
            <button type="submit" class="mf-button mf-block">Email me a reset link</button>
        </form>

        <p class="mf-muted" style="text-align:center;margin:20px 0 0">
            Remembered it? <a class="mf-link-text" href="{{ route('login') }}">Back to log in</a>
        </p>
    </div>
</div>
@endsection
