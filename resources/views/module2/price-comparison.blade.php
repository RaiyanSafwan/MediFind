<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediFind - Module 2: Medicine Price & Availability Comparison</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; color: #0f172a; margin: 0; padding: 0; }
        .container { max-width: 1180px; margin: 0 auto; padding: 0 24px 36px; max-width: 1140px; margin: 0 auto; }
        .nav { background: #ffffff; padding: 14px 20px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #e2e8f0; gap: 12px; flex-wrap: wrap; }
        .brand { font-size: 22px; font-weight: bold; color: #0f6b4a; }
        .nav-links a { margin-left: 14px; text-decoration: none; color: #0f6b4a; font-weight: bold; font-size: 14px; }
        .card { background: #ffffff; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 20px; }
        .filter-row { display: flex; gap: 12px; align-items: flex-start; flex-wrap: wrap; }
        .search-box { position: relative; flex: 1; min-width: 300px; }
        .search-input, select { padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; box-sizing: border-box; }
        .search-input { width: 100%; }
        select { min-width: 190px; }
        .suggestions-panel {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #ffffff;
            border: 1px solid #0f6b4a;
            border-radius: 8px;
            margin-top: 4px;
            max-height: 250px;
            overflow-y: auto;
            z-index: 30;
            box-shadow: 0 8px 20px rgba(23, 32, 51, 0.12);
        }
        .suggestion-item {
            padding: 10px 12px;
            cursor: pointer;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .suggestion-item:last-child { border-bottom: none; }
        .suggestion-item:hover { background: #f0fdfa; }
        .med-title { font-weight: bold; color: #172033; font-size: 14px; }
        .med-sub { font-size: 12px; color: #64748b; margin-top: 2px; }
        .med-type-badge { background: #e0f2fe; color: #0369a1; padding: 3px 8px; border-radius: 999px; font-size: 12px; font-weight: bold; white-space: nowrap; }
        button { padding: 10px 16px; border-radius: 8px; border: none; font-size: 14px; font-weight: bold; cursor: pointer; }
        .btn-primary { background: #0f6b4a; color: #ffffff; }
        .note { font-size: 13px; color: #64748b; margin-top: 8px; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px; margin-bottom: 16px; }
        .stat-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px; }
        .stat-label { font-size: 12px; color: #64748b; }
        .stat-value { font-size: 18px; font-weight: bold; color: #172033; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #e2e8f0; font-size: 14px; vertical-align: top; }
        th { background: #f8fafc; color: #334155; font-size: 13px; }
        .badge-avail { display: inline-block; background: #dcfce7; color: #166534; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: bold; }
        .badge-out { display: inline-block; background: #fee2e2; color: #991b1b; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: bold; }
        .badge-best { display: inline-block; background: #dbeafe; color: #1d4ed8; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: bold; margin-left: 6px; }
        .pack-pill { display: inline-block; background: #f1f5f9; color: #0f172a; padding: 5px 10px; border-radius: 8px; text-decoration: none; font-size: 12px; margin-right: 6px; margin-top: 6px; border: 1px solid #cbd5e1; }
        .pack-pill:hover { border-color: #0f6b4a; color: #0f6b4a; }
    </style>
</head>
<body>
<style>
    .site-topbar {
        background: #0f6b4a;
        color: #ffffff;
        width: 100%;
        box-shadow: 0 2px 8px rgba(15, 107, 74, 0.16);
        margin-bottom: 24px;
    }
    .site-topbar-inner {
        max-width: 1180px;
        margin: 0 auto;
        padding: 14px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
    }
    .site-nav-links {
        display: flex;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
        margin-left: auto;
    }
    .site-nav-links a {
        color: #ecfdf5;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        padding: 6px 2px;
        border-bottom: 2px solid transparent;
    }
    .site-nav-links a:hover {
        color: #ffffff;
        border-bottom-color: #a7f3d0;
    }
</style>
<header class="site-topbar">
    <div class="site-topbar-inner">
        @include('partials.brand-logo')
        <nav class="site-nav-links" aria-label="Primary Navigation">
            <a href="{{ route('module1.finder') }}">Medicine Finder</a>
            <a href="{{ route('module2.price-comparison') }}">Comparison</a>
            <a href="{{ route('module3.catalog') }}">Medicine Catalog</a>
            <a href="{{ route('directory.index') }}">Pharmacies</a>
            <a href="{{ route('availability.index') }}">Availability</a>
            <a href="{{ route('pharmacy-map') }}">Map</a>
            <a href="{{ route('pharmacy-route') }}">Route</a>
        </nav>
    </div>
</header>
<div class="container">
    

    <div class="card">
        <h2 style="margin-top:0;">Compare Medicine Prices & Availability Across Pharmacies</h2>
        <p class="note" style="margin-top:0; margin-bottom:16px;">
            Select an exact medicine variant and pack unit to compare reported stock, pack price, last stock update time, and pharmacy branch details. Different pack sizes are shown separately and never treated as identical prices.
        </p>

        @php
            $matchedPack = $selectedPack;
            $initialText = $matchedPack
                ? ($matchedPack->brand_name . ' (' . $matchedPack->generic_name . ') - ' . $matchedPack->strength . ' ' . $matchedPack->dosage_form . ' | ' . $matchedPack->pack_label)
                : '';
        @endphp

        <form id="compare-form" method="GET" action="{{ route('module2.price-comparison') }}" autocomplete="off">
            <div class="filter-row">
                <div class="search-box">
                    <input
                        type="text"
                        id="pack-search-input"
                        class="search-input"
                        value="{{ $initialText }}"
                        placeholder="Type medicine brand/generic name (or typo like Npa, Sclo) to pick exact pack..."
                        oninput="handlePackSearch()"
                        onfocus="handlePackSearch()"
                    >
                    <input type="hidden" name="medicine_pack_id" id="medicine-pack-id" value="{{ $selectedPackId ?? '' }}">
                    <div id="pack-suggestions" class="suggestions-panel"></div>
                </div>

                <select name="sort" aria-label="Sort comparison results">
                    <option value="price_asc" {{ $sortBy === 'price_asc' ? 'selected' : '' }}>Sort: Lowest Pack Price</option>
                    <option value="price_desc" {{ $sortBy === 'price_desc' ? 'selected' : '' }}>Sort: Highest Pack Price</option>
                    <option value="stock_desc" {{ $sortBy === 'stock_desc' ? 'selected' : '' }}>Sort: Highest Stock</option>
                    <option value="updated_desc" {{ $sortBy === 'updated_desc' ? 'selected' : '' }}>Sort: Most Recently Updated</option>
                </select>

                <button type="submit" class="btn-primary">Compare Prices</button>
            </div>
        </form>
    </div>

    @if ($selectedPack && $summary)
        <div class="card">
            <h3 style="margin-top:0;">
                {{ $selectedPack->brand_name }} ({{ $selectedPack->generic_name }})
                <span class="med-type-badge" style="margin-left:8px;">{{ $selectedPack->dosage_form }}</span>
            </h3>
            <div class="note" style="margin-top:0;">
                <strong>Variant:</strong> {{ $selectedPack->strength }} ·
                <strong>Exact Pack Unit:</strong> {{ $selectedPack->pack_label }} ({{ $selectedPack->pack_quantity }} {{ $selectedPack->unit_name }}) ·
                <strong>Manufacturer:</strong> {{ $selectedPack->manufacturer_name }}
            </div>

            @if ($otherPacksSameMedicine->count() > 0)
                <div style="margin-top:12px;">
                    <span class="note"><strong>Other pack sizes for this same medicine (compared separately):</strong></span><br>
                    @foreach ($otherPacksSameMedicine as $other)
                        <a class="pack-pill" href="{{ route('module2.price-comparison', ['medicine_pack_id' => $other->pack_id, 'sort' => $sortBy]) }}">
                            {{ $other->pack_label }} ({{ $other->strength }})
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="summary-grid">
            <div class="stat-box">
                <div class="stat-label">Available Branches</div>
                <div class="stat-value">{{ $summary['available_branches'] }} / {{ $summary['total_branches'] }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Lowest Pack Price ({{ $selectedPack->pack_label }})</div>
                <div class="stat-value">
                    {{ !is_null($summary['lowest_price']) ? 'BDT ' . number_format($summary['lowest_price'], 2) : 'N/A' }}
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Highest Pack Price ({{ $selectedPack->pack_label }})</div>
                <div class="stat-value">
                    {{ !is_null($summary['highest_price']) ? 'BDT ' . number_format($summary['highest_price'], 2) : 'N/A' }}
                </div>
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0;">Branch-by-Branch Comparison ({{ $selectedPack->pack_label }})</h3>
            <table>
                <thead>
                    <tr>
                        <th>Pharmacy & Branch</th>
                        <th>Address & Contact</th>
                        <th>Availability</th>
                        <th>Available Qty</th>
                        <th>Pack Price ({{ $selectedPack->pack_label }})</th>
                        <th>Last Stock Update</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($comparisons as $row)
                        <tr>
                            <td>
                                <strong>{{ $row['pharmacy_name'] ? $row['pharmacy_name'] . ' - ' : '' }}{{ $row['branch_name'] }}</strong>
                                @if ($row['is_available'] && !is_null($summary['lowest_price']) && (float) $row['pack_price'] === (float) $summary['lowest_price'])
                                    <span class="badge-best">Lowest Price</span>
                                @endif
                            </td>
                            <td>
                                <div>{{ $row['address'] ?: 'Address not published' }}</div>
                                @if ($row['contact_phone'])
                                    <div class="note" style="margin-top:2px;">Phone: {{ $row['contact_phone'] }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="{{ $row['is_available'] ? 'badge-avail' : 'badge-out' }}">
                                    {{ $row['is_available'] ? 'In Stock' : 'Out of Stock / Unlisted' }}
                                </span>
                            </td>
                            <td>{{ $row['available_qty'] }} units</td>
                            <td>
                                @if (!is_null($row['pack_price']))
                                    <strong>BDT {{ number_format($row['pack_price'], 2) }}</strong>
                                    @if (!is_null($row['unit_price']))
                                        <div class="note" style="margin-top:2px;">~BDT {{ number_format($row['unit_price'], 2) }} / {{ $selectedPack->unit_name }}</div>
                                    @endif
                                @else
                                    <span class="note">Not listed</span>
                                @endif
                            </td>
                            <td>
                                {{ $row['last_stock_updated_at'] ? \Carbon\Carbon::parse($row['last_stock_updated_at'])->format('d M Y, h:i A') : 'Not recorded' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="note">No active pharmacy branches found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @elseif ($selectedPackId)
        <div class="card">
            <p class="note" style="margin:0;">Selected medicine pack was not found. Please pick a valid medicine pack from suggestions.</p>
        </div>
    @endif
</div>

@php
    $catalogPayload = $packs->map(fn ($p) => [
        'pack_id' => $p->pack_id,
        'brand_name' => $p->brand_name,
        'generic_name' => $p->generic_name,
        'strength' => $p->strength,
        'dosage_form' => $p->dosage_form,
        'pack_label' => $p->pack_label,
        'manufacturer_name' => $p->manufacturer_name,
    ])->values();
@endphp
<script>
if ('scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
}
window.scrollTo(0, 0);

(function resetOnBrowserReload() {
    const navEntries = performance.getEntriesByType ? performance.getEntriesByType('navigation') : [];
    const isReload = (navEntries.length > 0 && navEntries[0].type === 'reload')
        || (performance.navigation && performance.navigation.type === 1);

    if (isReload && window.location.search) {
        window.location.replace(window.location.pathname);
    }
})();

const packCatalog = @json($catalogPayload);

function editDistance(a, b) {
    a = a.toLowerCase();
    b = b.toLowerCase();
    const dp = Array.from({ length: a.length + 1 }, () => Array(b.length + 1).fill(0));
    for (let i = 0; i <= a.length; i++) dp[i][0] = i;
    for (let j = 0; j <= b.length; j++) dp[0][j] = j;
    for (let i = 1; i <= a.length; i++) {
        for (let j = 1; j <= b.length; j++) {
            const cost = a[i - 1] === b[j - 1] ? 0 : 1;
            dp[i][j] = Math.min(dp[i - 1][j] + 1, dp[i][j - 1] + 1, dp[i - 1][j - 1] + cost);
        }
    }
    return dp[a.length][b.length];
}

function getPackSuggestions(query) {
    const q = (query || '').trim().toLowerCase();
    if (!q) return packCatalog.slice(0, 8);

    return packCatalog
        .map(item => {
            const brand = (item.brand_name || '').toLowerCase();
            const generic = (item.generic_name || '').toLowerCase();
            const form = (item.dosage_form || '').toLowerCase();
            const pack = (item.pack_label || '').toLowerCase();
            const combined = `${brand} ${generic} ${form} ${pack}`;

            let score = 999;
            if (brand.startsWith(q) || generic.startsWith(q)) {
                score = 0;
            } else if (combined.includes(q)) {
                score = 1;
            } else {
                const distBrand = editDistance(q, brand.slice(0, Math.max(q.length, brand.length)));
                const distGeneric = editDistance(q, generic.slice(0, Math.max(q.length, generic.length)));
                const minDist = Math.min(distBrand, distGeneric);
                if (minDist <= Math.max(2, Math.floor(q.length / 2))) {
                    score = 2 + minDist;
                }
            }
            return { item, score };
        })
        .filter(x => x.score < 999)
        .sort((a, b) => a.score - b.score)
        .slice(0, 8)
        .map(x => x.item);
}

function handlePackSearch() {
    const inputEl = document.getElementById('pack-search-input');
    const hiddenEl = document.getElementById('medicine-pack-id');
    const panel = document.getElementById('pack-suggestions');

    hiddenEl.value = '';
    const matches = getPackSuggestions(inputEl.value);

    if (matches.length === 0) {
        panel.innerHTML = `<div class="suggestion-item"><div class="med-sub">No matching medicine pack found.</div></div>`;
        panel.style.display = 'block';
        return;
    }

    panel.innerHTML = matches.map(m => {
        const label = `${m.brand_name} (${m.generic_name}) - ${m.strength} ${m.dosage_form} | ${m.pack_label}`;
        return `
            <div class="suggestion-item" onclick="choosePack(${m.pack_id}, '${escapeJs(label)}')">
                <div>
                    <div class="med-title">${escapeHtml(m.brand_name)} <span style="font-weight:normal; color:#475569;">(${escapeHtml(m.generic_name)})</span></div>
                    <div class="med-sub">${escapeHtml(m.strength)} · ${escapeHtml(m.pack_label)} · ${escapeHtml(m.manufacturer_name)}</div>
                </div>
                <span class="med-type-badge">${escapeHtml(m.dosage_form)}</span>
            </div>
        `;
    }).join('');
    panel.style.display = 'block';
}

function choosePack(packId, label) {
    document.getElementById('pack-search-input').value = label;
    document.getElementById('medicine-pack-id').value = packId;
    document.getElementById('pack-suggestions').style.display = 'none';
}

function escapeHtml(str) {
    return String(str || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function escapeJs(str) {
    return String(str || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
}

document.addEventListener('click', function (e) {
    if (!e.target.closest('.search-box')) {
        document.getElementById('pack-suggestions').style.display = 'none';
    }
});

document.getElementById('compare-form').addEventListener('submit', function (e) {
    const packId = document.getElementById('medicine-pack-id').value.trim();
    if (!packId) {
        e.preventDefault();
        alert('Please type and pick a medicine pack from the suggestions list first.');
        document.getElementById('pack-search-input').focus();
    }
});
</script>
</body>
</html>



