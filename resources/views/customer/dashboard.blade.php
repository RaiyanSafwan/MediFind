
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard | MediFind</title>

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
            max-width: 1180px;
            margin: 0 auto;
            padding: 36px 32px 24px;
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

        .hero h1 {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -.5px;
            margin: 0 0 12px;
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

        /* ---------- Section headings ---------- */
        .section-heading { margin: 40px 0 16px; }
        .section-heading h2 { margin: 0; font-size: 21px; font-weight: 800; }
        .section-heading p { margin: 4px 0 0; font-size: 14px; color: var(--muted); }

        /* ---------- Stats ---------- */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 22px 24px;
        }

        .stat-label { font-size: 14px; color: var(--muted); font-weight: 600; }
        .stat-value {
            display: block;
            margin-top: 8px;
            font-size: 36px;
            font-weight: 800;
            line-height: 1.1;
            color: var(--pri-dark);
        }

        /* ---------- Action cards ---------- */
        .actions {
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
            stroke: var(--pri-dark);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .action-card h3 { margin: 0 0 8px; font-size: 18px; font-weight: 800; }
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
            min-height: 42px;
            padding: 0 18px;
            border-radius: 10px;
            background: var(--pri);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
        }

        .action-link:hover { background: var(--pri-dark); }

        .action-link.secondary {
            background: #fff;
            color: var(--pri-dark);
            border: 1.5px solid #bcd6d0;
        }

        .action-link.secondary:hover { background: var(--soft); }

        span.action-link.secondary {
            color: var(--muted);
            border-style: dashed;
            background: var(--bg);
        }

        /* ---------- Notice + flash ---------- */
        .notice {
            margin-top: 28px;
            background: var(--warn-bg);
            border: 1px solid var(--warn-line);
            border-radius: 14px;
            padding: 18px 22px;
            display: flex;
            gap: 14px;
            align-items: flex-start;
            color: var(--warn-ink);
        }

        .notice-icon {
            flex: none;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--warn-ink);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 14px;
            font-weight: 800;
        }

        .notice strong { font-size: 15px; }
        .notice p { margin: 4px 0 0; font-size: 14px; line-height: 1.55; }

        .flash-success {
            margin-top: 20px;
            background: #e3f4ea;
            border: 1px solid #b9dfc8;
            color: #17613a;
            padding: 13px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
        }

        footer {
            text-align: center;
            padding: 24px 15px 36px;
            color: var(--muted);
            font-size: 13px;
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 900px) {
            .actions { grid-template-columns: repeat(2, 1fr); }
            .nav-links { display: none; }
        }

        @media (max-width: 600px) {
            .navbar { padding: 0 18px; }
            .container { padding: 20px 16px; }
            .hero { padding: 28px 22px; flex-direction: column; align-items: flex-start; }
            .hero h1 { font-size: 26px; }
            .stats, .actions { grid-template-columns: 1fr; }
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

    <nav class="nav-links" aria-label="Main">
        <a class="active" href="{{ route('customer.dashboard') }}">Dashboard</a>
        <a href="{{ route('module1.finder') }}">Medicines</a>
        <a href="{{ route('pharmacy-map') }}">Pharmacies</a>
        <a href="{{ route('customer.availability-requests.index') }}">My Requests</a>
    </nav>

    <div class="nav-user">Demo Customer</div>
</header>

<main class="container">

    <section class="hero">
        <div>
            <h1>Welcome to MediFind!</h1>
            <p>
                Search for medicines, explore participating pharmacies,
                request unavailable medicines and track availability updates
                from one convenient place.
            </p>
        </div>

        <a class="hero-action" href="{{ route('module1.finder') }}">
            Browse Medicines
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
    </section>

    @if (session('success'))
        <div class="flash-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="section-heading">
        <h2>Your activity</h2>
        <p>Overview of your medicine requests and updates.</p>
    </div>

    <section class="stats">
        <article class="stat-card">
            <div class="stat-label">Availability requests</div>
            <strong class="stat-value">{{ $availabilityRequestCount }}</strong>
        </article>

        <article class="stat-card">
            <div class="stat-label">Pickup requests</div>
            <strong class="stat-value">{{ $pickupRequestCount }}</strong>
        </article>

        <article class="stat-card">
            <div class="stat-label">Unread notifications</div>
            <strong class="stat-value">{{ $unreadNotificationCount }}</strong>
        </article>
    </section>

    <div class="section-heading">
        <h2>Explore MediFind</h2>
        <p>Everything you need to find and request your medicine.</p>
    </div>

    <section class="actions">

        <article class="action-card">
            <div class="action-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
            </div>
            <h3>Browse medicines</h3>
            <p>
                Search for medicines and explore available options
                across participating pharmacies.
            </p>
            <a class="action-link" href="{{ route('module1.finder') }}">Search medicines</a>
        </article>

        <article class="action-card">
            <div class="action-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            </div>
            <h3>Request medicine</h3>
            <p>
                Cannot find your required medicine? Submit an
                availability request for pharmacy staff to review.
            </p>
            <a class="action-link" href="{{ route('customer.availability-requests.create') }}">Submit request</a>
        </article>

        <article class="action-card">
            <div class="action-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 9h6M9 13h6M9 17h3"/></svg>
            </div>
            <h3>My availability requests</h3>
            <p>
                Track your submitted requests and check whether
                a pharmacy has confirmed medicine availability.
            </p>
            <a class="action-link secondary" href="{{ route('customer.availability-requests.index') }}">View requests</a>
        </article>

        <article class="action-card">
            <div class="action-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
            </div>
            <h3>Explore pharmacies</h3>
            <p>
                Explore participating pharmacy locations and
                find pharmacies around your preferred area.
            </p>
            <a class="action-link secondary" href="{{ route('pharmacy-map') }}">Explore map</a>
        </article>

        <article class="action-card">
            <div class="action-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8l8-4 8 4v8l-8 4-8-4z"/><path d="M4 8l8 4 8-4M12 12v8"/></svg>
            </div>
            <h3>Pickup requests</h3>
            <p>
                After availability is confirmed, proceed with
                a separate pickup request at your chosen pharmacy.
            </p>
            <span class="action-link secondary"><a href="{{ route('customer.pickup-requests.index') }}"
                    class="action-link secondary">
                        View Pickup Requests
                    </a></span>








        </article>

        <article class="action-card">
            <div class="action-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 17V11a6 6 0 1112 0v6l2 2H4z"/><path d="M10 21h4"/></svg>
            </div>
            <h3>Notifications</h3>
            <p>
                Stay informed when pharmacy staff review your
                medicine request and confirm availability.
            </p>
            <a href="{{ route('customer.notifications.index') }}"
               class="action-link">
                View notifications
            </a>
        </article>

    </section>

    <section class="notice">
        <div class="notice-icon">!</div>
        <div>
            <strong>Important information</strong>
            <p>
                An availability notification does not guarantee that
                medicine is still in stock or reserve any quantity.
                A separate pickup request is required to proceed with collection.
            </p>
        </div>
    </section>

</main>

<footer>
    MediFind &copy; {{ date('Y') }}. Helping you find medicines with confidence.
</footer>

</body>
</html>

