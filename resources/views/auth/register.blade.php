@extends('layouts.site')

@section('title', 'Register your pharmacy | MediFind')

@section('content')
<div class="mf-auth">
    <div class="mf-auth-side">
        <span class="mf-kicker" style="color:#9fe6c4">Join MediFind</span>
        <h2>Register your pharmacy on MediFind.</h2>
        <p>List your pharmacy, reach more customers and manage stock and pickups online.</p>
        <ul>
            <li>Get discovered by nearby customers</li>
            <li>Keep your pharmacy details in one place</li>
            <li>Submit your shop for admin review</li>
        </ul>
        <p style="margin-top:18px">Step 1: create the owner account and verify your email. Step 2: add your shop details and license documents.</p>
    </div>

    <div class="mf-auth-card">
        <div class="mf-auth-tabs" role="tablist">
            <a href="{{ route('customer.register') }}">I am a customer</a>
            <a class="is-active" href="{{ route('register') }}">I am a pharmacist / pharmacy owner</a>
        </div>

        <h1 class="mf-h1">Create pharmacist account</h1>
        <p class="mf-lead">Step 1: your details as the pharmacist / pharmacy owner</p>

        <form method="POST" action="{{ route('register.store') }}">
            @include('auth.fields')
            <button type="submit" class="mf-button mf-block">Register as pharmacy owner</button>
        </form>

        <p class="mf-muted" style="text-align:center;margin:20px 0 0">
            Already have an account? <a class="mf-link-text" href="{{ route('login') }}">Log in</a>
        </p>
    </div>
</div>
@endsection
