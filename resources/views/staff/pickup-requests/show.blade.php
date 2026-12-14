<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pickup Request #{{ $pickupRequest->id }} | MediFind</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap">

    <style>
        :root {
            --ink: #10312c;
            --text: #2d4a44;
            --muted: #55706a;
            --line: #d9e5e2;
            --field: #c5d8d3;
            --bg: #f3f7f6;
            --pri: #0f8a74;
            --pri-dark: #0b5e4f;
            --soft: #e8f6f2;
            --err: #b3261e;
            --err-bg: #fdecea;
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
            gap: 26px;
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
            color: var(--pri-dark);
            background: var(--soft);
            border-radius: 20px;
            padding: 7px 14px;
            white-space: nowrap;
        }

        /* ---------- Layout ---------- */
        .crumb { font-size: 13px; color: var(--muted); margin-bottom: 10px; }
        .crumb a { color: var(--muted); }

        h1 {
            margin: 0 0 6px;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        h2 { margin: 0 0 16px; font-size: 19px; font-weight: 800; }

        .muted { color: var(--muted); line-height: 1.5; }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            margin-bottom: 26px;
        }

        .top .muted { font-size: 16px; }

        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
        }

        /* ---------- Buttons ---------- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 20px;
            border: 0;
            border-radius: 12px;
            background: var(--pri);
            color: #fff;
            font: 700 15px Figtree, "Segoe UI", sans-serif;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn:hover { background: var(--pri-dark); color: #fff; }

        .btn-success { background: var(--pri-dark); }
        .btn-success:hover { background: #084a3e; }

        .btn-danger { background: var(--err); }
        .btn-danger:hover { background: #8f1e18; }

        .btn-secondary {
            background: #fff;
            color: var(--pri-dark);
            border: 1.5px solid #bcd6d0;
        }

        .btn-secondary:hover { background: var(--soft); color: var(--pri-dark); }

        .btn-sm { min-height: 38px; padding: 0 16px; font-size: 14px; }

        /* ---------- Status ---------- */
        .status {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 20px;
            background: #e6ecea;
            color: #44605a;
            font-size: 13px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status.pending { background: #fff3d6; color: #7a4e00; }
        .status.confirmed { background: #e1ecfa; color: #1d4f8f; }
        .status.ready { background: #d9f2ec; color: var(--pri-dark); }
        .status.collected { background: #ece6f8; color: #4b2f8f; }
        .status.declined, .status.cancelled, .status.expired { background: #fbe3e0; color: #9c1f17; }

        /* ---------- Alerts ---------- */
        .alert {
            padding: 13px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 14px;
            font-weight: 600;
        }

        .alert.success { background: #e3f4ea; border: 1px solid #b9dfc8; color: #17613a; }
        .alert.error { background: var(--err-bg); border: 1px solid #f1b9b4; color: var(--err); }
        .alert.error div + div { margin-top: 4px; }

        /* ---------- Tables ---------- */
        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; }

        th {
            padding: 12px 14px;
            background: #f0f7f5;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            text-align: left;
            white-space: nowrap;
        }

        th:first-child { border-radius: 10px 0 0 10px; }
        th:last-child { border-radius: 0 10px 10px 0; }

        td {
            padding: 14px;
            border-bottom: 1px solid #e6efec;
            font-size: 15px;
            text-align: left;
            vertical-align: middle;
        }

        tbody tr:last-child td { border-bottom: 0; }

        .small { font-size: 13px; color: var(--muted); margin-top: 2px; }

        /* ---------- Pagination ---------- */
        .pagination { margin-top: 22px; font-size: 14px; color: var(--muted); }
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

        /* ---------- Page ---------- */
        .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 36px 32px 56px;
        }

        .grid {
            display: grid;
            grid-template-columns: 0.85fr 1.4fr;
            gap: 20px;
            align-items: start;
        }

        .info p {
            margin: 0 0 14px;
            font-size: 15px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .info p strong { display: block; font-size: 13px; font-weight: 700; color: var(--muted); }

        .info hr { border: 0; border-top: 1px solid var(--line); margin: 18px 0; }

        .card h2 + .muted { margin: 0; }

        textarea {
            width: 100%;
            padding: 12px 14px;
            margin: 8px 0 14px;
            border: 1.5px solid var(--field);
            border-radius: 10px;
            font: 500 15px Figtree, "Segoe UI", sans-serif;
            color: var(--ink);
            resize: vertical;
        }

        textarea:focus { outline: 2px solid var(--pri); outline-offset: 1px; border-color: var(--pri); }

        .action-form { margin-top: 14px; }
        .action-form + .action-form { padding-top: 18px; border-top: 1px solid var(--line); }
        .action-form label { font-size: 14px; }

        .note {
            margin: 20px 0 0;
            padding: 13px 16px;
            background: #fff5e0;
            border: 1px solid #e8c377;
            border-radius: 12px;
            font-size: 14px;
            line-height: 1.5;
            color: #5a3f00;
        }

        table { min-width: 480px; }

        /* ---------- Responsive ---------- */
        @media (max-width: 1100px) {
            .nav-links { display: none; }
        }

        @media (max-width: 750px) {
            .grid { grid-template-columns: 1fr; }
            .top { align-items: flex-start; flex-direction: column; }
        }

        @media (max-width: 600px) {
            .navbar { padding: 0 18px; }
            .nav-user { display: none; }
            .container { padding: 20px 16px 40px; }
            h1 { font-size: 26px; }
            .action-form .btn { width: 100%; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('staff.dashboard') }}" class="brand">
            <span class="brand-mark">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
            </span>
            MediFind
        </a>

        <div class="nav-links">
            <a href="{{ route('staff.dashboard') }}">Dashboard</a>
            <a href="{{ route('staff.availability-requests.index') }}">Requests</a>
            <a class="active" href="{{ route('staff.pickup-requests.index') }}">Pickup Requests</a>
            <a href="{{ route('inventory-alerts') }}">Inventory Alerts</a>
            <a href="{{ route('staff.inventory-search.index') }}">Branch Inventory</a>
            <a href="{{ route('staff.address-validation') }}">Address</a>
        </div>

        <div class="nav-user">Pharmacy Staff Portal</div>
    </nav>

    <main class="container">
        <div class="crumb">
            <a href="{{ route('staff.pickup-requests.index') }}">Pickup requests</a>
            / #{{ $pickupRequest->id }}
        </div>

        <div class="top">
            <div>
                <h1>Pickup Request #{{ $pickupRequest->id }}</h1>
                <div class="muted">{{ $pickupRequest->branch_name }}</div>
            </div>
            <a class="btn btn-secondary" href="{{ route('staff.pickup-requests.index') }}">Back to Requests</a>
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

        <div class="grid">
            <section class="card info">
                <h2>Customer Information</h2>

                <p><strong>Name</strong> {{ $pickupRequest->customer_name }}</p>
                <p><strong>Email</strong> {{ $pickupRequest->customer_email }}</p>
                <p><strong>Phone</strong> {{ $pickupRequest->customer_phone ?: 'Not provided' }}</p>
                <hr>
                <p><strong>Branch</strong> {{ $pickupRequest->branch_name }}</p>
                <p><strong>Address</strong> {{ $pickupRequest->branch_address }}</p>
                <p><strong>Submitted</strong>
                    {{ \Carbon\Carbon::parse($pickupRequest->created_at)->format('d M Y, h:i A') }}
                </p>
                <p><strong>Status</strong>
                    <span class="status {{ $pickupRequest->status }}">
                        {{ str_replace('_', ' ', $pickupRequest->status) }}
                    </span>
                </p>

                @if($pickupRequest->customer_notes)
                    <p><strong>Customer notes</strong> {{ $pickupRequest->customer_notes }}</p>
                @endif

                @if($pickupRequest->decline_reason)
                    <p><strong>Decline reason</strong> {{ $pickupRequest->decline_reason }}</p>
                @endif
            </section>

            <div>
                <section class="card">
                    <h2>Requested Medicines</h2>

                    @if($items->isEmpty())
                        <p class="muted">No medicine items found.</p>
                    @else
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Medicine</th>
                                        <th>Pack</th>
                                        <th>Quantity</th>
                                        <th>Reported Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                        <tr>
                                            <td>
                                                <strong>{{ $item->brand_name ?: $item->entered_medicine_name }}</strong>
                                                <div class="small">
                                                    {{ $item->entered_strength }}
                                                    {{ $item->entered_dosage_form }}
                                                </div>
                                            </td>
                                            <td>{{ $item->pack_label ?: ($item->entered_pack_unit ?: '—') }}</td>
                                            <td>{{ $item->requested_quantity }}</td>
                                            <td>
                                                {{ $item->reported_unit_price !== null
                                                    ? number_format((float) $item->reported_unit_price, 2)
                                                    : '—' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                <section class="card">
                    <h2>Update Request Status</h2>

                    @if($pickupRequest->status === 'pending')
                        <form class="action-form" method="POST"
                              action="{{ route('staff.pickup-requests.update', $pickupRequest->id) }}">
                            @csrf
                            <input type="hidden" name="action" value="confirmed">
                            <button class="btn btn-success" type="submit">Confirm Request</button>
                        </form>

                        <form class="action-form" method="POST"
                              action="{{ route('staff.pickup-requests.update', $pickupRequest->id) }}">
                            @csrf
                            <input type="hidden" name="action" value="declined">
                            <label for="decline_reason"><strong>Decline reason (optional)</strong></label>
                            <textarea id="decline_reason" name="decline_reason"
                                      rows="3" maxlength="2000"></textarea>
                            <button class="btn btn-danger" type="submit">Decline Request</button>
                        </form>

                    @elseif($pickupRequest->status === 'confirmed')
                        <form class="action-form" method="POST"
                              action="{{ route('staff.pickup-requests.update', $pickupRequest->id) }}">
                            @csrf
                            <input type="hidden" name="action" value="ready">
                            <button class="btn" type="submit">Mark as Ready</button>
                        </form>

                    @elseif($pickupRequest->status === 'ready')
                        <form class="action-form" method="POST"
                              action="{{ route('staff.pickup-requests.update', $pickupRequest->id) }}">
                            @csrf
                            <input type="hidden" name="action" value="collected">
                            <button class="btn btn-success" type="submit">Mark as Collected</button>
                        </form>

                    @else
                        <p class="muted">No further status actions are available for this request.</p>
                    @endif

                    <p class="note">
                        Updating a pickup request does not reserve or deduct inventory stock.
                    </p>
                </section>
            </div>
        </div>
    </main>
</body>
</html>