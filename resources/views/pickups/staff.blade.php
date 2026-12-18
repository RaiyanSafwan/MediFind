@extends('layouts.app')
@section('title', 'Review pickup requests | MediFind')
@section('content')
    <h1 class="h2 mb-2">Review pickup requests</h1>
    <p class="text-muted mb-4">Compare the requested quantity with current stock. Stock is committed at final confirmation.</p>

    @forelse($pickups as $pickup)
        <article class="card p-4 mb-3" aria-labelledby="pickup-{{ $pickup->id }}">
            <div class="d-flex flex-wrap align-items-baseline justify-content-between gap-2">
                <h2 id="pickup-{{ $pickup->id }}" class="h5 mb-0">{{ $pickup->inventoryItem->medicine_name }}</h2>
                <span class="fw-semibold text-brand">{{ $pickup->statusLabel() }}</span>
            </div>
            <p class="text-muted mt-2 mb-3">Request #{{ $pickup->id }} · {{ $pickup->inventoryItem->pharmacy->name }} · {{ $pickup->customer->name }}</p>
            <dl class="row mb-0">
                <dt class="col-sm-4">Requested quantity</dt>
                <dd class="col-sm-8">{{ $pickup->requested_quantity }}</dd>
                <dt class="col-sm-4">Current stock</dt>
                <dd class="col-sm-8">{{ $pickup->inventoryItem->available_quantity }}</dd>
            </dl>
            @if($pickup->status === \App\Models\PickupRequest::PENDING)
                @if($pickup->requested_quantity > $pickup->inventoryItem->available_quantity)
                    <p class="text-danger mb-0">Short by {{ $pickup->requested_quantity - $pickup->inventoryItem->available_quantity }} units at the current stock level.</p>
                @endif
                <form method="POST" action="{{ route('pickups.review', $pickup->id) }}" class="d-flex flex-wrap gap-2 mt-3">
                    @csrf
                    <button class="btn btn-primary" name="decision" value="{{ \App\Models\PickupRequest::READY }}">Mark ready for final stock confirmation</button>
                    <button class="btn btn-outline-danger" name="decision" value="{{ \App\Models\PickupRequest::DECLINED }}">Decline</button>
                </form>
            @elseif($pickup->status === 'ready_for_confirmation')
                <form method="POST" action="{{ route('pickups.confirm',$pickup->id) }}">@csrf <button class="btn btn-primary">Confirm pickup and commit stock</button></form>
            @endif
            @include('pickups.delivery')
        </article>
    @empty
        <p class="card p-4">Your pharmacy has no pickup requests yet.</p>
    @endforelse

    {{ $pickups->links('pagination::simple-bootstrap-5') }}
@endsection
