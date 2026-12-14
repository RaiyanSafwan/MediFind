<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Pickup Request | MediFind</title>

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
            max-width: 860px;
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

        h2 { margin: 0 0 6px; font-size: 19px; font-weight: 800; }

        .muted { color: var(--muted); line-height: 1.55; }

        .lead { margin: 0 0 24px; font-size: 16px; }

        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 26px;
            margin-bottom: 20px;
        }

        /* ---------- Pharmacy ---------- */
        .card.branch {
            display: flex;
            gap: 16px;
            align-items: flex-start;
            background: var(--soft);
            border-color: #c8e8dd;
        }

        .branch-icon {
            width: 46px;
            height: 46px;
            flex: none;
            border-radius: 12px;
            background: #fff;
            display: grid;
            place-items: center;
        }

        .branch-icon svg {
            width: 24px;
            height: 24px;
            fill: none;
            stroke: var(--pri-dark);
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .branch-label {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: var(--pri-dark);
            margin-bottom: 4px;
        }

        .branch strong { font-size: 20px; font-weight: 800; }
        .branch p { margin: 2px 0 0; font-size: 15px; }
        .branch p.muted { font-size: 14px; }

        /* ---------- Medicines ---------- */
        .medicine {
            display: grid;
            grid-template-columns: 24px 1fr 130px;
            align-items: center;
            gap: 16px;
            border: 1.5px solid var(--line);
            border-radius: 14px;
            padding: 16px 18px;
            margin: 12px 0 0;
            background: #fff;
        }

        .medicine:has(input[type="checkbox"]:checked) {
            border-color: var(--pri);
            background: #f4fbf9;
        }

        .medicine input[type="checkbox"] {
            width: 22px;
            height: 22px;
            margin: 0;
            accent-color: var(--pri);
        }

        .medicine > label { cursor: pointer; font-size: 17px; font-weight: 800; }
        .medicine > label .muted { font-size: 14px; font-weight: 500; margin-top: 2px; }

        label { font-weight: 700; }

        .quantity label { display: block; margin-bottom: 6px; font-size: 13px; }

        .medicine input[type="number"] {
            width: 100%;
            min-height: 44px;
            padding: 0 12px;
            border: 1.5px solid var(--field);
            border-radius: 10px;
            font: 600 15px Figtree, "Segoe UI", sans-serif;
            color: var(--ink);
            background: #fff;
        }

        .medicine input:focus,
        textarea:focus {
            outline: 2px solid var(--pri);
            outline-offset: 1px;
            border-color: var(--pri);
        }

        .field-label { display: block; margin-bottom: 6px; font-size: 13px; }

        textarea {
            width: 100%;
            min-height: 110px;
            border: 1.5px solid var(--field);
            border-radius: 10px;
            padding: 12px 14px;
            font: 500 15px Figtree, "Segoe UI", sans-serif;
            color: var(--ink);
            resize: vertical;
        }

        /* ---------- Notices ---------- */
        .notice {
            background: var(--warn-bg);
            border: 1px solid var(--warn-line);
            color: var(--warn-ink);
            border-radius: 12px;
            padding: 14px 16px;
            line-height: 1.55;
            font-size: 14px;
            margin: 20px 0;
        }

        .notice a { color: var(--warn-ink); font-weight: 800; text-decoration: underline; }

        .error {
            color: var(--err);
            background: var(--err-bg);
            border: 1px solid #f1b9b4;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .error ul { margin: 8px 0 0; padding-left: 20px; }

        /* ---------- Buttons ---------- */
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 0 26px;
            border: 0;
            border-radius: 12px;
            background: var(--pri);
            color: #fff;
            font: 700 15px Figtree, "Segoe UI", sans-serif;
            cursor: pointer;
        }

        .button:hover { background: var(--pri-dark); }
        .button:disabled { opacity: .5; cursor: not-allowed; }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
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
            .medicine { grid-template-columns: 24px 1fr; }
            .medicine .quantity { grid-column: 2; }
            .button { width: 100%; }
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
        <a class="active" href="{{ route('module1.finder') }}">Medicines</a>
        <a href="{{ route('pharmacy-map') }}">Pharmacies</a>
        <a href="{{ route('customer.availability-requests.index') }}">My Requests</a>
        <a href="{{ route('customer.pickup-requests.index') }}">Pickup Requests</a>
    </nav>

    <div class="nav-user">Demo Customer</div>
</header>

<main class="container">
    <p class="crumb">
        <a href="{{ route('module1.finder') }}">Medicine Finder</a>
        / Submit Pickup Request
    </p>

    <h1>Submit Pickup Request</h1>
    <p class="muted lead">
        Choose the medicines you want to request from this pharmacy.
        The pharmacy will review your request.
    </p>

    @if ($errors->any())
        <div class="error" role="alert">
            <strong>Please correct the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($existingRequest)
        <div class="notice">
            A pickup request already exists for this pharmacy and medicine search.
            You can check its status from your
            <a href="{{ route('customer.pickup-requests.index') }}">pickup request history</a>.
        </div>
    @else
        <section class="card branch">
            <div class="branch-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0z"/>
                    <circle cx="12" cy="10" r="2.5"/>
                </svg>
            </div>

            <div>
                <div class="branch-label">Selected Pharmacy</div>
                <strong>{{ $branch->pharmacy_name }}</strong>
                <p>{{ $branch->branch_name }}</p>
                <p class="muted">{{ $branch->address }}</p>
                @if ($branch->contact_phone)
                    <p class="muted">Contact: {{ $branch->contact_phone }}</p>
                @endif
                <p class="muted">Medicine Search #{{ $search->id }}</p>
            </div>
        </section>

        <form method="POST" action="{{ route('customer.pickup-requests.store') }}">
            @csrf
            <input type="hidden" name="search_id" value="{{ $search->id }}">
            <input type="hidden" name="branch_id" value="{{ $branch->id }}">

            <section class="card">
                <h2>Select Medicines</h2>
                <p class="muted" style="margin:0">
                    Select at least one medicine. You can adjust the requested quantity.
                </p>

                @foreach ($searchItems as $item)
                    <div class="medicine">
                        <input
                            type="checkbox"
                            id="item-{{ $item->id }}"
                            name="selected_item_ids[]"
                            value="{{ $item->id }}"
                            {{ in_array($item->id, old('selected_item_ids', [])) ? 'checked' : '' }}
                        >

                        <label for="item-{{ $item->id }}">
                            {{ $item->entered_medicine_name }}
                            <div class="muted">
                                {{ $item->entered_strength ?? 'Strength not specified' }}
                                · {{ $item->entered_dosage_form ?? 'Form not specified' }}
                                · {{ $item->entered_pack_unit ?? 'Pack unit not specified' }}
                            </div>
                            <div class="muted">
                                Originally searched quantity: {{ $item->requested_quantity }}
                            </div>
                        </label>

                        <div class="quantity">
                            <label for="qty-{{ $item->id }}">Quantity</label>
                            <input
                                type="number"
                                id="qty-{{ $item->id }}"
                                name="quantities[{{ $item->id }}]"
                                min="1"
                                max="10000"
                                value="{{ old('quantities.' . $item->id, $item->requested_quantity) }}"
                                required
                            >
                        </div>
                    </div>
                @endforeach
            </section>

            <section class="card">
                <h2>Additional Notes</h2>
                <label class="field-label" for="customer_notes">
                    Notes for the pharmacy (optional)
                </label>
                <textarea
                    id="customer_notes"
                    name="customer_notes"
                    maxlength="1000"
                    placeholder="Write any additional information..."
                >{{ old('customer_notes') }}</textarea>

                <div class="notice">
                    <strong>Important:</strong>
                    Submitting this request does not guarantee medicine availability
                    and does not reserve stock. Your request will initially remain
                    pending until the pharmacy reviews it.
                </div>

                <button class="button" type="submit">
                    Submit Pickup Request
                </button>
            </section>
        </form>
    @endif

    <a class="back" href="{{ route('module1.finder') }}">← Back to Medicine Finder</a>
</main>
</body>
</html>