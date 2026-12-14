@extends('directory.layout', ['active' => 'directory'])

@section('title', $branch['pharmacy_name'] . ' - ' . $branch['branch_name'])

@section('styles')
    .details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    dl { margin: 0; }

    dt {
        font-size: 13px;
        font-weight: bold;
        color: #4b5668;
        margin-top: 14px;
    }

    dd { margin: 4px 0 0; }

    table.hours {
        width: 100%;
        border-collapse: collapse;
    }

    table.hours td {
        padding: 10px 8px;
        border-bottom: 1px solid #eef1f5;
    }

    table.hours tr.today td {
        background: #edf7f3;
        font-weight: bold;
    }

    .actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
    }

    @media (max-width: 800px) {
        .details { grid-template-columns: 1fr; }
    }
@endsection

@section('content')

<p><a href="{{ route('directory.index') }}">&larr; Back to directory</a></p>

<div class="panel">
    <h2 style="margin-bottom:4px">{{ $branch['pharmacy_name'] }}</h2>
    <div class="muted">{{ $branch['branch_name'] }}</div>

    <p>
        <span class="badge {{ $branch['opening_status']['state'] }}">{{ $branch['opening_status']['label'] }}</span>
        <span class="badge listed">Listing: {{ ucfirst($branch['listing_status']) }}</span>
        @if ($branch['has_location'])
            @if ($branch['location_verified'])
                <span class="badge verified">&#10003; Location verified</span>
            @else
                <span class="badge unverified">&#9888; Location not yet verified</span>
            @endif
        @endif
    </p>
</div>

<div class="details">
    <div class="panel">
        <h2>Address &amp; Contact</h2>

        <dl>
            <dt>Published address</dt>
            <dd>{{ $branch['address'] }}</dd>

            <dt>Phone</dt>
            <dd>
                @if ($branch['contact_phone'])
                    <a href="tel:{{ $branch['contact_phone'] }}">{{ $branch['contact_phone'] }}</a>
                @else
                    Not provided
                @endif
            </dd>

            <dt>Email</dt>
            <dd>
                @if ($branch['contact_email'])
                    <a href="mailto:{{ $branch['contact_email'] }}">{{ $branch['contact_email'] }}</a>
                @else
                    Not provided
                @endif
            </dd>
        </dl>

        @if ($branch['has_location'])
            <div class="actions">
                <a class="button" href="{{ route('pharmacy-route') }}?branch={{ $branch['id'] }}">Get directions</a>
                <a class="button light" href="{{ route('pharmacy-map') }}?branch={{ $branch['id'] }}">View on map</a>
            </div>
        @else
            <p class="notice">This branch has not published its map location yet.</p>
        @endif
    </div>

    <div class="panel">
        <h2>Opening Hours</h2>

        <table class="hours">
            @foreach ($branch['weekly_hours'] as $day)
                <tr class="{{ $day['is_today'] ? 'today' : '' }}">
                    <td>{{ $day['day'] }}{{ $day['is_today'] ? ' (today)' : '' }}</td>
                    <td style="text-align:right">{{ $day['hours'] }}</td>
                </tr>
            @endforeach
        </table>

        <p class="small muted">
            Times are in Bangladesh time, as published by the pharmacy.
            Please call ahead on public holidays.
        </p>
    </div>
</div>

@endsection
