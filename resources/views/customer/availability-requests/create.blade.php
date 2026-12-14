<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Medicine | MediFind</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap">

    <style>
        :root {
            --ink: #10312c;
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
            max-width: 1120px;
            margin: 0 auto;
            padding: 36px 32px 48px;
        }

        .crumb { font-size: 13px; color: var(--muted); margin-bottom: 10px; }
        .crumb a { color: var(--muted); }

        .heading h1 {
            margin: 0 0 8px;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .heading p {
            margin: 0;
            max-width: 640px;
            font-size: 16px;
            line-height: 1.55;
            color: var(--muted);
        }

        .layout {
            display: grid;
            grid-template-columns: 1fr 330px;
            gap: 28px;
            margin-top: 28px;
            align-items: start;
        }

        .form-card, .side-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
        }

        .form-card { padding: 32px; }
        .side-card { padding: 22px; }

        .form-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 18px;
            font-size: 18px;
            font-weight: 800;
        }

        .step-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #d9f2ec;
            color: var(--pri-dark);
            display: grid;
            place-items: center;
            font-size: 14px;
            font-weight: 800;
        }

        .divider { height: 1px; background: var(--line); margin: 30px 0; }

        /* ---------- Fields ---------- */
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            column-gap: 18px;
        }

        .field { margin-bottom: 18px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="number"],
        select {
            width: 100%;
            min-height: 46px;
            padding: 0 14px;
            border: 1.5px solid var(--field);
            border-radius: 10px;
            font: 500 15px Figtree, "Segoe UI", sans-serif;
            color: var(--ink);
            background: #fff;
        }

        input:focus, select:focus {
            outline: 2px solid var(--pri);
            outline-offset: 1px;
            border-color: var(--pri);
        }

        .is-invalid { border-color: var(--err) !important; }

        .hint { margin-top: 6px; font-size: 13px; line-height: 1.45; color: var(--muted); }
        .error { margin-top: 6px; font-size: 13px; font-weight: 600; color: var(--err); }

        /* ---------- Contact choice ---------- */
        .choices {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 18px;
        }

        .choice {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 54px;
            padding: 0 16px;
            margin: 0;
            border: 1.5px solid var(--field);
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            background: #fff;
        }

        .choice input { accent-color: var(--pri); width: 18px; height: 18px; margin: 0; }
        .choice:has(input:checked) {
            border-color: var(--pri);
            background: var(--soft);
            color: var(--pri-dark);
        }
        .choice:has(input:focus-visible) { outline: 2px solid var(--pri); outline-offset: 2px; }

        .checkbox-row {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin: 6px 0 24px;
        }

        .checkbox-row input {
            width: 20px;
            height: 20px;
            margin: 2px 0 0;
            accent-color: var(--pri);
            flex: none;
        }

        .checkbox-row label {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.5;
        }

        /* ---------- Notice / alerts ---------- */
        .info {
            background: var(--warn-bg);
            border: 1px solid var(--warn-line);
            border-radius: 12px;
            padding: 14px 16px;
            color: var(--warn-ink);
            font-size: 14px;
            line-height: 1.55;
            margin-bottom: 24px;
        }

        .info p { margin: 8px 0 0; }

        .alert-error {
            background: var(--err-bg);
            border: 1px solid #f1b9b4;
            color: var(--err);
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 600;
        }

        .alert-error ul { margin: 8px 0 0; padding-left: 20px; font-weight: 500; }

        /* ---------- Buttons ---------- */
        .actions { display: flex; gap: 12px; }

        .submit {
            flex: 1;
            min-height: 48px;
            border: 0;
            border-radius: 12px;
            background: var(--pri);
            color: #fff;
            font: 700 15px Figtree, sans-serif;
            cursor: pointer;
        }

        .submit:hover { background: var(--pri-dark); }

        .cancel {
            display: inline-flex;
            align-items: center;
            min-height: 48px;
            padding: 0 20px;
            border: 1.5px solid #bcd6d0;
            border-radius: 12px;
            color: var(--pri-dark);
            font-size: 15px;
            font-weight: 700;
            background: #fff;
        }

        .cancel:hover { background: var(--soft); }

        /* ---------- Sidebar ---------- */
        .side { display: flex; flex-direction: column; gap: 18px; position: sticky; top: 20px; }
        .side h2 { margin: 0 0 14px; font-size: 17px; font-weight: 800; }

        .sum { display: flex; align-items: center; gap: 14px; }
        .sum-icon {
            width: 46px;
            height: 46px;
            flex: none;
            border-radius: 12px;
            background: var(--soft);
            display: grid;
            place-items: center;
        }
        .sum-name {
            font-size: 17px;
            font-weight: 800;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 220px;
        }
        .sum-meta { font-size: 14px; color: var(--muted); }

        .sum-via {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
            padding-top: 12px;
            border-top: 1px solid var(--line);
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
        }

        .pill {
            background: #d9f2ec;
            color: var(--pri-dark);
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 13px;
            font-weight: 700;
        }

        .steps { display: flex; flex-direction: column; gap: 14px; margin: 0; padding: 0; list-style: none; }
        .steps li { display: flex; gap: 12px; font-size: 14px; line-height: 1.45; }
        .steps b {
            flex: none;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--pri);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 13px;
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 900px) {
            .layout { grid-template-columns: 1fr; }
            .side { position: static; }
        }

        @media (max-width: 600px) {
            .navbar { padding: 0 18px; }
            .container { padding: 20px 16px 36px; }
            .heading h1 { font-size: 26px; }
            .form-card { padding: 22px 18px; }
            .grid, .choices { grid-template-columns: 1fr; }
            .actions { flex-direction: column; }
            .cancel { justify-content: center; }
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
        <a href="{{ route('customer.dashboard') }}">Dashboard</a> / New request
    </nav>

    <div class="heading">
        <h1>Request a medicine</h1>
        <p>
            Tell us which medicine you are looking for.
            Participating pharmacy staff can review your request
            and report a matching medicine.
        </p>
    </div>

    <div class="layout">

        <div class="form-card">

            @if ($errors->any())
                <div class="alert-error" role="alert">
                    Please correct the following errors:
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('customer.availability-requests.store') }}">

                @csrf

                <h2 class="form-section-title"><span class="step-num">1</span>Medicine information</h2>

                <div class="field">
                    <label for="medicine_name">Medicine Name *</label>
                    <input
                        id="medicine_name"
                        name="medicine_name"
                        type="text"
                        maxlength="200"
                        value="{{ old('medicine_name') }}"
                        placeholder="e.g. Paracetamol"
                        class="@error('medicine_name') is-invalid @enderror"
                        required
                    >
                    @error('medicine_name')<div class="error">{{ $message }}</div>@enderror
                </div>

                <div class="grid">

                    <div class="field">
                        <label for="strength">Strength *</label>
                        <input
                            id="strength"
                            name="strength"
                            type="text"
                            maxlength="100"
                            value="{{ old('strength') }}"
                            placeholder="e.g. 500 mg"
                            class="@error('strength') is-invalid @enderror"
                            required
                        >
                        @error('strength')<div class="error">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="dosage_form">Dosage Form *</label>
                        <select id="dosage_form" name="dosage_form"
                                class="@error('dosage_form') is-invalid @enderror" required>
                            <option value="">Select dosage form</option>
                            @foreach (['Tablet', 'Capsule', 'Syrup', 'Suspension', 'Injection', 'Cream', 'Ointment', 'Drops', 'Inhaler', 'Other'] as $form)
                                <option value="{{ $form }}"
                                    @selected(old('dosage_form') === $form)>
                                    {{ $form }}
                                </option>
                            @endforeach
                        </select>
                        @error('dosage_form')<div class="error">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="pack_unit">Pack Unit *</label>
                        <input
                            id="pack_unit"
                            name="pack_unit"
                            type="text"
                            maxlength="100"
                            value="{{ old('pack_unit') }}"
                            placeholder="e.g. 10 Tablets"
                            class="@error('pack_unit') is-invalid @enderror"
                            required
                        >
                        <div class="hint">Specify the required pack size.</div>
                        @error('pack_unit')<div class="error">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="required_quantity">Required Quantity (Packs) *</label>
                        <input
                            id="required_quantity"
                            name="required_quantity"
                            type="number"
                            min="1"
                            max="10000"
                            value="{{ old('required_quantity', 1) }}"
                            class="@error('required_quantity') is-invalid @enderror"
                            required
                        >
                        <div class="hint">Enter the number of packs, not individual tablets.</div>
                        @error('required_quantity')<div class="error">{{ $message }}</div>@enderror
                    </div>

                </div>

                <div class="divider"></div>

                <h2 class="form-section-title"><span class="step-num">2</span>Contact information</h2>

                <div class="choices" role="radiogroup" aria-label="Preferred contact method">
                    <label class="choice">
                        <input type="radio" name="preferred_contact_method" value="email"
                               @checked(old('preferred_contact_method', 'email') === 'email')>
                        Email
                    </label>
                    <label class="choice">
                        <input type="radio" name="preferred_contact_method" value="phone"
                               @checked(old('preferred_contact_method') === 'phone')>
                        Phone
                    </label>
                </div>
                @error('preferred_contact_method')<div class="error" style="margin:-8px 0 16px;">{{ $message }}</div>@enderror

                <div class="field" id="email-field">
                    <label for="contact_email">Contact Email *</label>
                    <input
                        id="contact_email"
                        name="contact_email"
                        type="email"
                        maxlength="255"
                        value="{{ old('contact_email') }}"
                        placeholder="you@example.com"
                        class="@error('contact_email') is-invalid @enderror"
                    >
                    @error('contact_email')<div class="error">{{ $message }}</div>@enderror
                </div>

                <div class="field" id="phone-field">
                    <label for="contact_phone">Contact Phone *</label>
                    <input
                        id="contact_phone"
                        name="contact_phone"
                        type="tel"
                        maxlength="30"
                        value="{{ old('contact_phone') }}"
                        placeholder="+8801XXXXXXXXX"
                        class="@error('contact_phone') is-invalid @enderror"
                    >
                    @error('contact_phone')<div class="error">{{ $message }}</div>@enderror
                </div>

                <div class="hint" style="margin:-6px 0 20px;">
                    We will use your selected contact method for request-related follow-up.
                </div>

                <div class="checkbox-row">
                    <input
                        id="notification_consent"
                        type="checkbox"
                        name="notification_consent"
                        value="1"
                        @checked(old('notification_consent'))
                    >

                    <label for="notification_consent">
                        I consent to receive availability updates about this request
                        through supported notification channels.
                    </label>
                </div>
                @error('notification_consent')<div class="error" style="margin:-14px 0 18px;">{{ $message }}</div>@enderror

                <div class="info">
                    <strong>Important:</strong>
                    Submitting this request does not guarantee medicine availability
                    or reserve any quantity. An availability notification is not a
                    pickup confirmation. You must submit a separate pickup request
                    to proceed with collection.
                    <p>
                        Automated email delivery depends on notification service configuration.
                        SMS delivery is not currently configured.
                    </p>
                </div>

                <div class="actions">
                    <button class="submit" type="submit">
                        Submit Availability Request
                    </button>

                    <a class="cancel" href="{{ route('customer.dashboard') }}">
                        Cancel
                    </a>
                </div>

            </form>

        </div>

        <aside class="side">
            <div class="side-card">
                <h2>Your request</h2>
                <div class="sum">
                    <div class="sum-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0b5e4f" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="9" width="18" height="7" rx="3.5" transform="rotate(-35 12 12)"/></svg>
                    </div>
                    <div>
                        <div class="sum-name" id="sum-name">Medicine name</div>
                        <div class="sum-meta" id="sum-meta">Strength, 1 pack</div>
                    </div>
                </div>
                <div class="sum-via">
                    <span>Notify via</span>
                    <span class="pill" id="sum-via">Email</span>
                </div>
            </div>

            <div class="side-card">
                <h2>What happens next</h2>
                <ol class="steps">
                    <li><b>1</b><span>You submit the exact medicine, strength and quantity.</span></li>
                    <li><b>2</b><span>Pharmacy staff review open requests and match new stock.</span></li>
                    <li><b>3</b><span>You are notified if you gave consent.</span></li>
                    <li><b>4</b><span>You submit a separate pickup request to collect.</span></li>
                </ol>
            </div>
        </aside>

    </div>

