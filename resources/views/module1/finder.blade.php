<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediFind - Module 1: Multi-Medicine Availability Finder</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f7f6; color: #0f172a; margin: 0; padding: 0; }
        .container { max-width: 1180px; margin: 0 auto; padding: 0 24px 36px; max-width: 1120px; margin: 0 auto; }
        .nav { background: #ffffff; padding: 14px 20px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #e2e8f0; }
        .brand { font-size: 22px; font-weight: bold; color: #0f6b4a; }
        .card { background: #ffffff; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 20px; }
        .row { display: flex; gap: 12px; margin-bottom: 12px; align-items: flex-start; }
        .search-box { position: relative; flex: 1; }
        .search-input, input[type="number"] { padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; box-sizing: border-box; }
        .search-input { width: 100%; }
        input[type="number"] { width: 140px; }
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
            max-height: 240px;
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
        .med-type-badge {
            background: #e0f2fe;
            color: #0369a1;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }
        .selected-hint { font-size: 12px; color: #0f6b4a; margin-top: 4px; min-height: 16px; }
        button { padding: 10px 16px; border-radius: 8px; border: none; font-size: 14px; font-weight: bold; cursor: pointer; }
        .btn-secondary { background: #ffffff; color: #0f6b4a; border: 1px solid #0f6b4a; }
        .btn-primary { background: #0f6b4a; color: #ffffff; }
        .btn-remove { background: #fee2e2; color: #991b1b; }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(460px, 1fr)); gap: 16px; }
        .badge-full { display: inline-block; background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: bold; }
        .badge-partial { display: inline-block; background: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: bold; }
        .note { font-size: 13px; color: #64748b; margin-top: 10px; }
        .error-box { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        ul { margin: 6px 0 10px 20px; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/medifind.css') }}">
</head>
<body>
<style>
        * { box-sizing: border-box; }
    .site-topbar {
        background: #0f6b4a;
        color: #ffffff;
        width: 100%;
        box-shadow: 0 2px 8px rgba(15, 107, 74, 0.16);
        margin-bottom: 24px;
    }
    .site-topbar-inner { min-width: 0;
        max-width: 1180px;
        margin: 0 auto;
        padding: 14px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }
    .site-nav-links {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-left: auto;
    }
    .site-nav-links a { color: #ecfdf5; text-decoration: none; font-size: 13px; font-weight: 600; padding: 6px 2px; white-space: nowrap; }
    .site-nav-links a:hover {
        color: #ffffff;
        border-bottom-color: #a7f3d0;
    }
</style>
@include('partials.site-header')
<div class="container">
    

    <div class="card">
        <h2 style="margin-top:0;">Find All Your Medicines</h2>
        <p class="note" style="margin-top:0; margin-bottom:16px;">
            Type a medicine name (even with a minor spelling mistake) to pick the matching medicine and type, set quantities, and check availability. No substitutions are suggested.
        </p>

        @if ($errors->any())
            <div class="error-box">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="finder-form" method="POST" action="{{ route('module1.finder.search') }}" autocomplete="off">
            @csrf
            <div id="medicine-rows">
                @foreach ($items as $idx => $item)
                    @php
                        $isSearchSubmit = !empty($result) || $errors->any();
                        $selectedPackId = $isSearchSubmit ? (int)($item['medicine_pack_id'] ?? 0) : 0;
                        $matchedPack = $selectedPackId ? $packs->firstWhere('pack_id', $selectedPackId) : null;
                        $initialDisplay = $matchedPack
                            ? ($matchedPack->brand_name . ' (' . $matchedPack->generic_name . ') - ' . $matchedPack->strength . ' ' . $matchedPack->dosage_form . ' | ' . $matchedPack->pack_label)
                            : '';
                        $initialQty = $isSearchSubmit ? ($item['quantity'] ?? 0) : 0;
                    @endphp
                    <div class="row medicine-row">
                        <div class="search-box">
                            <input
                                type="text"
                                class="search-input"
                                value="{{ $initialDisplay }}"
                                placeholder="Type medicine name (e.g. Napa, Fexo, or typo like Npa)..."
                                autocomplete="off"
                                oninput="handleSearchInput(this)"
                                onfocus="handleSearchInput(this)"
                            >
                            <input type="hidden" name="items[{{ $idx }}][medicine_pack_id]" class="pack-id-input" value="{{ $selectedPackId ?: '' }}" required>
                            <div class="suggestions-panel"></div>
                            <div class="selected-hint">
                                @if ($matchedPack)
                                    Selected: {{ $matchedPack->brand_name }} · Type: {{ $matchedPack->dosage_form }} · {{ $matchedPack->pack_label }}
                                @endif
                            </div>
                        </div>
                        <input type="number" name="items[{{ $idx }}][quantity]" min="0" value="{{ $initialQty }}" placeholder="0" required>
                        <button type="button" class="btn-remove" onclick="removeRow(this)">Remove</button>
                    </div>
                @endforeach
            </div>

            <div class="row" style="margin-top:16px;">
                <button type="button" class="btn-secondary" onclick="addRow()">+ Add Another Medicine</button>
                <button type="submit" class="btn-primary">Find Pharmacies</button>
            </div>
        </form>
    </div>

    @if ($result)
        <div class="card">
            <h3 style="margin-top:0;">
                Single-Pharmacy Availability
                @if (!empty($result['search_id']))
                    <span class="note" style="font-weight:normal;">(Search #{{ $result['search_id'] }})</span>
                @endif
            </h3>
            <div class="grid-2">
                @foreach ($result['single_matches'] as $match)
                    <div class="card" style="margin-bottom:0; background:#f8fafc;">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <strong>{{ $match['branch']->pharmacy_name ? $match['branch']->pharmacy_name . ' - ' : '' }}{{ $match['branch']->branch_name }}</strong>
                            <span class="{{ $match['is_full_match'] ? 'badge-full' : 'badge-partial' }}">
                                {{ $match['is_full_match'] ? 'Full Match' : 'Partial Match' }}
                            </span>
                        </div>
                        <div class="note" style="margin-top:4px;">{{ $match['branch']->address }}</div>
                        <p style="margin:10px 0 4px;"><strong>Coverage:</strong> {{ $match['covered_count'] }} / {{ $match['total_requested'] }} items</p>
                        <p style="margin:4px 0;"><strong>Reported Total (Whole Packs):</strong> BDT {{ number_format($match['total_price'], 2) }}</p>

                        @if (count($match['covered']) > 0)
                            <div style="margin-top:8px;"><strong>Covered Items:</strong></div>
                            <ul>
                                @foreach ($match['covered'] as $c)
                                    <li>{{ $c['medicine_label'] }} - Req: {{ $c['requested_qty'] }}, Avail: {{ $c['available_qty'] }}, Packs: {{ $c['packs_needed'] }}, Subtotal: BDT {{ number_format($c['subtotal'], 2) }}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if (count($match['missing_items']) > 0)
                            <div style="margin-top:8px; color:#991b1b;"><strong>Missing / Insufficient Items:</strong></div>
                            <ul>
                                @foreach ($match['missing_items'] as $m)
                                    <li>{{ $m['medicine_label'] }} - Req: {{ $m['requested_qty'] }}, Avail: {{ $m['available_qty'] }} ({{ $m['reason'] }})</li>
                                @endforeach
                            </ul>
                        @endif

                        @if ($match['is_full_match'] && !empty($result['search_id']))
                            @include('module1.partials.pickup-button', [
                                'pickupSearchId' => $result['search_id'],
                                'pickupBranchId' => $match['branch']->branch_id,
                                'pickupLabel' => 'Request pickup from this pharmacy',
                            ])
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0;">Two-Pharmacy Combinations</h3>
            @if (count($result['two_pharmacy_combos']) === 0)
                <p class="note">At least two active pharmacy branches are needed to form two-pharmacy combinations.</p>
            @else
                <div class="grid-2">
                    @foreach ($result['two_pharmacy_combos'] as $combo)
                        <div class="card" style="margin-bottom:0; background:#f8fafc;">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <strong>{{ $combo['branch_a']->branch_name }} + {{ $combo['branch_b']->branch_name }}</strong>
                                <span class="{{ $combo['is_full_match'] ? 'badge-full' : 'badge-partial' }}">
                                    {{ $combo['is_full_match'] ? 'Full Combined Match' : 'Partial Combined Match' }}
                                </span>
                            </div>
                            <p style="margin:10px 0 4px;"><strong>Combined Coverage:</strong> {{ $combo['covered_count'] }} / {{ $combo['total_requested'] }} items</p>
                            <p style="margin:4px 0;"><strong>Combined Reported Total:</strong> BDT {{ number_format($combo['combined_total_price'], 2) }}</p>

                            @if (count($combo['covered']) > 0)
                                <div style="margin-top:8px;"><strong>Covered Allocation:</strong></div>
                                <ul>
                                    @foreach ($combo['covered'] as $c)
                                        <li>{{ $c['medicine_label'] }} (Req: {{ $c['requested_qty'] }}, Packs: {{ $c['packs_needed'] }}) &rarr; <strong>{{ $c['assigned_branch'] }}</strong> (BDT {{ number_format($c['subtotal'], 2) }})</li>
                                    @endforeach
                                </ul>
                            @endif

                            @if (count($combo['missing_items']) > 0)
                                <div style="margin-top:8px; color:#991b1b;"><strong>Still Missing:</strong></div>
                                <ul>
                                    @foreach ($combo['missing_items'] as $m)
                                        <li>{{ $m['medicine_label'] }} - Req: {{ $m['requested_qty'] }}, Combined Avail: {{ $m['combined_available_qty'] }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            @if ($combo['is_full_match'] && !empty($result['search_id']))
                                @include('module1.partials.pickup-button', [
                                    'pickupSearchId' => $result['search_id'],
                                    'pickupBranchId' => $combo['branch_a']->branch_id,
                                    'pickupLabel' => 'Request pickup at ' . $combo['branch_a']->branch_name,
                                ])
                                @include('module1.partials.pickup-button', [
                                    'pickupSearchId' => $result['search_id'],
                                    'pickupBranchId' => $combo['branch_b']->branch_id,
                                    'pickupLabel' => 'Request pickup at ' . $combo['branch_b']->branch_name,
                                ])
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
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

let rowIndex = {{ count($items) }};
const medicinesCatalog = @json($catalogPayload);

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

function getSuggestions(query) {
    const q = (query || '').trim().toLowerCase();
    if (!q) return medicinesCatalog.slice(0, 8);

    return medicinesCatalog
        .map(item => {
            const brand = (item.brand_name || '').toLowerCase();
            const generic = (item.generic_name || '').toLowerCase();
            const form = (item.dosage_form || '').toLowerCase();
            const combined = `${brand} ${generic} ${form}`.trim();

            let score = 999;
            if (brand.startsWith(q) || generic.startsWith(q)) {
                score = 0;
            } else if (brand.includes(q) || generic.includes(q) || combined.includes(q)) {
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

function handleSearchInput(inputEl) {
    const box = inputEl.closest('.search-box');
    const hiddenInput = box.querySelector('.pack-id-input');
    const panel = box.querySelector('.suggestions-panel');

    hiddenInput.value = '';
    const matches = getSuggestions(inputEl.value);

    if (matches.length === 0) {
        panel.innerHTML = `<div class="suggestion-item"><div class="med-sub">No matching medicine found. Try typing another name.</div></div>`;
        panel.style.display = 'block';
        return;
    }

    panel.innerHTML = matches.map(m => {
        const label = `${m.brand_name} (${m.generic_name}) - ${m.strength} ${m.dosage_form} | ${m.pack_label}`;
        return `
            <div class="suggestion-item" onclick="selectSuggestion(this, ${m.pack_id})" data-label="${escapeHtml(label)}" data-brand="${escapeHtml(m.brand_name)}" data-type="${escapeHtml(m.dosage_form)}" data-pack="${escapeHtml(m.pack_label)}">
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

function selectSuggestion(el, packId) {
    const box = el.closest('.search-box');
    const inputEl = box.querySelector('.search-input');
    const hiddenInput = box.querySelector('.pack-id-input');
    const panel = box.querySelector('.suggestions-panel');
    const hint = box.querySelector('.selected-hint');

    inputEl.value = el.getAttribute('data-label');
    hiddenInput.value = packId;
    panel.style.display = 'none';
    hint.textContent = `Selected: ${el.getAttribute('data-brand')} · Type: ${el.getAttribute('data-type')} · ${el.getAttribute('data-pack')}`;
}

function escapeHtml(str) {
    return String(str || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

document.addEventListener('click', function (e) {
    if (!e.target.closest('.search-box')) {
        document.querySelectorAll('.suggestions-panel').forEach(p => p.style.display = 'none');
    }
});

document.getElementById('finder-form').addEventListener('submit', function (e) {
    const rows = document.querySelectorAll('#medicine-rows .medicine-row');
    for (const row of rows) {
        const hiddenId = row.querySelector('.pack-id-input').value.trim();
        const textVal = row.querySelector('.search-input').value.trim();
        if (!hiddenId) {
            e.preventDefault();
            alert(textVal ? 'Please pick a medicine from the suggested list (including its type) before searching.' : 'Please type and select a medicine from the suggestions.');
            row.querySelector('.search-input').focus();
            return;
        }
    }
});

function addRow() {
    const container = document.getElementById('medicine-rows');
    const div = document.createElement('div');
    div.className = 'row medicine-row';
    div.innerHTML = `
        <div class="search-box">
            <input
                type="text"
                class="search-input"
                placeholder="Type medicine name (e.g. Napa, Fexo, or typo like Npa)..."
                autocomplete="off"
                oninput="handleSearchInput(this)"
                onfocus="handleSearchInput(this)"
            >
            <input type="hidden" name="items[${rowIndex}][medicine_pack_id]" class="pack-id-input" value="" required>
            <div class="suggestions-panel"></div>
            <div class="selected-hint"></div>
        </div>
        <input type="number" name="items[${rowIndex}][quantity]" min="0" value="0" placeholder="0" required>
        <button type="button" class="btn-remove" onclick="removeRow(this)">Remove</button>
    `;
    container.appendChild(div);
    rowIndex++;
}

function removeRow(btn) {
    const rows = document.querySelectorAll('#medicine-rows .medicine-row');
    if (rows.length > 1) {
        btn.parentElement.remove();
    }
}
</script>
@include('partials.site-footer')
</body>
</html>






