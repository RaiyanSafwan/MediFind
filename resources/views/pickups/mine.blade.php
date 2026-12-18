@extends('layouts.app')
@section('title', 'My pickup requests | MediFind')
@section('content')
    <h1 class="h2 mb-4">My pickup requests</h1>
    <form class="card p-3 mb-4" method="POST" action="{{ route('pickups.consent') }}">@csrf @method('PUT')
    <input type="hidden" name="consent" value="0"><label><input type="checkbox" name="consent" value="1" @checked(auth()->user()->pickup_email_consent)> Email my pickup updates to {{ auth()->user()->email }} through Resend.</label><div><button class="btn btn-outline-secondary btn-sm mt-2">Save preference</button></div></form>
    @forelse($pickups as $pickup)
        <article class="card p-4 mb-3" aria-labelledby="pickup-{{ $pickup->id }}">
            <div class="d-flex flex-wrap align-items-baseline justify-content-between gap-2">
                <h2 id="pickup-{{ $pickup->id }}" class="h5 mb-0">{{ $pickup->inventoryItem->medicine_name }}</h2>
                <span class="fw-semibold text-brand">{{ $pickup->statusLabel() }}</span>
            </div>
            <p class="text-muted mt-2 mb-1">Request #{{ $pickup->id }} · {{ $pickup->inventoryItem->pharmacy->name }}</p>
            <p class="mb-0">Requested quantity: {{ $pickup->requested_quantity }}</p>
            @include('pickups.delivery')
        </article>
    @empty
        <p class="card p-4">You have no pickup requests yet.</p>
    @endforelse

    {{ $pickups->links('pagination::simple-bootstrap-5') }}
@endsection
