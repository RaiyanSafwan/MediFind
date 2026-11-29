<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Alerts | MediFind</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;650;700;750;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --mf-teal: #087f8c;
            --mf-teal-dark: #066873;
            --mf-ink: #0f172a;
            --mf-text: #334155;
            --mf-muted: #64748b;
            --mf-line: #e2e8f0;
            --mf-bg: #f5f8fa;
            --mf-white: #ffffff;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--mf-bg);
            color: var(--mf-ink);
            font-family: Inter, Arial, sans-serif;
            font-size: 14px;
        }

        button, input { font: inherit; }

        .mf-navbar {
            height: 80px;
            background: #fff;
            border-bottom: 1px solid var(--mf-line);
        }

        .mf-navbar-inner {
            max-width: 1200px;
            height: 100%;
            margin: 0 auto;
            padding: 0 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .mf-brand {
            color: var(--mf-teal);
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.6px;
            text-decoration: none;
            white-space: nowrap;
        }

        .mf-nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .mf-nav-links a {
            color: var(--mf-text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
        }

        .mf-nav-links a.active {
            color: var(--mf-teal);
            font-weight: 700;
        }

        .mf-nav-links a:hover { color: var(--mf-teal); }

        .mf-user-avatar {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e6f4f4;
            color: var(--mf-teal);
            font-size: 12px;
            font-weight: 700;
        }

        .mf-container {
            width: min(1200px, calc(100% - 48px));
            margin: 0 auto;
            padding: 24px 0 42px;
        }

        .mf-page-header {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .mf-page-title {
            margin: 0 0 6px;
            color: var(--mf-ink);
            font-size: 28px;
            line-height: 1.2;
            font-weight: 750;
            letter-spacing: -.55px;
        }

        .mf-page-subtitle {
            margin: 0;
            color: var(--mf-muted);
            font-size: 14px;
        }

        .mf-outline-button {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 17px;
            border: 1px solid var(--mf-teal);
            border-radius: 8px;
            background: #fff;
            color: var(--mf-teal);
            font-weight: 650;
            cursor: pointer;
            white-space: nowrap;
        }

        .mf-outline-button:hover {
            background: #eaf6f7;
            border-color: var(--mf-teal-dark);
            color: var(--mf-teal-dark);
        }

        .mf-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 20px;
        }

        .mf-summary-card {
            min-height: 88px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 15px;
            background: #fff;
            border: 1px solid var(--mf-line);
            border-radius: 10px;
        }

        .mf-summary-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            font-size: 21px;
            font-weight: 700;
        }

        .mf-summary-icon.low { background: #fef3c7; color: #b45309; }
        .mf-summary-icon.expiry { background: #fee2e2; color: #b91c1c; }
        .mf-summary-icon.total { background: #e6f4f4; color: var(--mf-teal); }

        .mf-summary-number {
            color: var(--mf-ink);
            font-size: 25px;
            line-height: 1.1;
            font-weight: 750;
            font-variant-numeric: tabular-nums;
        }

        .mf-summary-label {
            margin-top: 5px;
            color: var(--mf-muted);
            font-size: 13px;
        }

        .mf-tabs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }

        .mf-tab {
            min-height: 36px;
            padding: 0 15px;
            border: 1px solid var(--mf-line);
            border-radius: 6px;
            background: #fff;
            color: var(--mf-text);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .mf-tab:hover { border-color: var(--mf-teal); }

        .mf-tab.active {
            border-color: var(--mf-teal);
            background: var(--mf-teal);
            color: #fff;
        }

        .mf-tab-count {
            margin-left: 4px;
            opacity: .85;
            font-variant-numeric: tabular-nums;
        }

        .mf-table-wrap {
            overflow-x: auto;
            border-radius: 7px;
        }

        .mf-alert-table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
            background: #fff;
        }

        .mf-alert-table thead { background: #f1f5f9; }

        .mf-alert-table th {
            height: 42px;
            padding: 0 16px;
            color: var(--mf-muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .045em;
            text-align: left;
            white-space: nowrap;
        }

        .mf-alert-table td {
            height: 47px;
            padding: 8px 16px;
            border-bottom: 1px solid var(--mf-line);
            color: var(--mf-text);
            font-size: 13px;
            white-space: nowrap;
        }

        .mf-alert-table tbody tr:last-child td { border-bottom: 0; }

        .mf-medicine-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 230px;
        }

        .mf-medicine-avatar {
            width: 28px;
            height: 28px;
            flex: 0 0 28px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #e6f4f4;
            color: var(--mf-teal);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .mf-medicine-name {
            color: var(--mf-ink);
            font-weight: 650;
        }

        .mf-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 86px;
            min-height: 25px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .mf-badge.low { background: #fef3c7; color: #92400e; }
        .mf-badge.expiry { background: #fee2e2; color: #991b1b; }
        .mf-badge.both { background: #fce7f3; color: #9d174d; }

        .mf-empty {
            padding: 34px 16px !important;
            color: var(--mf-muted) !important;
            text-align: center;
        }

        .mf-loading {
            padding: 22px 16px !important;
            color: var(--mf-muted) !important;
            text-align: center;
        }

        .mf-note {
            min-height: 43px;
            margin-top: 17px;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            gap: 9px;
            border-radius: 7px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 13px;
        }

        .mf-footnote {
            margin-top: 18px;
            color: #94a3b8;
            font-size: 11px;
        }

        .mf-status {
            min-height: 18px;
            margin-top: 8px;
            color: var(--mf-muted);
            font-size: 12px;
        }

        .mf-status.error { color: #b91c1c; }

        .mf-refreshing { opacity: .65; pointer-events: none; }

        .mf-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 20;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, .42);
        }

        .mf-modal-backdrop.open { display: flex; }

        .mf-modal {
            width: min(440px, 100%);
            padding: 22px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 18px 50px rgba(15, 23, 42, .18);
        }

        .mf-modal h2 {
            margin: 0 0 10px;
            color: var(--mf-ink);
            font-size: 18px;
        }

        .mf-modal p {
            margin: 0 0 18px;
            color: var(--mf-muted);
            line-height: 1.6;
        }

        .mf-modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .mf-threshold-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin: 16px 0;
        }

        .mf-threshold-field label {
            color: var(--mf-ink);
            font-size: 13px;
            font-weight: 600;
        }

        .mf-threshold-field select,
        .mf-threshold-field input {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid var(--mf-line);
            border-radius: 7px;
            background: #fff;
            color: var(--mf-ink);
            font: inherit;
        }

        .mf-threshold-info {
            padding: 12px;
            border-radius: 8px;
            background: var(--mf-bg);
            color: var(--mf-muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .mf-threshold-save {
            min-height: 40px;
            padding: 9px 17px;
            border: 0;
            border-radius: 7px;
            background: var(--mf-teal);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }

        .mf-threshold-save:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .mf-threshold-message {
            min-height: 20px;
            margin-top: 12px;
            font-size: 13px;
            color: var(--mf-muted);
        }

        .mf-threshold-message.error { color: #b91c1c; }
        .mf-threshold-message.success { color: #087F8C; }

        [hidden] { display: none !important; }

        @media (max-width: 760px) {
            .mf-navbar { height: auto; }
            .mf-navbar-inner {
                min-height: 72px;
                padding: 14px 0;
                flex-wrap: wrap;
                gap: 14px;
            }
            .mf-nav-links {
                order: 3;
                width: 100%;
                justify-content: space-between;
                gap: 12px;
                overflow-x: auto;
            }
            .mf-container { width: min(100% - 28px, 1200px); }
            .mf-summary-grid { grid-template-columns: 1fr; }
            .mf-summary-card { min-height: 78px; }
            .mf-page-header { align-items: flex-start; flex-direction: column; }
        }

        @media (max-width: 420px) {
            .mf-nav-links { gap: 16px; justify-content: flex-start; }
            .mf-page-title { font-size: 25px; }
            .mf-outline-button { width: 100%; }
        }
    </style>
</head>
<body>

    <nav class="mf-navbar">
        <div class="mf-navbar-inner mf-container" style="padding-top:0;padding-bottom:0">
            <a class="mf-brand" href="/module1/finder">✚ MediFind</a>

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
                <span aria-hidden="true">⚙</span>
                Manage Thresholds
            </button>
        </header>

        <section class="mf-summary-grid" aria-label="Alert summary">
            <article class="mf-summary-card">
                <div class="mf-summary-icon low" aria-hidden="true">⚠</div>
                <div>
                    <div class="mf-summary-number" id="lowCount">—</div>
                    <div class="mf-summary-label">Low-stock medicines</div>
                </div>
            </article>

            <article class="mf-summary-card">
                <div class="mf-summary-icon expiry" aria-hidden="true">◷</div>
                <div>
                    <div class="mf-summary-number" id="expiryCount">—</div>
                    <div class="mf-summary-label">Near-expiry batches</div>
                </div>
            </article>

            <article class="mf-summary-card">
                <div class="mf-summary-icon total" aria-hidden="true">▤</div>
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
            <span aria-hidden="true">ⓘ</span>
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
                                    ${strength ? `<span style="display:block;color:#64748b;font-size:11px;margin-top:2px">${strength}</span>` : ''}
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
