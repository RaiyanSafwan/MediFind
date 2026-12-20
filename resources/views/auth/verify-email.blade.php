@extends('layouts.site')

@section('title', 'Verify your email | MediFind')

@section('content')
<div class="mf-auth-single">
    <div class="mf-auth-card" style="text-align:center">
        <div class="mf-tile-icon" style="margin:0 auto 14px;width:56px;height:56px;font-size:28px">✉️</div>
        <h1 class="mf-h1">Check your email</h1>
        <p class="mf-lead">
            We sent a verification link to <b>{{ auth()->user()->email }}</b>.
            Click the link in that email to activate your account.
        </p>

        @if (session('status'))
            <div class="mf-alert mf-alert-ok" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mf-alert mf-alert-err" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" style="margin-bottom:12px">
            @csrf
            <button type="submit" class="mf-button mf-block">Resend verification email</button>
        </form>

        <p class="mf-muted" style="font-size:14px;margin:0">
            Did not get it? Check your spam folder, or
            <a class="mf-link-text" href="{{ route('home') }}">keep browsing</a> while you wait.
        </p>
    </div>
</div>
@endsection
