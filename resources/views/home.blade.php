@extends('layouts.site')

@section('title', 'MediFind | Find medicines at pharmacies near you')

@section('content')
<section class="mf-hero">
    <div class="mf-hero-inner">
        <div>
            <span class="mf-kicker">Your neighbourhood pharmacy, online</span>
            <h1>Find the medicine you need, at a pharmacy near you.</h1>
            <p class="mf-hero-lead">
                Search live stock across participating pharmacies, compare prices,
                check opening hours and get directions, before you leave home.
            </p>

            <form class="mf-search" method="GET" action="{{ route('availability.index') }}" role="search">
                <input type="text" name="q" placeholder="Search a brand or generic name, e.g. Napa or Paracetamol"
                       aria-label="Medicine name" maxlength="100" required>
                <button type="submit" class="mf-button">Search</button>
            </form>

            @if (count($popular))
                <div class="mf-chips" aria-label="Medicines in stock now">
                    @foreach ($popular as $name)
                        <a href="{{ route('availability.index', ['q' => $name]) }}">{{ $name }}</a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mf-hero-card">
            <div class="mf-stat-grid">
                <div class="mf-stat"><b>{{ $stats['pharmacies'] }}</b><span>Participating pharmacies</span></div>
                <div class="mf-stat"><b>{{ $stats['branches'] }}</b><span>Branches listed</span></div>
                <div class="mf-stat"><b>{{ $stats['medicines'] }}</b><span>Medicines in the catalog</span></div>
                <div class="mf-stat"><b>{{ $stats['open_now'] }}</b><span>Branches open right now</span></div>
            </div>
            <p style="margin:16px 0 0;color:#cfe9de;font-size:14px;">
                Stock is updated by the pharmacies themselves. Fresh stock is marked
                <b style="color:#fff">Confirmed</b>; older stock is marked Unconfirmed.
            </p>
        </div>
    </div>
</section>

<section class="mf-section">
    <div class="mf-section-head">
        <div>
            <span class="mf-kicker">Everything in one place</span>
            <h2 class="mf-h2">What you can do on MediFind</h2>
        </div>
    </div>

    <div class="mf-grid mf-grid-3">
        <a class="mf-tile" href="{{ route('availability.index') }}">
            <span class="mf-tile-icon">💊</span>
            <span class="mf-tile-title">Find medicine in stock</span>
            <span class="mf-tile-text">See which pharmacies have it now, how fresh the stock is and who is open.</span>
        </a>
        <a class="mf-tile" href="{{ route('module1.finder') }}">
            <span class="mf-tile-icon">🧾</span>
            <span class="mf-tile-title">Find a full prescription</span>
            <span class="mf-tile-text">Search several medicines at once and find the pharmacy that has them all.</span>
        </a>
        <a class="mf-tile" href="{{ route('module2.price-comparison') }}">
            <span class="mf-tile-icon">৳</span>
            <span class="mf-tile-title">Compare prices</span>
            <span class="mf-tile-text">Compare the price and availability of a medicine across pharmacies.</span>
        </a>
        <a class="mf-tile" href="{{ route('directory.index') }}">
            <span class="mf-tile-icon">🏥</span>
            <span class="mf-tile-title">Pharmacy directory</span>
            <span class="mf-tile-text">Addresses, opening hours and contact details of every listed branch.</span>
        </a>
        <a class="mf-tile" href="{{ route('pharmacy-map') }}">
            <span class="mf-tile-icon">📍</span>
            <span class="mf-tile-title">Map & directions</span>
            <span class="mf-tile-text">See branches on a map with car, bike and walking time. Log in required.</span>
        </a>
        <a class="mf-tile" href="{{ \Illuminate\Support\Facades\Route::has('catalog') ? route('catalog') : route('module3.catalog') }}">
            <span class="mf-tile-icon">🛍️</span>
            <span class="mf-tile-title">Order & pick up</span>
            <span class="mf-tile-text">Reserve medicines online and collect them from the pharmacy. Log in required.</span>
        </a>
    </div>
</section>

<section class="mf-section">
    <div class="mf-section-head">
        <div>
            <span class="mf-kicker">Simple and quick</span>
            <h2 class="mf-h2">How it works</h2>
        </div>
    </div>
    <div class="mf-grid mf-grid-3">
        <div class="mf-step">
            <span class="mf-step-num">1</span>
            <h3 style="margin:0 0 6px">Search your medicine</h3>
            <p class="mf-muted" style="margin:0">Type a brand or generic name. Anyone can browse, no account needed.</p>
        </div>
        <div class="mf-step">
            <span class="mf-step-num">2</span>
            <h3 style="margin:0 0 6px">Pick a pharmacy</h3>
            <p class="mf-muted" style="margin:0">Compare price, stock freshness and opening hours, then check the route.</p>
        </div>
        <div class="mf-step">
            <span class="mf-step-num">3</span>
            <h3 style="margin:0 0 6px">Reserve and collect</h3>
            <p class="mf-muted" style="margin:0">Sign in with your email or phone, reserve it, and pick it up from the shop.</p>
        </div>
    </div>
</section>

@if ($branches->count())
    <section class="mf-section">
        <div class="mf-section-head">
            <div>
                <span class="mf-kicker">Near you</span>
                <h2 class="mf-h2">Participating pharmacies</h2>
            </div>
            <a class="mf-button mf-outline" href="{{ route('directory.index') }}">View all pharmacies</a>
        </div>
        <div class="mf-grid mf-grid-3">
            @foreach ($branches as $branch)
                <div class="mf-pharm">
                    <h3>{{ $branch['pharmacy_name'] }}</h3>
                    <div class="mf-muted" style="font-size:14px;margin-bottom:10px">{{ $branch['branch_name'] }} · {{ $branch['address'] }}</div>
                    <span class="mf-pill {{ ($branch['opening_status']['state'] ?? '') === 'open' ? '' : 'mf-pill-amber' }}">
                        {{ $branch['opening_status']['label'] ?? '' }}
                    </span>
                    <div style="margin-top:12px">
                        <a class="mf-link-text" href="{{ route('directory.show', $branch['id']) }}">Details & hours →</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif

<section class="mf-section">
    <div class="mf-cta">
        @guest
            <div>
                <h2>Create your free MediFind account</h2>
                <p>Sign up with your email and phone to reserve medicines, track pickups and get notified.</p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <a class="mf-button" href="{{ route('customer.register') }}">Sign up as customer</a>
                <a class="mf-button" href="{{ route('register') }}">Register a pharmacy</a>
            </div>
        @else
            <div>
                <h2>Welcome back, {{ auth()->user()->name }}</h2>
                <p>Go to your dashboard to continue where you left off.</p>
            </div>
            @php
                $mfHomeDash = match (auth()->user()->role) {
                    'admin' => 'admin.dashboard',
                    'pharmacy_owner' => 'owner.dashboard',
                    'pharmacy_staff' => 'staff.dashboard',
                    default => 'customer.dashboard',
                };
            @endphp
            <a class="mf-button" href="{{ route($mfHomeDash) }}">Open my dashboard</a>
        @endguest
    </div>
</section>
@endsection
