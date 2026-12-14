<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Availability Requests | MediFind</title>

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

        .back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--pri-dark);
            font-size: 14px;
            font-weight: 700;
        }

        /* ---------- Page ---------- */
        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 36px 32px 56px;
        }

        .crumb { font-size: 13px; color: var(--muted); margin-bottom: 10px; }
        .crumb a { color: var(--muted); }

        h1 {
            margin: 0 0 6px;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .subtitle {
            margin: 0;
            font-size: 16px;
            line-height: 1.55;
            color: var(--muted);
        }

        .success {
            margin-top: 22px;
            background: #e3f4ea;
            border: 1px solid #b9dfc8;
            color: #17613a;
            padding: 13px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
        }

        .top-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin: 28px 0 18px;
        }

        .total {
            font-size: 15px;
            font-weight: 700;
            color: var(--muted);
        }

        .total b { color: var(--ink); font-size: 18px; }

        .button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 46px;
            padding: 0 22px;
            border-radius: 12px;
            background: var(--pri);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
        }

        .button:hover { background: var(--pri-dark); }

        /* ---------- Request cards ---------- */
        .request-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 16px;
        }

        .request-card.is-matched {
            border-color: var(--pri);
            box-shadow: 0 0 0 3px #d9f2ec;
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
        }

        .medicine-name {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.2px;
        }

        .spec {
            margin-top: 4px;
            font-size: 15px;
            color: var(--muted);
        }

        .status {
            flex: none;
            display: inline-block;
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
            font-weight: 700;
            background: #e6ecea;
            color: #44605a;
        }

        .status.open { background: #fff3d6; color: #7a4e00; }
        .status.matched { background: #d9f2ec; color: var(--pri-dark); }
        .status.closed, .status.cancelled { background: #e6ecea; color: #44605a; }

        .facts {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin: 20px 0 0;
            padding: 16px 0 0;
            border-top: 1px solid var(--line);
        }

        .fact dt { font-size: 13px; font-weight: 600; color: var(--muted); }
        .fact dd { margin: 3px 0 0; font-size: 15px; font-weight: 700; }

        .msg {
            margin-top: 18px;
            background: #f0f7f5;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 14px;
            line-height: 1.5;
            color: #2d4a44;
        }

        .request-card.is-matched .msg { background: var(--soft); color: var(--pri-dark); font-weight: 600; }

        /* ---------- Empty state ---------- */
        .empty {
            text-align: center;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 52px 24px;
        }

        .empty-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: var(--soft);
            display: grid;
            place-items: center;
            margin: 0 auto 16px;
        }

        .empty h3 { margin: 0 0 8px; font-size: 20px; font-weight: 800; }
        .empty p {
            margin: 0 auto 22px;
            max-width: 420px;
            font-size: 15px;
            line-height: 1.55;
            color: var(--muted);
        }

        /* ---------- Pagination ---------- */
        .pagination { margin-top: 26px; font-size: 14px; color: var(--muted); }
        .pagination nav { display: flex; flex-direction: column; gap: 12px; align-items: center; }
        .pagination svg { width: 18px; height: 18px; }
        .pagination a, .pagination span[aria-current] > span, .pagination span[aria-disabled] > span {
            display: inline-flex;
            align-items: center;
            min-height: 38px;
            padding: 0 12px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--pri-dark);
            font-weight: 700;
        }
        .pagination span[aria-current] > span { background: var(--pri); color: #fff; border-color: var(--pri); }
        .pagination a:hover { background: var(--soft); }
        .pagination .flex.justify-between { display: flex; justify-content: space-between; width: 100%; }
        .pagination p { margin: 0; }

        /* ---------- Responsive ---------- */
        @media (max-width: 700px) {
            .facts { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 600px) {
            .navbar { padding: 0 18px; }
            .container { padding: 20px 16px 40px; }
            h1 { font-size: 26px; }
            .top-actions { flex-direction: column; align-items: stretch; }
            .button { justify-content: center; }
            .card-top { flex-direction: column; }
            .request-card { padding: 20px 18px; }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="brand">
        <span class="brand-mark">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
        </span>
        MediFind
    </div>

    <a class="back" href="{{ route('customer.dashboard') }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
        Dashboard
    </a>
</header>

<main class="container">

    <nav class="crumb" aria-label="Breadcrumb">
        <a href="{{ route('customer.dashboard') }}">Dashboard</a> / My requests
    </nav>

    <h1>My availability requests</h1>

    <p class="subtitle">
        Track the medicines you have requested from participating pharmacies.
    </p>

    @if (session('success'))
        <div class="success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <div class="top-actions">
        <span class="total">
            <b>{{ $availabilityRequests->total() }}</b> total requests
        </span>

        <a class="button"
           href="{{ route('customer.availability-requests.create') }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Request medicine
        </a>
    </div>

    @forelse ($availabilityRequests as $availabilityRequest)

        <article class="request-card {{ $availabilityRequest->status === 'matched' ? 'is-matched' : '' }}">

            <div class="card-top">

                <div>
                    <div class="medicine-name">
                        {{ $availabilityRequest->medicine_name }}
                    </div>

                    <div class="spec">
                        {{ $availabilityRequest->strength }}, {{ $availabilityRequest->dosage_form }}
                    </div>
                </div>

                <span class="status {{ $availabilityRequest->status }}">
                    {{ ucfirst($availabilityRequest->status) }}
                </span>

            </div>

            <dl class="facts">
                <div class="fact">
                    <dt>Pack unit</dt>
                    <dd>{{ $availabilityRequest->pack_unit }}</dd>
                </div>
                <div class="fact">
                    <dt>Required quantity</dt>
                    <dd>{{ $availabilityRequest->required_quantity }} packs</dd>
                </div>
                <div class="fact">
                    <dt>Preferred contact</dt>
                    <dd>{{ ucfirst($availabilityRequest->preferred_contact_method) }}</dd>
                </div>
                <div class="fact">
                    <dt>Submitted</dt>
                    <dd>{{ $availabilityRequest->created_at->format('d M Y, h:i A') }}</dd>
                </div>
            </dl>

            @if ($availabilityRequest->status === 'matched')
                <div class="msg">
                    A participating pharmacy has reported a matching medicine.
                    Please verify current stock with the pharmacy before visiting.
                </div>
            @elseif ($availabilityRequest->status === 'open')
                <div class="msg">
                    Your request is awaiting pharmacy review.
                </div>
            @endif

        </article>

    @empty

        <div class="empty">
            <div class="empty-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#0b5e4f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 9h6M9 13h6M9 17h3"/></svg>
            </div>

            <h3>No availability requests yet</h3>

            <p>
                When you cannot find a medicine, submit a request
                and track its progress here.
            </p>

            <a class="button"
               href="{{ route('customer.availability-requests.create') }}">
                Request your first medicine
            </a>
        </div>

    @endforelse

    <div class="pagination">
        {{ $availabilityRequests->links() }}
    </div>

</main>

</body>
</html>