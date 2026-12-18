@extends('layouts.app')

@section('content')
<h1>Medicine inventory</h1>

<form class="card p-4 my-3" method="POST"
      action="{{ route('inventory.store') }}">
    @csrf

    <label for="branch">Pharmacy branch</label>

    <select class="form-select mb-3"
            id="branch" name="branch_id" required>

        @foreach($branches as $branch)
            <option value="{{ $branch->id }}"
                @selected(old('branch_id') == $branch->id)>
                {{ $branch->pharmacy->name }} -
                {{ $branch->name }}
            </option>
        @endforeach

    </select>

    @include('inventory.fields')

    <div>
        <button class="btn btn-primary mt-3">
            Add listing
        </button>
    </div>
</form>

@forelse($items as $listing)

    <article class="card p-3 mb-2">

        <h2 class="h5">{{ $listing->medicine_name }}</h2>

        <p>
            {{ $listing->pharmacy->name }} ·
            {{ $listing->branch->name }} ·
            {{ $listing->pack_unit }} ·

            {{ is_null($listing->displayed_price)
                ? 'Unpriced'
                : 'BDT '.number_format($listing->displayed_price, 2) }}

            · {{ $listing->available_quantity }} packs available
        </p>

        <form method="POST"
              action="{{ route('inventory.change', $listing->id) }}"
              onsubmit="return confirm('Remove this listing?')">

            @csrf
            @method('DELETE')

            <input type="hidden" name="revision"
                   value="{{ $listing->revision }}">

            <a class="btn btn-outline-secondary"
               href="{{ route('inventory.edit', $listing->id) }}">
                Edit
            </a>

            <button class="btn btn-outline-danger">
                Remove
            </button>

        </form>

    </article>

@empty

    <p>No active listings.</p>

@endforelse

{{ $items->links('pagination::bootstrap-5') }}

@endsection
