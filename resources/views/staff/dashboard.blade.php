<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard | MediFind</title>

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

        .nav-links a {
            color: var(--muted);
            white-space: nowrap;
        }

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
        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 36px 32px 56px;
        }

        /* ---------- Hero ---------- */
        .hero {
            background: var(--pri-dark);
            color: #fff;
            padding: 44px 48px;
            border-radius: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 28px;
        }

        .eyebrow {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            color: #9fdccf;
        }

        .hero h1 {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -.5px;
            margin: 10px 0 12px;
        }

        .hero p {
            margin: 0;
            max-width: 600px;
            font-size: 16px;
            line-height: 1.6;
            color: #cfeae4;
        }

        .hero-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 48px;
            padding: 0 24px;
            border-radius: 12px;
            background: #fff;
            color: var(--pri-dark);
            font-size: 15px;
            font-weight: 700;
            white-space: nowrap;
        }

        .hero-action:hover { background: var(--soft); }

        /* ---------- Stats ---------- */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 28px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 22px 24px;
        }

        .stat-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
        }

        .stat-value {
            display: block;
            margin-top: 8px;
            font-size: 36px;
            font-weight: 800;
            line-height: 1.1;
            color: var(--pri-dark);
        }

        /* ---------- Section ---------- */
        .section-title {
            margin: 40px 0 16px;
            font-size: 21px;
            font-weight: 800;
        }

        /* ---------- Action cards ---------- */
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .action-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 24px;
            display: flex;
            flex-direction: column;
        }

        .action-card:hover { border-color: var(--pri); }

        .action-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: var(--soft);
            display: grid;
            place-items: center;
            margin-bottom: 16px;
        }

        .action-icon svg {
            width: 24px;
            height: 24px;
            fill: none;
            stroke: var(--pri-dark);
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .action-card h3 {
            margin: 0 0 8px;
            font-size: 18px;
            font-weight: 800;
        }

        .action-card p {
            margin: 0 0 20px;
            font-size: 14px;
            line-height: 1.55;
            color: var(--muted);
            flex: 1;
        }

        .action-link {
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 42px;
            padding: 0 18px;
            border-radius: 10px;
            background: var(--pri);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
        }

        .action-link:hover { background: var(--pri-dark); }

        .action-link.alt {
            background: #fff;
            color: var(--pri-dark);
            border: 1.5px solid #bcd6d0;
        }

        .action-link.alt:hover { background: var(--soft); }

        .unread-badge {
            background: #fff;
            color: var(--pri-dark);
            border-radius: 20px;
            padding: 2px 10px;
            font-size: 12px;
            font-weight: 800;
        }

        .soon {
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            min-height: 42px;
            padding: 0 18px;
            border-radius: 10px;
            border: 1.5px dashed #bcd6d0;
            background: var(--bg);
            color: var(--muted);
            font-size: 14px;
            font-weight: 700;
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 1000px) {
            .nav-links { display: none; }
        }

        @media (max-width: 850px) {
            .actions-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 600px) {
            .navbar { padding: 0 18px; }
            .nav-user { display: none; }
            .container { padding: 20px 16px 40px; }
            .hero { padding: 28px 22px; flex-direction: column; align-items: flex-start; }
            .hero h1 { font-size: 26px; }
            .stats, .actions-grid { grid-template-columns: 1fr; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/medifind.css') }}">
</head>

<body>

    @include('partials.site-header')

    <main class="container">

        <section class="hero">
            <div>
                <div class="eyebrow">MediFind Staff Workspace</div>
                <h1>Staff Dashboard</h1>
                <p>
                    Work on the pharmacy branches assigned to you. Everything below is for the selected branch.
                </p>
            </div>

            <a href="{{ route('staff.availability-requests.index') }}" class="hero-action">
                Review Requests
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6"/>
                </svg>
            </a>
        </section>

        @include('staff.partials.branch-panel', ['assignedBranches' => $assignedBranches ?? collect(), 'selectedBranch' => $selectedBranch ?? null])

        <section class="stats">

            <div class="stat-card">
                <div class="stat-label">Open customer requests</div>
                <div class="stat-value">{{ $openRequests ?? 0 }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Matched requests</div>
                <div class="stat-value">{{ $matchedRequests ?? 0 }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Pending pickup requests</div>
                <div class="stat-value">{{ $pendingPickups ?? 0 }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Listed inventory items</div>
                <div class="stat-value">{{ $listedInventory ?? 0 }}</div>
            </div>

        </section>

        <h2 class="section-title">Workspace</h2>

        <section class="actions-grid">

            <!-- Review Orders and Pickups -->
            <article class="action-card">
                <div class="action-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 7h16l-1.5 12h-13z"/>
                        <path d="M9 7V5a3 3 0 0 1 6 0v2"/>
                    </svg>
                </div>
                <h3>Review orders & pickups</h3>
                <p>
                    Inspect requested medicines and stock, then decline or mark ready for final confirmation.
                </p>
                <a class="action-link" href="{{ route('pickups.staff') }}">
                    Review orders
                </a>
            </article>
            <!-- Manage Inventory -->
            <article class="action-card">
                <div class="action-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 7l9-4 9 4-9 4-9-4z"/>
                        <path d="M3 7v10l9 4 9-4V7"/>
                    </svg>
                </div>
                <h3>Manage inventory</h3>
                <p>
                    Add, edit or remove medicine listings for your assigned branches.
                </p>
                <a class="action-link alt" href="{{ route('inventory.index') }}">
                    Open inventory
                </a>
            </article>
            <!-- Stock Thresholds -->
            <article class="action-card">
                <div class="action-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 20V10m6 10V4m6 16v-7m4 7H2"/>
                    </svg>
                </div>
                <h3>Stock thresholds</h3>
                <p>
                    Set the low-stock level for each medicine at the selected branch.
                </p>
                <a class="action-link alt" href="{{ route('inventory-alerts') }}#thresholds">
                    Manage thresholds
                </a>
            </article>
            <!-- Availability Requests -->
            <article class="action-card">
                <div class="action-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M8 3h8M9 3v3m6-3v3M5 7h14v13H5z"/>
                        <path d="M8 11h8M8 15h5"/>
                    </svg>
                </div>

                <h3>Availability requests</h3>

                <p>
                    Review customer medicine requests and update availability.
                </p>

                <a class="action-link" href="{{ route('staff.availability-requests.index') }}">
                    View requests
                </a>
            </article>

            <!-- Inventory Alerts -->
            <article class="action-card">
                <div class="action-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3 3 20h18L12 3z"/>
                        <path d="M12 9v5m0 3h.01"/>
                    </svg>
                </div>

                <h3>Inventory alerts</h3>

                <p>
                    Monitor low-stock medicines and batches approaching expiry.
                </p>

                <a class="action-link alt" href="{{ route('inventory-alerts') }}">
                    View alerts
                </a>
            </article>

            <!-- Address Validation -->
            <article class="action-card">
                <div class="action-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0z"/>
                        <circle cx="12" cy="10" r="2.5"/>
                    </svg>
                </div>

                <h3>Address validation</h3>

                <p>
                    Validate pharmacy branch address information.
                </p>

                <a class="action-link alt" href="{{ route('staff.address-validation') }}">
                    Validate address
                </a>
            </article>

            <!-- Notifications -->
            <article class="action-card">
                <div class="action-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                        <path d="M10 21h4"/>
                    </svg>
                </div>

                <h3>Notifications</h3>

                <p>
                    View important updates and customer request notifications.
                </p>

                <a class="action-link" href="{{ route('staff.notifications.index') }}">
                    View notifications
                    @if (($unreadNotifications ?? 0) > 0)
                        <span class="unread-badge">{{ $unreadNotifications }} unread</span>
                    @endif
                </a>
            </article>

            <!-- Pickup Requests -->
            <article class="action-card">
                <div class="action-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="15" rx="2"/>
                        <path d="M8 5V3h8v2M8 12h8m-8 4h5"/>
                    </svg>
                </div>

                <h3>Pickup requests</h3>

                <p>
                    Manage customer medicine pickup requests and reservations.
                </p>

                <span class="soon"> <a href="{{ route('staff.pickup-requests.index') }}" class="soon">
                 Manage Requests →
                    </a></span>
            </article>

            <!-- Branch Inventory Search -->
            <article class="action-card">
                <div class="action-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="4" y="5" width="16" height="14" rx="2"/>
                        <path d="M4 10h16M9 10v9"/>
                    </svg>
                </div>

                <h3>Branch inventory</h3>

                <p>
                    Search medicines in your assigned branch and review
                    pack details, usable stock, available quantity and expiry.
                </p>

                <a class="action-link" href="{{ route('staff.inventory-search.index') }}">
                    Search branch inventory
                </a>
            </article>

        </section>

    </main>

@include('partials.site-footer')
</body>
</html>