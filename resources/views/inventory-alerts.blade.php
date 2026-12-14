<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Alerts | MediFind</title>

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
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--ink);
            font-family: Figtree, "Segoe UI", system-ui, sans-serif;
            font-size: 15px;
        }

        button, input, select { font: inherit; }

        /* ---------- Navbar ---------- */
        .mf-navbar {
            height: 68px;
            background: #fff;
            border-bottom: 1px solid var(--line);
        }

        .mf-navbar-inner {
            max-width: 1180px;
            height: 100%;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .mf-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--pri-dark);
            font-size: 21px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
        }

        .mf-brand-mark {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: var(--pri);
            display: grid;
            place-items: center;
        }

        .mf-nav-links { display: flex; align-items: center; gap: 28px; }

        .mf-nav-links a {
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .mf-nav-links a:hover { color: var(--pri-dark); }

        .mf-nav-links a.active {
            color: var(--pri-dark);
            border-bottom: 2px solid var(--pri);
            padding-bottom: 4px;
        }

        .mf-user-avatar {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--soft);
            color: var(--pri-dark);
            font-size: 13px;
            font-weight: 800;
        }

        /* ---------- Layout ---------- */
        .mf-container {
            width: min(1180px, calc(100% - 64px));
            margin: 0 auto;
            padding: 36px 0 48px;
        }

        .mf-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 26px;
        }

        .mf-page-title {
            margin: 0 0 6px;
            font-size: 34px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .mf-page-subtitle { margin: 0; color: var(--muted); font-size: 16px; }

        .mf-outline-button {
            min-height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 20px;
            border: 1.5px solid #bcd6d0;
            border-radius: 12px;
            background: #fff;
            color: var(--pri-dark);
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .mf-outline-button:hover { background: var(--soft); border-color: var(--pri); }

        /* ---------- Summary ---------- */
        .mf-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }

        .mf-summary-card {
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
        }

        .mf-summary-icon {
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            display: grid;
            place-items: center;
            border-radius: 12px;
        }

        .mf-summary-icon svg {
            width: 24px;
            height: 24px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .mf-summary-icon.low { background: #fff3d6; color: #7a4e00; }
        .mf-summary-icon.expiry { background: #fbe3e0; color: #9c1f17; }
        .mf-summary-icon.total { background: var(--soft); color: var(--pri-dark); }

        .mf-summary-number {
            font-size: 34px;
            line-height: 1.1;
            font-weight: 800;
            color: var(--pri-dark);
            font-variant-numeric: tabular-nums;
        }

        .mf-summary-label { margin-top: 4px; color: var(--muted); font-size: 14px; font-weight: 600; }

        /* ---------- Tabs ---------- */
        .mf-tabs { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 16px; }

        .mf-tab {
            min-height: 40px;
            padding: 0 18px;
            border: 1.5px solid #c5d8d3;
            border-radius: 22px;
            background: #fff;
            color: #35544d;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .mf-tab:hover { border-color: var(--pri); }

        .mf-tab.active { border-color: var(--pri-dark); background: var(--pri-dark); color: #fff; }

        .mf-tab-count { margin-left: 4px; opacity: .85; font-variant-numeric: tabular-nums; }

        /* ---------- Table ---------- */
        .mf-table-wrap {
            overflow-x: auto;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
        }

        .mf-alert-table { width: 100%; min-width: 900px; border-collapse: collapse; background: #fff; }

        .mf-alert-table thead { background: #f0f7f5; }

        .mf-alert-table th {
            height: 46px;
            padding: 0 20px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .05em;
            text-align: left;
            white-space: nowrap;
        }

        .mf-alert-table td {
            height: 60px;
            padding: 10px 20px;
            border-bottom: 1px solid #e6efec;
            color: var(--text);
            font-size: 14px;
            white-space: nowrap;
        }

        .mf-alert-table tbody tr:last-child td { border-bottom: 0; }

        .mf-medicine-cell { display: flex; align-items: center; gap: 12px; min-width: 230px; }

        .mf-medicine-avatar {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: var(--soft);
            color: var(--pri-dark);
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .mf-medicine-name { color: var(--ink); font-weight: 800; }

        .mf-medicine-strength { display: block; margin-top: 2px; color: var(--muted); font-size: 13px; }

        .mf-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 92px;
            padding: 4px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
        }

        .mf-badge.low { background: #fff3d6; color: #7a4e00; }
        .mf-badge.expiry { background: #fbe3e0; color: #9c1f17; }
        .mf-badge.both { background: #ece6f8; color: #4b2f8f; }

        .mf-empty { padding: 40px 16px !important; color: var(--muted) !important; text-align: center; }
        .mf-loading { padding: 28px 16px !important; color: var(--muted) !important; text-align: center; }

        /* ---------- Notes and status ---------- */
        .mf-note {
            margin-top: 20px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 14px;
            background: #fff5e0;
            border: 1px solid #e8c377;
            color: #5a3f00;
            font-size: 14px;
        }

        .mf-note svg {
            flex: none;
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
        }

        .mf-footnote { margin-top: 18px; color: var(--muted); font-size: 13px; }

        .mf-status { min-height: 18px; margin-top: 6px; color: var(--muted); font-size: 13px; }
        .mf-status.error { color: var(--err); font-weight: 600; }

        .mf-refreshing { opacity: .65; pointer-events: none; }

        /* ---------- Modal ---------- */
        .mf-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 20;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(16, 49, 44, .45);
        }

        .mf-modal-backdrop.open { display: flex; }

        .mf-modal {
            width: min(480px, 100%);
            padding: 28px;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 18px 50px rgba(16, 49, 44, .22);
        }

        .mf-modal h2 { margin: 0 0 8px; color: var(--ink); font-size: 22px; font-weight: 800; }

        .mf-modal p { margin: 0 0 18px; color: var(--muted); line-height: 1.55; }

        .mf-modal-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 22px; }

        .mf-threshold-field { display: flex; flex-direction: column; gap: 6px; margin: 16px 0; }

        .mf-threshold-field label { color: var(--ink); font-size: 13px; font-weight: 700; }

        .mf-threshold-field select,
        .mf-threshold-field input {
            width: 100%;
            min-height: 46px;
            padding: 0 14px;
            border: 1.5px solid #c5d8d3;
            border-radius: 10px;
            background: #fff;
            color: var(--ink);
            font: inherit;
            font-weight: 500;
        }

        .mf-threshold-field select:focus,
        .mf-threshold-field input:focus { outline: 2px solid var(--pri); outline-offset: 1px; }

        .mf-threshold-field input:disabled { background: #f0f7f5; color: var(--muted); }

        .mf-threshold-info {
            padding: 12px 14px;
            border-radius: 10px;
            background: #f0f7f5;
            color: var(--text);
            font-size: 14px;
            line-height: 1.55;
        }

        .mf-threshold-save {
            min-height: 46px;
            padding: 0 22px;
            border: 0;
            border-radius: 12px;
            background: var(--pri);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .mf-threshold-save:hover { background: var(--pri-dark); }
        .mf-threshold-save:disabled { opacity: .55; cursor: not-allowed; }

        .mf-threshold-message { min-height: 20px; margin-top: 12px; font-size: 14px; color: var(--muted); }
        .mf-threshold-message.error { color: var(--err); font-weight: 600; }
        .mf-threshold-message.success { color: var(--pri-dark); font-weight: 600; }

        [hidden] { display: none !important; }

        /* ---------- Responsive ---------- */
        @media (max-width: 760px) {
            .mf-navbar { height: auto; }
            .mf-navbar-inner {
                width: min(100% - 28px, 1180px);
                min-height: 68px;
                padding: 12px 0;
                flex-wrap: wrap;
                gap: 12px;
            }
            .mf-nav-links { order: 3; width: 100%; gap: 20px; overflow-x: auto; padding-bottom: 4px; }
            .mf-container { width: min(100% - 28px, 1180px); padding-top: 24px; }
            .mf-summary-grid { grid-template-columns: 1fr; }
            .mf-page-header { align-items: flex-start; flex-direction: column; }
            .mf-page-title { font-size: 27px; }
        }

        @media (max-width: 420px) {
            .mf-outline-button { width: 100%; }
        }
    </style>
</head>
<body>

    <nav class="mf-navbar">
        <div class="mf-navbar-inner">
            <a class="mf-brand" href="/module1/finder">
                <span class="mf-brand-mark">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                </span>
                MediFind
            </a>

            <div class="mf-nav-links" aria-label="Main navigation">
                <a href="/module1/finder">Dashboard</a>
                <a href="/inventory-alerts" class="active" aria-current="page">Inventory</a>
                <a href="/pharmacies/map">Pharmacies</a>
                <a href="/inventory-alerts" title="Reports are not part of this feature">Reports</a>
                <a href="/inventory-alerts" title="Settings are not part of this feature">Settings</a>
            </div>

            <div class="mf-user-avatar" aria-label="MediFind user">MF</div>
        </div>
    </nav>

    <main class="mf-container">
        <header class="mf-page-header">
            <div>
                <h1 class="mf-page-title">Inventory Alerts</h1>
                <p class="mf-page-subtitle">Monitor low-stock medicines and upcoming batch expiries.</p>
            </div>

            <button type="button" class="mf-outline-button" id="manageThresholds">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/></svg>
                Manage Thresholds
            </button>
        </header>

        <section class="mf-summary-grid" aria-label="Alert summary">
            <article class="mf-summary-card">
                <div class="mf-summary-icon low" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 3l10 18H2z"/><path d="M12 10v5M12 18v.01"/></svg>
                </div>
                <div>
                    <div class="mf-summary-number" id="lowCount">—</div>
                    <div class="mf-summary-label">Low-stock medicines</div>
                </div>
            </article>

            <article class="mf-summary-card">
                <div class="mf-summary-icon expiry" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                </div>
                <div>
                    <div class="mf-summary-number" id="expiryCount">—</div>
                    <div class="mf-summary-label">Near-expiry batches</div>
                </div>
            </article>

            <article class="mf-summary-card">
                <div class="mf-summary-icon total" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 9h6M9 13h6M9 17h3"/></svg>
                </div>
                <div>
                    <div class="mf-summary-number" id="totalCount">—</div>
                    <div class="mf-summary-label">Total active alerts</div>
                </div>
            </article>
        </section>

        <section class="mf-tabs" aria-label="Filter alerts">
            <button type="button" class="mf-tab active" data-filter="all" aria-pressed="true">
                All Alerts <span class="mf-tab-count" id="allTabCount">—</span>
            </button>
            <button type="button" class="mf-tab" data-filter="low" aria-pressed="false">
                Low Stock <span class="mf-tab-count" id="lowTabCount">—</span>
            </button>
            <button type="button" class="mf-tab" data-filter="expiry" aria-pressed="false">
                Near Expiry <span class="mf-tab-count" id="expiryTabCount">—</span>
            </button>
        </section>

        <section class="mf-table-wrap" aria-label="Inventory alert records">
            <table class="mf-alert-table">
                <thead>
                    <tr>
                        <th>MEDICINE</th>
                        <th>BATCH ID</th>
                        <th>AVAILABLE QTY</th>
                        <th>THRESHOLD</th>
                        <th>EXPIRY DATE</th>
                        <th>ALERT TYPE</th>
                    </tr>
                </thead>
                <tbody id="alertRows">
                    <tr><td colspan="6" class="mf-loading">Loading inventory alerts...</td></tr>
                </tbody>
            </table>
        </section>

        <div class="mf-note">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8v.01"/></svg>
            <span>Alerts are based on current inventory data. Stock quantities will not be modified automatically.</span>
        </div>

        <div class="mf-footnote" id="recordNote">Loading inventory records...</div>
        <div class="mf-status" id="status" role="status" aria-live="polite"></div>
    </main>

    <div class="mf-modal-backdrop" id="thresholdModal" role="dialog" aria-modal="true" aria-labelledby="thresholdTitle">
        <div class="mf-modal">
            <h2 id="thresholdTitle">Manage Thresholds</h2>
            <p>Choose an inventory and set the minimum stock quantity that should trigger a low-stock alert.</p>

            <div class="mf-threshold-field">
                <label for="thresholdInventory">Select Inventory</label>
                <select id="thresholdInventory">
                    <option value="">Loading inventories...</option>
                </select>
            </div>

            <div class="mf-threshold-info" id="thresholdInventoryInfo">
                Inventory details will appear here.
            </div>

            <div class="mf-threshold-field">
                <label for="thresholdValue">Low-stock threshold (units)</label>
                <input
                    type="number"
                    id="thresholdValue"
                    min="0"
                    max="4294967295"
                    step="1"
                    value="0"
                    disabled
                >
            </div>

            <div class="mf-threshold-message" id="thresholdMessage" role="status" aria-live="polite"></div>

            <div class="mf-modal-actions">
                <button type="button" class="mf-outline-button" id="closeThresholdModal">Close</button>
                <button type="button" class="mf-threshold-save" id="saveThreshold" disabled>Save Threshold</button>
            </div>
        </div>
    </div>

    <script>
        const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char]));

        let allAlertRows = [];
        let currentFilter = 'all';

        function formatExpiryDate(value) {
            if (!value) return '—';

            const parts = String(value).split('-');
            if (parts.length !== 3) return escapeHtml(value);

            const date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
            return date.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        }

        function buildAlertRows(lowData, expiryData) {
            const lowByInventory = new Map();

            lowData.forEach(item => {
                lowByInventory.set(String(item.inventory_id), item);
            });

            const rows = [];
            const expiryInventoryIds = new Set();

            expiryData.forEach(batch => {
                const key = String(batch.inventory_id);
                const lowItem = lowByInventory.get(key);

                if (lowItem) expiryInventoryIds.add(key);

                rows.push({
                    medicine: batch.medicine_name || lowItem?.medicine_name || 'Unknown medicine',
                    strength: batch.strength || lowItem?.strength || '',
                    batchId: batch.batch_number || '—',
                    availableQty: lowItem ? lowItem.available_stock : batch.quantity_on_hand,
                    threshold: lowItem ? lowItem.low_stock_threshold : null,
                    expiryDate: batch.expiry_date,
                    alertType: lowItem ? 'both' : 'expiry',
                    searchKey: `${batch.medicine_name || ''} ${batch.batch_number || ''}`.toLowerCase()
                });
            });

            lowData.forEach(item => {
                if (expiryInventoryIds.has(String(item.inventory_id))) return;

                rows.push({
                    medicine: item.medicine_name || 'Unknown medicine',
                    strength: item.strength || '',
                    batchId: '—',
                    availableQty: item.available_stock,
                    threshold: item.low_stock_threshold,
                    expiryDate: null,
                    alertType: 'low',
                    searchKey: `${item.medicine_name || ''}`.toLowerCase()
                });
            });

            return rows;
        }

        function badgeFor(type) {
            if (type === 'both') return '<span class="mf-badge both">Both Alerts</span>';
            if (type === 'expiry') return '<span class="mf-badge expiry">Near Expiry</span>';
            return '<span class="mf-badge low">Low Stock</span>';
        }

        function renderRows() {
            const tbody = document.getElementById('alertRows');

            const filtered = allAlertRows.filter(row => {
                if (currentFilter === 'all') return true;
                if (currentFilter === 'low') return row.alertType === 'low' || row.alertType === 'both';
                return row.alertType === 'expiry' || row.alertType === 'both';
            });

            if (!filtered.length) {
                tbody.innerHTML = '<tr><td colspan="6" class="mf-empty">No alerts found for this filter.</td></tr>';
                return;
            }

            tbody.innerHTML = filtered.map(row => {
                const initial = escapeHtml((row.medicine || '?').trim().charAt(0).toUpperCase() || '?');
                const medicineName = escapeHtml(row.medicine);
                const strength = escapeHtml(row.strength);

                return `
                    <tr>
                        <td>
                            <div class="mf-medicine-cell">
                                <span class="mf-medicine-avatar">${initial}</span>
                                <span>
                                    <span class="mf-medicine-name">${medicineName}</span>
                                    ${strength ? `<span class="mf-medicine-strength">${strength}</span>` : ''}
                                </span>
                            </div>
                        </td>
                        <td>${escapeHtml(row.batchId)}</td>
                        <td>${row.availableQty === null || row.availableQty === undefined ? '—' : `${escapeHtml(row.availableQty)} units`}</td>
                        <td>${row.threshold === null || row.threshold === undefined ? '—' : `${escapeHtml(row.threshold)} units`}</td>
                        <td>${formatExpiryDate(row.expiryDate)}</td>
                        <td>${badgeFor(row.alertType)}</td>
                    </tr>
                `;
            }).join('');
        }

        function setFilter(filter) {
            currentFilter = filter;

            document.querySelectorAll('.mf-tab').forEach(button => {
                const active = button.dataset.filter === filter;
                button.classList.toggle('active', active);
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            renderRows();
        }

        async function loadAlerts() {
            const status = document.getElementById('status');
            const table = document.querySelector('.mf-table-wrap');

            status.textContent = 'Loading latest inventory data...';
            status.className = 'mf-status';
            table.classList.add('mf-refreshing');

            try {
                const [lowResponse, expiryResponse] = await Promise.all([
                    fetch('/api/inventory/alerts/low-stock', {
                        headers: { 'Accept': 'application/json' }
                    }),
                    fetch('/api/inventory/alerts/near-expiry?days=30', {
                        headers: { 'Accept': 'application/json' }
                    })
                ]);

                if (!lowResponse.ok || !expiryResponse.ok) {
                    throw new Error(`API request failed (low stock: ${lowResponse.status}, near expiry: ${expiryResponse.status}).`);
                }

                const [low, expiry] = await Promise.all([
                    lowResponse.json(),
                    expiryResponse.json()
                ]);

                if (!low.success || !expiry.success || !Array.isArray(low.data) || !Array.isArray(expiry.data)) {
                    throw new Error('The API returned an unexpected response format.');
                }

                allAlertRows = buildAlertRows(low.data, expiry.data);

                document.getElementById('lowCount').textContent = String(low.count);
                document.getElementById('expiryCount').textContent = String(expiry.count);
                document.getElementById('totalCount').textContent = String(Number(low.count) + Number(expiry.count));

                document.getElementById('allTabCount').textContent = String(Number(low.count) + Number(expiry.count));
                document.getElementById('lowTabCount').textContent = low.count;
                document.getElementById('expiryTabCount').textContent = expiry.count;

                renderRows();

                document.getElementById('recordNote').textContent =
                    `Showing ${allAlertRows.length} combined alert records · Live database data`;

                status.textContent = 'Inventory alerts loaded successfully.';
                status.className = 'mf-status';
            } catch (error) {
                status.textContent = error.message || 'Unable to load inventory alerts.';
                status.className = 'mf-status error';
                document.getElementById('alertRows').innerHTML =
                    '<tr><td colspan="6" class="mf-empty">Could not load alerts. Please check the Laravel server and API endpoints.</td></tr>';
                document.getElementById('recordNote').textContent = 'Inventory records are currently unavailable.';
            } finally {
                table.classList.remove('mf-refreshing');
            }
        }

        document.querySelectorAll('.mf-tab').forEach(button => {
            button.addEventListener('click', () => setFilter(button.dataset.filter));
        });

        const modal = document.getElementById('thresholdModal');
        const inventorySelect = document.getElementById('thresholdInventory');
        const thresholdInput = document.getElementById('thresholdValue');
        const inventoryInfo = document.getElementById('thresholdInventoryInfo');
        const thresholdMessage = document.getElementById('thresholdMessage');
        const saveThresholdButton = document.getElementById('saveThreshold');

        let thresholdInventories = [];

        function showThresholdMessage(message, type = '') {
            thresholdMessage.textContent = message;
            thresholdMessage.className = `mf-threshold-message ${type}`;
        }

        function getSelectedInventory() {
            return thresholdInventories.find(
                item => String(item.inventory_id) === inventorySelect.value
            );
        }

        function updateSelectedInventory() {
            const item = getSelectedInventory();

            if (!item) {
                inventoryInfo.textContent = 'Please select an inventory.';
                thresholdInput.value = '';
                thresholdInput.disabled = true;
                saveThresholdButton.disabled = true;
                return;
            }

            const medicineName = item.medicine_name || `Inventory #${item.inventory_id}`;
            const details = [
                medicineName,
                item.strength,
                item.dosage_form,
                item.pack_label
            ].filter(Boolean).join(' · ');

            inventoryInfo.textContent =
                `${details} | Branch: ${item.branch_name || 'Unknown branch'}`;

            thresholdInput.value = item.low_stock_threshold;
            thresholdInput.disabled = false;
            saveThresholdButton.disabled = false;
            showThresholdMessage('');
        }

        async function loadThresholdInventories() {
            inventorySelect.disabled = true;
            thresholdInput.disabled = true;
            saveThresholdButton.disabled = true;
            inventorySelect.innerHTML = '<option value="">Loading inventories...</option>';
            inventoryInfo.textContent = 'Loading inventory details...';
            showThresholdMessage('Fetching current thresholds...');

            try {
                const response = await fetch('/api/inventory/alerts/thresholds', {
                    headers: { 'Accept': 'application/json' }
                });

                const result = await response.json();

                if (!response.ok || !result.success || !Array.isArray(result.data)) {
                    throw new Error(result.message || 'Could not load inventory thresholds.');
                }

                thresholdInventories = result.data;

                if (thresholdInventories.length === 0) {
                    inventorySelect.innerHTML = '<option value="">No inventories found</option>';
                    inventoryInfo.textContent = 'There are no listed inventories to manage.';
                    showThresholdMessage('No listed inventories are available.');
                    return;
                }

                inventorySelect.innerHTML = thresholdInventories.map(item => {
                    const name = item.medicine_name || `Inventory #${item.inventory_id}`;
                    const details = [name, item.strength, item.pack_label]
                        .filter(Boolean).join(' - ');

                    return `<option value="${escapeHtml(item.inventory_id)}">${escapeHtml(details)}</option>`;
                }).join('');

                inventorySelect.disabled = false;
                updateSelectedInventory();
                showThresholdMessage(`${thresholdInventories.length} inventories loaded.`);
            } catch (error) {
                inventorySelect.innerHTML = '<option value="">Unable to load inventories</option>';
                inventoryInfo.textContent = 'Inventory details are unavailable.';
                showThresholdMessage(error.message || 'Unable to load thresholds.', 'error');
            }
        }

        inventorySelect.addEventListener('change', updateSelectedInventory);

        saveThresholdButton.addEventListener('click', async () => {
            const item = getSelectedInventory();
            const newThreshold = Number(thresholdInput.value);

            if (!item) {
                showThresholdMessage('Please select an inventory.', 'error');
                return;
            }

            if (
                thresholdInput.value.trim() === '' ||
                !Number.isInteger(newThreshold) ||
                newThreshold < 0 ||
                newThreshold > 4294967295
            ) {
                showThresholdMessage(
                    'Enter a valid whole number between 0 and 4294967295.',
                    'error'
                );
                thresholdInput.focus();
                return;
            }

            saveThresholdButton.disabled = true;
            showThresholdMessage('Saving threshold...');

            try {
                const response = await fetch(
                    `/api/inventory/alerts/${encodeURIComponent(item.inventory_id)}/threshold`,
                    {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            low_stock_threshold: newThreshold
                        })
                    }
                );

                const result = await response.json();

                if (!response.ok || !result.success) {
                    const validationMessage = result.errors
                        ? Object.values(result.errors).flat().join(' ')
                        : result.message;

                    throw new Error(validationMessage || 'Threshold update failed.');
                }

                item.low_stock_threshold = result.data.low_stock_threshold;
                thresholdInput.value = result.data.low_stock_threshold;

                showThresholdMessage(
                    'Threshold updated successfully. Refreshing alerts...',
                    'success'
                );

                await loadAlerts();

                showThresholdMessage(
                    'Threshold saved successfully. Inventory stock was not changed.',
                    'success'
                );
            } catch (error) {
                showThresholdMessage(error.message || 'Unable to save threshold.', 'error');
            } finally {
                saveThresholdButton.disabled = false;
            }
        });

        document.getElementById('manageThresholds').addEventListener('click', () => {
            modal.classList.add('open');
            loadThresholdInventories();
            document.getElementById('closeThresholdModal').focus();
        });

        document.getElementById('closeThresholdModal').addEventListener('click', () => {
            modal.classList.remove('open');
            document.getElementById('manageThresholds').focus();
        });

        modal.addEventListener('click', event => {
            if (event.target === modal) modal.classList.remove('open');
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') modal.classList.remove('open');
        });

        loadAlerts();
    </script>
</body>
</html>