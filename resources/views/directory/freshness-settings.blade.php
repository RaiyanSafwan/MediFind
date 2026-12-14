@extends('directory.layout', ['active' => 'settings'])

@section('title', 'Stock Freshness Settings')

@section('content')

<div class="panel" style="max-width:720px">
    <h2>Stock Freshness Settings</h2>
    <p class="muted" style="margin-top:0">
        Choose when reported stock counts as confirmed, and which
        "stock updated" choices customers see when filtering search results.
        Changing these settings does not change any medicine or stock record.
    </p>

    @if (session('status'))
        <p class="notice success" role="status">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div class="notice error" role="alert">
            @foreach ($errors->all() as $message)
                <div>{{ $message }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.stock-freshness.update') }}" style="margin-top:18px">
        @csrf
        @method('PUT')

        <p>
            <label for="confirmed_within_hours"><b>Confirmed if updated within (hours)</b></label><br>
            <input type="number" id="confirmed_within_hours" name="confirmed_within_hours"
                min="{{ $minHours }}" max="{{ $maxHours }}" step="1" required
                value="{{ old('confirmed_within_hours', $confirmedHours) }}">
            <br><span class="small muted">Older stock is labelled "Unconfirmed". Allowed: {{ $minHours }} to {{ $maxHours }} hours.</span>
        </p>

        <p>
            <label for="filter_options"><b>"Stock updated within" choices (hours, comma separated)</b></label><br>
            <input type="text" id="filter_options" name="filter_options" class="wide" required maxlength="100"
                value="{{ old('filter_options', $filterOptions) }}">
            <br><span class="small muted">For example 24, 72, 168 shows "24 hours", "3 days" and "1 week". Up to 6 choices.</span>
        </p>

        <button type="submit" class="button">Save settings</button>
        <a class="button light" href="{{ route('availability.index') }}">View medicine availability</a>
    </form>
</div>

@endsection
