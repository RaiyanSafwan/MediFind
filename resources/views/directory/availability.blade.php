@extends('directory.layout', ['active' => 'availability'])

@section('title', 'Medicine Availability')

@section('styles')
    .medicine-group { padding: 0; overflow: hidden; }

    .medicine-head {
        padding: 16px 20px;
        background: #f6f9fc;
        border-bottom: 1px solid #e1e7ee;
    }

    .medicine-head h3 { margin: 0 0 4px; font-size: 18px; }

    table.results {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    table.results th {
        text-align: left;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .03em;
        color: #4b5668;
        padding: 10px 20px;
        border-bottom: 1px solid #e1e7ee;
    }

    table.results td {
        padding: 14px 20px;
        border-bottom: 1px solid #eef1f5;
        vertical-align: top;
    }

    table.results tr.stale td { background: #fffaf2; }

    .price { font-weight: bold; white-space: nowrap; }

    .chips { display: flex; flex-wrap: wrap; gap: 8px; }

    .chip {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        border: 1px solid #cfe3da;
        background: #f2f9f6;
        color: #126b54;
        text-decoration: none;
        font-size: 14px;
    }

    .chip:hover { background: #dcf3e5; }

    .chip.generic {
        border-color: #e1e7ee;
        background: #f6f9fc;
        color: #172033;
    }

    @media (max-width: 800px) {
        table.results thead { display: none; }
        table.results tr { display: block; border-bottom: 1px solid #e1e7ee; padding: 8px 0; }
        table.results td { display: block; border: none; padding: 4px 20px; }
    }
@endsection

@section('content')

<div class="panel">
    <h2>Medicine Availability</h2>
    <p class="muted" style="margin-top:0">
        Search a medicine and filter pharmacies by how recently they updated their stock,
        whether they are open now, and whether the stock is confirmed.
    </p>

    <form class="filters" method="GET" action="{{ route('availability.index') }}" role="search">
        <label>
            Medicine
            <input type="search" name="q" class="wide" value="{{ $filters['q'] }}" list="medicineNames"
                placeholder="Brand or generic name, e.g. Napa or Paracetamol" maxlength="100" required>
            <datalist id="medicineNames">
                @foreach (array_unique(array_merge($suggestions['brands'], $suggestions['generics'])) as $name)
                    <option value="{{ $name }}"></option>
                @endforeach
            </datalist>
        </label>

        <label>
            Stock updated
            <select name="updated_within">
                <option value="any" @selected($filters['updated_within'] === 'any')>Any time</option>
                @foreach ($freshnessOptions as $hours => $label)
                    <option value="{{ $hours }}" @selected($filters['updated_within'] === $hours)>{{ $label }}</option>
                @endforeach
            </select>
        </label>

        <label>
            Confirmation
            <select name="confirmation">
                <option value="all" @selected($filters['confirmation'] === 'all')>Confirmed and unconfirmed</option>
                <option value="confirmed" @selected($filters['confirmation'] === 'confirmed')>Confirmed stock only</option>
                <option value="unconfirmed" @selected($filters['confirmation'] === 'unconfirmed')>Unconfirmed stock only</option>
            </select>
        </label>

        <label>
            Opening hours
            <select name="open">
                <option value="any" @selected($filters['open'] === 'any')>Any time</option>
                <option value="open_now" @selected($filters['open'] === 'open_now')>Open now</option>
            </select>
        </label>

        <label>
            Sort by
            <select name="sort">
                <option value="freshest" @selected($filters['sort'] === 'freshest')>Most recently updated</option>
                <option value="price" @selected($filters['sort'] === 'price')>Lowest price</option>
                <option value="name" @selected($filters['sort'] === 'name')>Medicine name</option>
            </select>
        </label>

        <button type="submit" class="button">Search</button>

        @if ($filters['q'] !== '')
            <a class="button light" href="{{ route('availability.index', ['q' => $filters['q']]) }}">Reset filters</a>
        @endif
    </form>

    <p class="notice">
        <span class="badge confirmed">Confirmed</span> stock was updated by the pharmacy within the last
        {{ $confirmedHoursLabel }}.
        <span class="badge unconfirmed">Unconfirmed</span> stock is older than that, so please call the
        pharmacy before visiting. Stock is not reserved until a pickup request is accepted.
    </p>
</div>

@if ($filters['q'] === '')
    <div class="panel">
        <h2>Medicines in stock now</h2>

        @if (empty($suggestions['brands']))
            <p class="muted">No participating pharmacy has reported stock yet.</p>
        @else
            <p class="muted" style="margin-top:0">
                Choose a medicine, or type a brand or generic name above.
            </p>

            <div class="chips">
                @foreach ($suggestions['brands'] as $name)
                    <a class="chip" href="{{ route('availability.index', ['q' => $name]) }}">{{ $name }}</a>
                @endforeach
            </div>

            <h3 class="small muted" style="margin:18px 0 8px">Search by generic name</h3>

            <div class="chips">
                @foreach ($suggestions['generics'] as $name)
                    <a class="chip generic" href="{{ route('availability.index', ['q' => $name]) }}">{{ $name }}</a>
                @endforeach
            </div>
        @endif
    </div>
@elseif ($results->isEmpty())
    <div class="panel empty">
        No in-stock listings match <b>{{ $filters['q'] }}</b> with these filters.
        @if ($filters['updated_within'] !== 'any' || $filters['confirmation'] !== 'all' || $filters['open'] !== 'any')
            <br><br>
            <a href="{{ route('availability.index', ['q' => $filters['q']]) }}">Search again without filters</a>
        @endif
    </div>
@else
    <p class="muted">
        {{ $results->count() }} in-stock {{ $results->count() === 1 ? 'listing' : 'listings' }}
        at {{ $results->pluck('branch_id')->unique()->count() }}
        {{ $results->pluck('branch_id')->unique()->count() === 1 ? 'branch' : 'branches' }}.
        Opening status is for {{ $now->format('l, j M, g:i A') }} (Bangladesh time).
    </p>

    @foreach ($results->groupBy('pack_id') as $listings)
        @php($medicine = $listings->first())

        <div class="panel medicine-group">
            <div class="medicine-head">
                <h3>{{ $medicine['brand_name'] }} {{ $medicine['strength'] }}</h3>
                <div class="small muted">
                    {{ $medicine['dosage_form'] }} &middot; {{ $medicine['pack_label'] }}
                    &middot; Generic: {{ $medicine['generic_name'] }}
                    @if ($medicine['manufacturer_name'])
                        &middot; {{ $medicine['manufacturer_name'] }}
                    @endif
                </div>
            </div>

            <table class="results">
                <thead>
                    <tr>
                        <th>Pharmacy</th>
                        <th>Price</th>
                        <th>Available</th>
                        <th>Stock status</th>
                        <th>Opening hours</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($listings as $row)
                        <tr class="{{ $row['freshness']['confirmed'] ? '' : 'stale' }}" data-inventory-id="{{ $row['inventory_id'] }}">
                            <td>
                                <a href="{{ route('directory.show', $row['branch_id']) }}"><b>{{ $row['pharmacy_name'] }}</b></a><br>
                                {{ $row['branch_name'] }}<br>
                                <span class="small muted">{{ $row['address'] }}</span>
                                @if ($row['contact_phone'])
                                    <br><a class="small" href="tel:{{ $row['contact_phone'] }}">{{ $row['contact_phone'] }}</a>
                                @endif
                            </td>
                            <td class="price">
                                {{ $row['price'] !== null ? '৳ ' . number_format($row['price'], 2) : 'Ask pharmacy' }}
                            </td>
                            <td>{{ $row['available_quantity'] }} {{ $row['available_quantity'] === 1 ? 'pack' : 'packs' }}</td>
                            <td>
                                <span class="badge {{ $row['freshness']['confirmed'] ? 'confirmed' : 'unconfirmed' }}">
                                    {{ $row['freshness']['label'] }}
                                </span><br>
                                <span class="small muted">{{ $row['freshness']['updated_label'] }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $row['opening_status']['state'] }}">{{ $row['opening_status']['label'] }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
@endif

@endsection
