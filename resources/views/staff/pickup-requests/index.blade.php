<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pickup Requests | MediFind</title>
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
            max-width: 1180px;
            margin: 0 auto;
            padding: 36px 32px 56px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            margin-bottom: 22px;
        }

        .stats .card { margin: 0; padding: 20px 22px; }

        .stat-label { color: var(--muted); font-size: 14px; font-weight: 600; text-transform: capitalize; }

        .stat-number {
            margin-top: 6px;
            font-size: 34px;
            font-weight: 800;
            line-height: 1.1;
            color: var(--pri-dark);
        }

        .empty {
            padding: 40px 20px;
            text-align: center;
            color: var(--muted);
            border: 1.5px dashed #bcd6d0;
            border-radius: 14px;
            font-size: 15px;
        }

        table { min-width: 760px; }

        /* ---------- Responsive ---------- */
        @media (max-width: 1100px) {
            .nav-links { display: none; }
        }

        @media (max-width: 900px) {
            .stats { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 600px) {
            .navbar { padding: 0 18px; }
            .nav-user { display: none; }
            .container { padding: 20px 16px 40px; }
            h1 { font-size: 26px; }
            .stats { grid-template-columns: repeat(2, 1fr); }
            .top { align-items: flex-start; flex-direction: column; }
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
        <div class="crumb">Staff / Pickup requests</div>

        <div class="top">
            <div>
                <h1>Customer Pickup Requests</h1>
                <div class="muted">Manage requests from your assigned pharmacy branches.</div>
            </div>
            <a class="btn btn-secondary" href="{{ route('staff.dashboard') }}">Back to Dashboard</a>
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

        <section class="stats">
            @foreach(['pending', 'confirmed', 'ready', 'collected', 'declined'] as $status)
                <div class="card">
                    <div class="stat-label">{{ $status }}</div>
                    <div class="stat-number">{{ $statusCounts[$status] ?? 0 }}</div>
                </div>
            @endforeach
        </section>

        <section class="card">
            <h2>Pickup Request List</h2>

            @if($requests->isEmpty())
                <div class="empty">No pickup requests found for your assigned branches.</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Request</th>
                                <th>Customer</th>
                                <th>Branch</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $pickup)
                                <tr>
                                    <td><strong>#{{ $pickup->id }}</strong></td>
                                    <td>
                                        <strong>{{ $pickup->customer_name }}</strong>
                                        <div class="small">{{ $pickup->customer_email }}</div>
                                    </td>
                                    <td>{{ $pickup->branch_name }}</td>
                                    <td>
                                        <span class="status {{ $pickup->status }}">
                                            {{ str_replace('_', ' ', $pickup->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $pickup->created_at ? \Carbon\Carbon::parse($pickup->created_at)->format('d M Y, h:i A') : '—' }}
                                    </td>
                                    <td>
                                        <a class="btn btn-sm" href="{{ route('staff.pickup-requests.show', $pickup->id) }}">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination">{{ $requests->links() }}</div>
            @endif
        </section>
    </main>
</body>
</html>