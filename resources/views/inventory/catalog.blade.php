@extends('layouts.app')
@section('content')
<h1>Find medicine</h1>
@forelse($items as $item)
<article class="card p-3 my-3"><h2 class="h5">{{ $item->medicine_name }}</h2>
<p>{{ $item->pharmacy->name }} · {{ $item->pack_unit }} · {{ is_null($item->displayed_price)?'Unpriced':'BDT '.number_format($item->displayed_price,2) }} · {{ $item->available_quantity }} packs available</p>
<form method="POST" action="{{ route('catalog.submit',$item->id) }}">@csrf <label>Packs requested <input type="number" min="1" name="quantity" value="1" required></label> <button class="btn btn-primary">Request pickup</button></form></article>
@empty<p>No active listings.</p>@endforelse
{{ $items->links('pagination::bootstrap-5') }}
@endsection