</main>

<script>
    const methodRadios = document.querySelectorAll('input[name="preferred_contact_method"]');
    const emailField = document.getElementById('email-field');
    const phoneField = document.getElementById('phone-field');

    const emailInput = document.getElementById('contact_email');
    const phoneInput = document.getElementById('contact_phone');

    const nameInput = document.getElementById('medicine_name');
    const strengthInput = document.getElementById('strength');
    const qtyInput = document.getElementById('required_quantity');

    function selectedMethod() {
        const checked = document.querySelector('input[name="preferred_contact_method"]:checked');
        return checked ? checked.value : 'email';
    }

    function updateContactFields() {
        const useEmail = selectedMethod() === 'email';

        emailField.hidden = !useEmail;
        phoneField.hidden = useEmail;

        emailInput.required = useEmail;
        phoneInput.required = !useEmail;

        document.getElementById('sum-via').textContent = useEmail ? 'Email' : 'Phone';
    }

    function updateSummary() {
        const qty = parseInt(qtyInput.value, 10) || 1;

        document.getElementById('sum-name').textContent = nameInput.value.trim() || 'Medicine name';
        document.getElementById('sum-meta').textContent =
            (strengthInput.value.trim() || 'Strength') + ', ' + qty + (qty === 1 ? ' pack' : ' packs');
    }

    methodRadios.forEach(function (radio) {
        radio.addEventListener('change', updateContactFields);
    });

    [nameInput, strengthInput, qtyInput].forEach(function (input) {
        input.addEventListener('input', updateSummary);
    });

    updateContactFields();
    updateSummary();
</script>

</body>
</html>
