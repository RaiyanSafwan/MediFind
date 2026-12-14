@extends('directory.layout', ['active' => 'directory'])

@section('title', 'Pharmacy Directory')

@section('styles')
    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 16px;
    }

    .branch-card {
        background: white;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 2px 10px #0000000d;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .branch-card h3 { margin: 0; font-size: 18px; }

    .branch-card .branch { color: #4b5668; margin-top: -4px; }

    .branch-card .row { font-size: 14px; }

    .branch-card .row b { color: #4b5668; font-weight: normal; }

    .branch-card .actions {
        margin-top: auto;
        padding-top: 10px;
        border-top: 1px solid #eef1f5;
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        font-size: 14px;
    }
@endsection

@section('content')

<div class="panel">
    <h2>Pharmacy Directory</h2>
    <p class="muted" style="margin-top:0">
        Participating pharmacy branches with their published address,
        opening hours and contact details.
    </p>

    <form class="filters" method="GET" action="{{ route('directory.index') }}" role="search">
        <label>
            Search
            <input type="search" name="q" class="wide" value="{{ $search }}"
                placeholder="Pharmacy name, branch or area" maxlength="100">
        </label>

        <label class="check">
            <input type="checkbox" name="open" value="now" @checked($openNow)>
            &nbsp;Open now
        </label>

        <button type="submit" class="button">Search</button>

        @if ($search !== '' || $openNow)
            <a href="{{ route('directory.index') }}" class="button light">Clear</a>
        @endif
    </form>

    <p class="notice">
        Showing <b>{{ $branches->count() }}</b> of {{ $totalPublished }} published
        {{ $totalPublished === 1 ? 'branch' : 'branches' }}.
        Opening status is for {{ $now->format('l, j M, g:i A') }} (Bangladesh time).
    </p>
</div>

@if ($branches->isEmpty())
    <div class="panel empty">
        @if ($totalPublished === 0)
            No pharmacy branches are published yet.
        @else
            No branches match your search.
            <a href="{{ route('directory.index') }}">Show all branches</a>
        @endif
    </div>
@else
    <div class="grid">
        @foreach ($branches as $branch)
            <article class="branch-card" data-branch-id="{{ $branch['id'] }}">
                <h3>{{ $branch['pharmacy_name'] }}</h3>
                <div class="branch">{{ $branch['branch_name'] }}</div>

                <div>
                    <span class="badge {{ $branch['opening_status']['state'] }}">
                        {{ $branch['opening_status']['label'] }}
                    </span>
                    <span class="badge listed">Listing: {{ ucfirst($branch['listing_status']) }}</span>
                </div>

                <div class="row">{{ $branch['address'] }}</div>

                <div class="row"><b>Today:</b> {{ $branch['today_hours'] }}</div>

                @if ($branch['contact_phone'])
                    <div class="row">
                        <b>Phone:</b>
                        <a href="tel:{{ $branch['contact_phone'] }}">{{ $branch['contact_phone'] }}</a>
                    </div>
                @endif

                @if ($branch['contact_email'])
                    <div class="row">
                        <b>Email:</b>
                        <a href="mailto:{{ $branch['contact_email'] }}">{{ $branch['contact_email'] }}</a>
                    </div>
                @endif

                <div class="actions">
                    <a href="{{ route('directory.show', $branch['id']) }}">View details &amp; hours</a>

                    @if ($branch['has_location'])
                        <a href="{{ route('pharmacy-map') }}?branch={{ $branch['id'] }}">View on map</a>
                        <a href="{{ route('pharmacy-route') }}?branch={{ $branch['id'] }}">Get directions</a>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@endif

@endsection
