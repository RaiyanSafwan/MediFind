<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - MediFind</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            color: #172033;
        }

        header {
            background: #126b54;
            color: white;
            padding: 22px 30px;
        }

        header h1 { margin: 0 0 8px; }

        header h1 a { color: white; text-decoration: none; }

        nav a {
            color: #d7f3e8;
            margin-right: 16px;
            white-space: nowrap;
        }

        nav { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 0; }

        nav .account { margin-left: auto; }

        nav button.link {
            background: none;
            border: none;
            padding: 0;
            color: #d7f3e8;
            text-decoration: underline;
            font: inherit;
            cursor: pointer;
        }

        nav a.active {
            color: white;
            font-weight: bold;
            text-decoration: none;
        }

        .container {
            max-width: 1200px;
            margin: 25px auto;
            padding: 0 18px;
        }

        .panel {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 18px;
            box-shadow: 0 2px 10px #0000000d;
        }

        .panel h2 { margin-top: 0; }

        .muted { color: #4b5668; }
        .small { font-size: 13px; }

        a { color: #126b54; }

        form.filters {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: flex-end;
        }

        form.filters label {
            display: flex;
            flex-direction: column;
            gap: 5px;
            font-size: 13px;
            font-weight: bold;
            color: #4b5668;
        }

        form.filters label.check {
            flex-direction: row;
            align-items: center;
            padding-bottom: 12px;
        }

        input[type=text], input[type=search], input[type=number], select {
            padding: 11px;
            border-radius: 7px;
            border: 1px solid #ccd5df;
            font-size: 14px;
            min-width: 180px;
        }

        input.wide { min-width: 300px; }

        .button {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 7px;
            border: none;
            background: #126b54;
            color: white;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }

        .button:hover { background: #0d503f; }

        .button.light {
            background: #eef3f7;
            color: #172033;
        }

        .badge {
            display: inline-block;
            font-size: 12px;
            font-weight: bold;
            padding: 3px 9px;
            border-radius: 20px;
            margin: 2px 4px 2px 0;
            white-space: nowrap;
        }

        .badge.open, .badge.confirmed, .badge.verified { background: #dcf3e5; color: #1f6b3d; }
        .badge.closed { background: #eceff3; color: #4b5668; }
        .badge.unknown, .badge.unconfirmed, .badge.unverified { background: #fdecd3; color: #8a4b00; }
        .badge.listed { background: #e3eefc; color: #1d4f91; }

        .notice {
            padding: 12px 14px;
            border-radius: 8px;
            background: #f0f4f8;
            margin: 14px 0 0;
            font-size: 14px;
        }

        .notice.success { background: #dcf3e5; color: #1f6b3d; }
        .notice.error { background: #fde3e1; color: #8a1c12; }

        .empty {
            text-align: center;
            padding: 40px 20px;
            color: #4b5668;
        }

        @media (max-width: 700px) {
            input.wide { min-width: 0; width: 100%; }
            form.filters label { width: 100%; }
            select, input[type=text], input[type=search] { width: 100%; box-sizing: border-box; }
        }

        @yield('styles')
    </style>
</head>

<body>

<header>
    <h1><a href="{{ route('directory.index') }}">MediFind</a></h1>
    <nav>
        <a href="{{ route('directory.index') }}" class="{{ ($active ?? '') === 'directory' ? 'active' : '' }}">Pharmacy Directory</a>
        <a href="{{ route('availability.index') }}" class="{{ ($active ?? '') === 'availability' ? 'active' : '' }}">Medicine Availability</a>
        <a href="{{ route('pharmacy-map') }}">Pharmacy Map</a>
        <a href="{{ route('pharmacy-route') }}">Route Finder</a>

        <span class="account">
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.stock-freshness.edit') }}" class="{{ ($active ?? '') === 'settings' ? 'active' : '' }}">Stock Freshness Settings</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="link">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}">Log in</a>
            @endauth
        </span>
    </nav>
</header>

<div class="container">
    @yield('content')
</div>

</body>
</html>
