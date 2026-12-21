@extends('layouts.site')

@section('title', 'Create your account | MediFind')

@section('content')
<div class="mf-auth">
    <div class="mf-auth-side">
        <span class="mf-kicker" style="color:#9fe6c4">Free customer account</span>
        <h2>Reserve medicines and pick them up from a pharmacy near you.</h2>
        <p>Browsing is open to everyone. An account lets you order, see routes and track your requests.</p>
        <ul>
            <li>Sign up with your email and phone number</li>
            <li>Verify your email with one click</li>
            <li>Reserve medicines for pickup</li>
            <li>Get notified when a medicine is available</li>
        </ul>
    </div>

    <div class="mf-auth-card">
        <div class="mf-auth-tabs" role="tablist">
            <a class="is-active" href="{{ route('customer.register') }}">I am a customer</a>
            <a href="{{ route('register') }}">I am a pharmacist / pharmacy owner</a>
        </div>

        <h1 class="mf-h1">Create your account</h1>
        <p class="mf-lead">It takes less than a minute.</p>

        <form method="POST" action="{{ route('customer.store') }}">
            @include('auth.fields')
            <button type="submit" class="mf-button mf-block">Create account</button>
        </form>

        <p class="mf-muted" style="text-align:center;margin:20px 0 0">
            Already have an account? <a class="mf-link-text" href="{{ route('login') }}">Log in</a>
        </p>
    </div>
</div>
@endsection
