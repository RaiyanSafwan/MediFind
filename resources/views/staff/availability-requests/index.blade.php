<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicine Availability Requests | MediFind</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap">

    <style>
        :root {
            --ink: #10312c;
            --text: #2d4a44;
            --muted: #55706a;
            --line: #d9e5e2;
            --bg: #f3f7f6;
            --pri: #0f8a74;
            --pri-dark: #0b5e4f;
            --soft: #e8f6f2;
            --err: #b3261e;
            --err-bg: #fdecea;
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

        .nav-links a { color: var(--muted); }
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
            max-width: 1040px;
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

        .subtitle { margin: 0; font-size: 16px; line-height: 1.55; color: var(--muted); }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            flex-wrap: wrap;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 44px;
            padding: 0 20px;
            border: 1.5px solid #bcd6d0;
            border-radius: 12px;
            background: #fff;
            color: var(--pri-dark);
            font-size: 15px;
            font-weight: 700;
            white-space: nowrap;
        }

        .back-btn:hover { background: var(--soft); }

        /* ---------- Alerts ---------- */
        .alert {
            margin-top: 22px;
            padding: 13px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
        }

        .alert.success {
            background: #e3f4ea;
            border: 1px solid #b9dfc8;
            color: #17613a;
        }

        .alert.error {
            background: var(--err-bg);
            border: 1px solid #f1b9b4;
            color: var(--err);
        }

        .alert.error div + div { margin-top: 4px; }

        /* ---------- Count ---------- */
        .count {
            display: flex;
            align-items: baseline;
            gap: 10px;
            margin: 26px 0 18px;
            padding: 18px 24px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
        }

        .count strong {
            font-size: 34px;
            font-weight: 800;
            line-height: 1;
            color: var(--pri-dark);
        }

        .count .muted { color: var(--muted); font-size: 15px; font-weight: 600; }

        /* ---------- Request cards ---------- */
        .request {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 26px;
            margin-bottom: 18px;
        }

        .request-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            flex-wrap: wrap;
        }

        .request h2 {
            display: inline-block;
            margin: 0 12px 0 0;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.2px;
            vertical-align: middle;
        }

        .status {
            display: inline-block;
            background: #fff3d6;
            color: #7a4e00;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            vertical-align: middle;
        }

        .submitted { font-size: 14px; font-weight: 600; color: var(--muted); }

        .details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 16px;
            margin: 20px 0;
            padding: 18px 0 0;
            border-top: 1px solid var(--line);
        }

        .details small { display: block; font-size: 13px; font-weight: 600; color: var(--muted); }
        .details strong { display: block; margin-top: 3px; font-size: 16px; font-weight: 700; }

        /* ---------- Matching stock ---------- */
        .matching {
            padding-top: 20px;
            border-top: 1px solid var(--line);
        }

        .matching h3 { margin: 0 0 14px; font-size: 17px; font-weight: 800; }

        .no-match {
            margin: 0;
            padding: 13px 16px;
            border-radius: 12px;
            background: var(--warn-bg);
            border: 1px solid var(--warn-line);
            color: var(--warn-ink);
            font-size: 14px;
            line-height: 1.5;
            font-weight: 600;
        }

        .option {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            padding: 16px 18px;
            margin-bottom: 12px;
            background: #f0f7f5;
            border: 1px solid #dbe9e5;
            border-radius: 14px;
        }

        .option:last-child { margin-bottom: 0; }

        .option > div:first-child > strong { font-size: 17px; font-weight: 800; }

        .match-badge {
            display: inline-block;
            margin-top: 8px;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .exact { background: #d9f2ec; color: var(--pri-dark); }
        .mismatch { background: #fff3d6; color: #7a4e00; }

        .option-info {
            margin-top: 10px;
            font-size: 14px;
            line-height: 1.75;
            color: var(--text);
        }

        .insufficient {
            color: var(--warn-ink);
            font-size: 14px;
            font-weight: 700;
        }

        button {
            min-height: 46px;
            padding: 0 22px;
            border: 0;
            border-radius: 12px;
            background: var(--pri);
            color: #fff;
            font: 700 15px Figtree, "Segoe UI", sans-serif;
            cursor: pointer;
            white-space: nowrap;
        }

        button:hover { background: var(--pri-dark); }

        /* ---------- Note ---------- */
        .note {
            margin: 18px 0 0;
            font-size: 13px;
            line-height: 1.6;
            color: var(--muted);
        }

        /* ---------- Empty ---------- */
        .empty {
            text-align: center;
            background: #fff;
            border: 1.5px dashed #bcd6d0;
            border-radius: 16px;
            padding: 52px 24px;
        }

        .empty h2 { margin: 0 0 8px; font-size: 20px; font-weight: 800; color: var(--ink); }
        .empty p { margin: 0; font-size: 15px; color: var(--muted); }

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
        @media (max-width: 1100px) {
            .nav-links { display: none; }
        }

        @media (max-width: 600px) {
            .navbar { padding: 0 18px; }
            .container { padding: 20px 16px 40px; }
            h1 { font-size: 26px; }
            .request { padding: 20px 18px; }
            .back-btn { width: 100%; justify-content: center; }
            .option { align-items: stretch; }
            .option form, .option button { width: 100%; }
        }
    </style>
</head>
<body>

<header class="navbar">
    <a class="brand" href="{{ route('staff.dashboard') }}">
        <span class="brand-mark">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
        </span>
        MediFind
    </a>

    <nav class="nav-links" aria-label="Main">
        <a href="{{ route('staff.dashboard') }}">Dashboard</a>
        <a class="active" href="{{ route('staff.availability-requests.index') }}">Requests</a>
        <a href="{{ route('staff.pickup-requests.index') }}">Pickup Requests</a>
        <a href="{{ route('inventory-alerts') }}">Inventory Alerts</a>
        <a href="{{ route('staff.inventory-search.index') }}">Branch Inventory</a>
        <a href="{{ route('staff.address-validation') }}">Address</a>
    </nav>

    <div class="nav-user">MediFind &middot; Staff Portal</div>
</header>

<main class="container">

    <div class="crumb">
        <a href="{{ route('staff.dashboard') }}">Dashboard</a> / Availability requests
    </div>

    <div class="page-head">
        <div>
            <h1>Medicine Availability Requests</h1>
            <p class="subtitle">Review customer requests and verify matching stock at your assigned branch.</p>
        </div>

        <a class="back-btn" href="{{ route('staff.dashboard') }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
            Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert success" role="status">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error" role="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="count">
        <strong>{{ $requests->total() }}</strong>
        <span class="muted">open request(s) awaiting review</span>
    </div>

    @forelse($requests as $item)
        <article class="request">
            <div class="request-top">
                <div>
                    <h2>{{ $item->medicine_name }}</h2>
                    <span class="status">Open</span>
                </div>
                <small class="submitted">Submitted {{ $item->created_at?->format('d M Y, h:i A') }}</small>
            </div>

            <div class="details">
                <div><small>Strength</small><strong>{{ $item->strength }}</strong></div>
                <div><small>Dosage form</small><strong>{{ $item->dosage_form }}</strong></div>
                <div><small>Requested pack unit</small><strong>{{ $item->pack_unit }}</strong></div>
                <div><small>Required quantity</small><strong>{{ $item->required_quantity }} pack(s)</strong></div>
                <div><small>Contact preference</small><strong>{{ ucfirst($item->preferred_contact_method) }}</strong></div>
            </div>

            <div class="matching">
                <h3>Matching stock at your branch</h3>

                @if($item->matchingOptions->isEmpty())
                    <p class="no-match">
                        No matching medicine with verified non-expired stock is currently available at your assigned branch.
                    </p>
                @else
                    @foreach($item->matchingOptions as $option)
                        <div class="option">
                            <div>
                                <strong>{{ $option->pack_label ?: ($option->pack_quantity . ' ' . $option->unit_name) }}</strong>

                                @if($option->is_exact_pack_match)
                                    <div><span class="match-badge exact">EXACT PACK MATCH</span></div>
                                @else
                                    <div><span class="match-badge mismatch">PACK SIZE MISMATCH</span></div>
                                @endif

                                <div class="option-info">
                                    Requested pack: {{ $item->pack_unit }}<br>
                                    Available pack: {{ $option->pack_label ?: ($option->pack_quantity . ' ' . $option->unit_name) }}<br>
                                    Verified available: {{ $option->available_packs }} pack(s)<br>
                                    Earliest expiry: {{ $option->earliest_expiry ? \Illuminate\Support\Carbon::parse($option->earliest_expiry)->format('d M Y') : 'Not available' }}
                                </div>
                            </div>

                            @if($option->available_packs >= $item->required_quantity)
                                <form method="POST"
                                      action="{{ route('staff.availability-requests.match', $item->id) }}"
                                      onsubmit="return confirm('Confirm this medicine match? Please verify the displayed pack size. No stock will be reserved.');">
                                    @csrf
                                    <input type="hidden" name="medicine_pack_id" value="{{ $option->pack_id }}">
                                    <button type="submit">Match &amp; Notify</button>
                                </form>
                            @else
                                <span class="insufficient">
                                    Insufficient for requested quantity
                                </span>
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>

            <p class="note">
                Matching does not guarantee stock at collection time and does not reserve any quantity. The customer must submit a separate pickup request.
                @if($item->notification_consent)
                    Customer has consented to availability notifications.
                @else
                    Customer has not consented to availability notifications.
                @endif
            </p>
        </article>
    @empty
        <div class="empty">
            <h2>No open requests</h2>
            <p>New customer availability requests will appear here.</p>
        </div>
    @endforelse

    <div class="pagination">{{ $requests->links() }}</div>
</main>
</body>
</html>