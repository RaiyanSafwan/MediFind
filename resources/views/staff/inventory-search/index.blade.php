<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branch Inventory Search | MediFind</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #10312c;
            --muted: #55706a;
            --line: #d9e5e2;
            --bg: #f3f7f6;
            --pri: #0f8a74;
            --pri-dark: #0b5e4f;
            --soft: #e8f6f2;
            --white: #ffffff;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: 'Figtree', sans-serif;
        }
        nav {
            background: var(--white);
            border-bottom: 1px solid var(--line);
            padding: 17px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        nav a {
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        nav a:hover { color: var(--pri); }
        .nav-links { display: flex; gap: 22px; flex-wrap: wrap; }
        .container { max-width: 1180px; margin: 36px auto; padding: 0 22px; }
        .topline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }
        h1 { font-size: 30px; margin: 0 0 8px; letter-spacing: -0.7px; }
        .muted { color: var(--muted); }
        .panel {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 22px;
        }
        form { display: flex; gap: 10px; }
        input {
            flex: 1;
            min-width: 0;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 13px 14px;
            font: inherit;
            color: var(--ink);
            outline: none;
        }
        input:focus { border-color: var(--pri); }
        button, .back {
            border: 0;
            border-radius: 10px;
            padding: 13px 19px;
            background: var(--pri);
            color: white;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        button:hover, .back:hover { background: var(--pri-dark); }
        .result-heading {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }
        .item {
            border: 1px solid var(--line);
            border-radius: 13px;
            padding: 18px;
            margin-top: 12px;
            background: white;
        }
        .item-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            flex-wrap: wrap;
        }
        h2 { margin: 0 0 6px; font-size: 19px; }
        .details { color: var(--muted); font-size: 14px; line-height: 1.7; }
        .stock-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-top: 16px;
        }
        .stock-box {
            background: var(--soft);
            border-radius: 10px;
            padding: 12px;
        }
        .stock-box span {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 5px;
        }
        .stock-box strong { font-size: 19px; }
        .available { color: var(--pri-dark); }
        .empty {
            padding: 28px 12px;
            text-align: center;
            color: var(--muted);
        }
        .pagination { margin-top: 18px; }
        .pagination nav { padding: 0; border: 0; }
        .pagination a, .pagination span {
            display: inline-block;
            padding: 7px 11px;
            border: 1px solid var(--line);
            border-radius: 7px;
            margin: 3px;
            text-decoration: none;
            color: var(--ink);
            background: white;
        }
        .pagination [aria-current="page"] span {
            background: var(--pri);
            color: white;
        }
        @media (max-width: 650px) {
            .stock-grid { grid-template-columns: 1fr; }
            form { flex-direction: column; }
            button { width: 100%; }
            h1 { font-size: 25px; }
        }
    </style>
</head>
<body>
    <nav>
        <strong>MediFind · Pharmacy Staff Portal</strong>
        <div class="nav-links">
            <a href="{{ route('staff.dashboard') }}">Dashboard</a>
            <a href="{{ route('staff.availability-requests.index') }}">Requests</a>
            <a href="{{ route('inventory-alerts') }}">Inventory Alerts</a>
        </div>
    </nav>

    <main class="container">
        <div class="topline">
            <div>
                <h1>My Branch Inventory Search</h1>
                <div class="muted">Search listed medicines and check stock at your assigned branch.</div>
            </div>
            <a class="back" href="{{ route('staff.dashboard') }}">Back to Dashboard</a>
        </div>

        <section class="panel">
            <form method="GET" action="{{ route('staff.inventory-search.index') }}">
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Search medicine, brand, strength, form or pack..."
                    aria-label="Search branch inventory"
                >
                <button type="submit">Search Inventory</button>
            </form>
            <p class="muted" style="font-size:13px; margin:12px 0 0;">
                Search by medicine/brand name, strength, dosage form, pack label or unit.
                Results are limited to your assigned branch.
            </p>
        </section>

        <section class="panel">
            <div class="result-heading">
                <strong>Inventory Results</strong>
                <span class="muted">{{ $inventory->total() }} item(s) found</span>
            </div>

            @forelse ($inventory as $item)
                <article class="item">
                    <div class="item-top">
                        <div>
                            <h2>{{ $item->brand_name }}</h2>
                            <div class="details">
                                {{ $item->strength }} · {{ $item->dosage_form }}<br>
                                Pack: {{ $item->pack_label ?: ($item->pack_quantity . ' ' . $item->unit_name) }}
                                @if ($item->displayed_price !== null)
                                    <br>Displayed price: ৳{{ number_format((float) $item->displayed_price, 2) }}
                                @endif
                            </div>
                        </div>
                        <span class="muted" style="font-size:13px;">Listed inventory</span>
                    </div>

                    <div class="stock-grid">
                        <div class="stock-box">
                            <span>Usable stock</span>
                            <strong>{{ $item->usable_stock }}</strong>
                        </div>
                        <div class="stock-box">
                            <span>Available (after reservations)</span>
                            <strong class="available">{{ $item->available_stock }}</strong>
                        </div>
                        <div class="stock-box">
                            <span>Earliest available expiry</span>
                            <strong style="font-size:15px;">
                                {{ $item->earliest_expiry ? \Illuminate\Support\Carbon::parse($item->earliest_expiry)->format('d M Y') : '—' }}
                            </strong>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty">
                    <strong>No matching inventory found.</strong>
                    <p>Try another medicine name, strength, dosage form or pack term.</p>
                </div>
            @endforelse

            @if ($inventory->hasPages())
                <div class="pagination">{{ $inventory->links() }}</div>
            @endif
        </section>
    </main>
</body>
</html>