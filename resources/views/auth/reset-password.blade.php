@extends('layouts.site')

@section('title', 'Choose a new password | MediFind')

@section('content')
<div class="mf-auth-single">
    <div class="mf-auth-card">
        <h1 class="mf-h1">Choose a new password</h1>
        <p class="mf-lead">Your new password must be at least 8 characters.</p>

        @if ($errors->any())
            <div class="mf-alert mf-alert-err" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mf-field">
                <label for="email">Email address</label>
                <input class="mf-input" type="email" id="email" name="email" value="{{ old('email', $email) }}"
                       autocomplete="email" maxlength="255" required>
            </div>

            <div class="mf-field">
                <label for="password">New password</label>
                <input class="mf-input" type="password" id="password" name="password"
                       autocomplete="new-password" minlength="8" maxlength="72" required autofocus>
            </div>

            <div class="mf-field">
                <label for="password_confirmation">Confirm new password</label>
                <input class="mf-input" type="password" id="password_confirmation" name="password_confirmation"
                       autocomplete="new-password" minlength="8" maxlength="72" required>
            </div>

            <button type="submit" class="mf-button mf-block">Save new password</button>
        </form>
    </div>
</div>
@endsection
