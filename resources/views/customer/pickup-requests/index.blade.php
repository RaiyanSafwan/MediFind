<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Pickup Requests | MediFind</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap">

    <style>
        :root {
            --ink: #10312c;
            --muted: #55706a;
            --line: #d9e5e2;
            --bg: #f3f7f6;
            --pri: #0f8a74;
            --pri-dark: #0b5e4f;
            --soft: #e8f6f2;
            --warn-bg: #fff5e0;
            --warn-line: #e8c377;
            --warn-ink: #5a3f00;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Figtree, "Segoe UI", system-ui, sans-serif;
            background: var(--bg);
            color: var(--ink);
        }

        a { text-decoration: none; }

        /* ---------- Navbar ---------- */
        .navbar {
            height: 68px;
            background: #fff;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 0 48px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 21px;
            font-weight: 800;
            color: var(--pri-dark);
        }

        .brand-mark {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: var(--pri);
            display: grid;
            place-items: center;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a { color: var(--muted); white-space: nowrap; }
        .nav-links a:hover { color: var(--pri-dark); }
        .nav-links a.active {
            color: var(--pri-dark);
            border-bottom: 2px solid var(--pri);
            padding-bottom: 4px;
        }

        .nav-user {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            background: var(--bg);
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 6px 14px;
        }

        /* ---------- Layout ---------- */
        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 36px 32px 56px;
        }

        .crumb { font-size: 13px; color: var(--muted); margin: 0 0 10px; }
        .crumb a { color: var(--muted); }

        h1 {
            margin: 0 0 6px;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        h2 { margin: 0 0 4px; font-size: 21px; font-weight: 800; }

        .muted { color: var(--muted); line-height: 1.55; }

        .lead { margin: 0; font-size: 16px; }

        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 26px;
            margin: 18px 0;
        }

        .top {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: flex-start;
        }

        .top strong { font-size: 16px; font-weight: 700; }
        .top p { margin: 4px 0 0; font-size: 14px; }

        /* ---------- Status ---------- */
        .status {
            flex: none;
            display: inline-block;
            padding: 5px 14px;
            border-radius: 20px;
            background: #fff3d6;
            color: #7a4e00;
            font-size: 13px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status.confirmed, .status.ready { background: #d9f2ec; color: var(--pri-dark); }
        .status.declined, .status.cancelled, .status.expired { background: #fbe3e0; color: #9c1f17; }

        /* ---------- Items ---------- */
        .items {
            border-top: 1px solid var(--line);
            margin-top: 18px;
            padding-top: 16px;
        }

        .items > strong { font-size: 13px; font-weight: 700; color: var(--muted); }

        .item {
            padding: 12px 14px;
            margin-top: 10px;
            background: #f0f7f5;
            border-radius: 12px;
        }

        .item strong { font-size: 16px; font-weight: 800; }
        .item .muted { font-size: 14px; margin-top: 2px; }

        .response {
            margin: 16px 0 0;
            font-size: 14px;
            line-height: 1.55;
        }

        .meta { margin: 16px 0 0; font-size: 14px; }

        /* ---------- Notices ---------- */
        .notice {
            background: var(--warn-bg);
            border: 1px solid var(--warn-line);
            color: var(--warn-ink);
            border-radius: 12px;
            padding: 13px 16px;
            margin-top: 16px;
            font-size: 14px;
            line-height: 1.5;
        }

        .success {
            background: #e3f4ea;
            border: 1px solid #b9dfc8;
            color: #17613a;
            padding: 13px 16px;
            border-radius: 12px;
            margin: 22px 0 0;
            font-size: 14px;
            font-weight: 600;
        }

        /* ---------- Empty ---------- */
        .empty { text-align: center; padding: 52px 24px; border-style: dashed; border-width: 1.5px; border-color: #bcd6d0; }
        .empty p { margin: 0 auto 20px; max-width: 420px; }

        .button {
            display: inline-flex;
            align-items: center;
            min-height: 46px;
            padding: 0 22px;
            border-radius: 12px;
            background: var(--pri);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
        }

        .button:hover { background: var(--pri-dark); }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--pri-dark);
            font-weight: 700;
            font-size: 14px;
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 900px) {
            .nav-links { display: none; }
        }

        @media (max-width: 600px) {
            .navbar { padding: 0 18px; }
            .nav-user { display: none; }
            .container { padding: 20px 16px 40px; }
            h1 { font-size: 26px; }
            .card { padding: 20px 18px; }
            .top { flex-direction: column; }
        }
    </style>
</head>
<body>

<header class="navbar">
    <a class="brand" href="{{ route('module1.finder') }}">
        <span class="brand-mark">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
        </span>
        MediFind
    </a>

    <nav class="nav-links" aria-label="Main">
        <a href="{{ route('customer.dashboard') }}">Dashboard</a>
        <a href="{{ route('module1.finder') }}">Medicines</a>
        <a href="{{ route('pharmacy-map') }}">Pharmacies</a>
        <a href="{{ route('customer.availability-requests.index') }}">My Requests</a>
        <a class="active" href="{{ route('customer.pickup-requests.index') }}">Pickup Requests</a>
    </nav>

    <div class="nav-user">Demo Customer</div>
</header>

<main class="container">
    <p class="crumb">
        <a href="{{ route('customer.dashboard') }}">Dashboard</a>
        / My Pickup Requests
    </p>

    <h1>My Pickup Requests</h1>
    <p class="muted lead">
        Track the pickup requests you have submitted to pharmacies.
    </p>

    @if (session('success'))
        <div class="success" role="status">{{ session('success') }}</div>
    @endif

    @if ($requests->isEmpty())
        <section class="card empty">
            <h2>No Pickup Requests Yet</h2>
            <p class="muted">
                Your submitted pharmacy pickup requests will appear here.
            </p>
            <a class="button" href="{{ route('module1.finder') }}">
                Find Medicines
            </a>
        </section>
    @else
        @foreach ($requests as $pickup)
            <section class="card">
                <div class="top">
                    <div>
                        <h2>{{ $pickup->pharmacy_name }}</h2>
                        <strong>{{ $pickup->branch_name }}</strong>
                        <p class="muted">{{ $pickup->address }}</p>
                        <p class="muted">
                            Request #{{ $pickup->id }}
                            · Search #{{ $pickup->medicine_search_id }}
                        </p>
                    </div>

                    <span class="status {{ $pickup->status }}">
                        {{ str_replace('_', ' ', $pickup->status) }}
                    </span>
                </div>

                <div class="items">
                    <strong>Requested Medicines</strong>

                    @forelse (($items[$pickup->id] ?? collect()) as $item)
                        <div class="item">
                            <strong>{{ $item->entered_medicine_name }}</strong>
                            <div class="muted">
                                {{ $item->entered_strength ?? 'Strength not specified' }}
                                · {{ $item->entered_dosage_form ?? 'Form not specified' }}
                                · {{ $item->entered_pack_unit ?? 'Pack unit not specified' }}
                            </div>
                            <div class="muted">
                                Requested quantity: {{ $item->requested_quantity }}
                            </div>
                        </div>
                    @empty
                        <p class="muted">No medicine details found.</p>
                    @endforelse
                </div>

                @if ($pickup->customer_notes)
                    <p class="response">
                        <strong>Your notes:</strong>
                        {{ $pickup->customer_notes }}
                    </p>
                @endif

                @if ($pickup->decline_reason)
                    <p class="response">
                        <strong>Pharmacy response:</strong>
                        {{ $pickup->decline_reason }}
                    </p>
                @endif

                <p class="muted meta">
                    Submitted:
                    {{ \Carbon\Carbon::parse($pickup->created_at)->format('d M Y, h:i A') }}
                </p>

                @if ($pickup->status === 'pending')
                    <div class="notice">
                        Your request is waiting for pharmacy review.
                        Medicine stock has not been reserved.
                    </div>
                @endif
            </section>
        @endforeach
    @endif

    <a class="back" href="{{ route('module1.finder') }}">← Back to Medicine Finder</a>
</main>
</body>
</html>