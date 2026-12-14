<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediFind - Module 3: Medicine Catalog & RxNorm Lookup</title>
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
        select { min-width: 180px; }
        button { padding: 10px 16px; border-radius: 8px; border: none; font-size: 14px; font-weight: bold; cursor: pointer; }
        .btn-primary { background: #0f6b4a; color: #ffffff; }
        .btn-secondary { background: #f1f5f9; color: #0f172a; border: 1px solid #cbd5e1; text-decoration: none; display: inline-block; padding: 8px 12px; border-radius: 8px; font-size: 13px; font-weight: bold; }
        .note { font-size: 13px; color: #64748b; margin-top: 6px; }
        .badge-form { display: inline-block; background: #e0f2fe; color: #0369a1; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: bold; }
        .badge-match { display: inline-block; background: #f0fdf4; color: #166534; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: bold; border: 1px solid #bbf7d0; }
        .badge-typo { display: inline-block; background: #fef3c7; color: #92400e; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: bold; border: 1px solid #fde68a; }
        .badge-rxnorm { display: inline-block; background: #ede9fe; color: #5b21b6; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: bold; }
        .alert-typo { background: #fffbeb; border: 1px solid #fcd34d; color: #92400e; padding: 12px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 14px; }
        .alert-disclaimer { background: #f8fafc; border-left: 4px solid #7c3aed; padding: 10px 14px; border-radius: 6px; font-size: 13px; color: #334155; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #e2e8f0; font-size: 14px; vertical-align: top; }
        th { background: #f8fafc; color: #334155; font-size: 13px; }
        .pack-chip { display: inline-block; background: #f1f5f9; border: 1px solid #cbd5e1; padding: 4px 9px; border-radius: 6px; font-size: 12px; margin: 2px 4px 2px 0; text-decoration: none; color: #0f172a; }
        .pack-chip:hover { border-color: #0f6b4a; color: #0f6b4a; }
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
            max-height: 260px;
            overflow-y: auto;
            z-index: 30;
            box-shadow: 0 8px 20px rgba(23, 32, 51, 0.12);
        }
        .suggestion-item { padding: 10px 12px; cursor: pointer; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
        .suggestion-item:last-child { border-bottom: none; }
        .suggestion-item:hover { background: #f0fdfa; }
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
        <h2 style="margin-top:0;">Local Medicine Catalog Search & Intelligent Suggestions</h2>
        <p class="note" style="margin-top:0; margin-bottom:16px;">
            Search the local Bangladesh medicine catalog by brand or generic name (including minor spelling typos like <em>Npa</em>, <em>Sclo</em>, or <em>Paracetmol</em>). Distinct strengths, dosage forms, and manufacturers are listed separately without automatic substitution.
        </p>

        <form id="catalog-search-form" method="GET" action="{{ route('module3.catalog') }}" autocomplete="off">
            <div class="filter-row">
                <div class="search-box">
                    <input
                        type="text"
                        id="catalog-query-input"
                        name="q"
                        class="search-input"
                        value="{{ $query }}"
                        placeholder="Search brand or generic name (e.g., Napa, Paracetamol, Seclo, Omeprazole)..."
                        oninput="renderLiveSuggestions()"
                        onfocus="renderLiveSuggestions()"
                    >
                    <div id="live-suggestions" class="suggestions-panel"></div>
                </div>

                <select name="dosage_form" aria-label="Filter by dosage form">
                    <option value="all" {{ $dosageForm === 'all' ? 'selected' : '' }}>All Dosage Forms</option>
                    @foreach ($dosageForms as $form)
                        <option value="{{ $form }}" {{ strcasecmp($dosageForm, $form) === 0 ? 'selected' : '' }}>
                            {{ $form }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn-primary">Search Catalog</button>
            </div>
        </form>
    </div>

    @if ($selectedMedicine)
        <div class="card" style="border-left: 4px solid #0f6b4a;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
                <div>
                    <h3 style="margin:0;">
                        {{ $selectedMedicine->brand_name }}
                        <span style="font-weight:normal; color:#475569;">({{ $selectedMedicine->generic_name }})</span>
                        <span class="badge-form" style="margin-left:8px;">{{ $selectedMedicine->dosage_form }}</span>
                    </h3>
                    <div class="note" style="margin-top:6px;">
                        <strong>Exact Strength:</strong> {{ $selectedMedicine->strength }} ·
                        <strong>Dosage Form:</strong> {{ $selectedMedicine->dosage_form }} ·
                        <strong>Manufacturer:</strong> {{ $selectedMedicine->manufacturer_name }}
                    </div>
                </div>
                <a class="btn-secondary" href="{{ route('module3.catalog', ['q' => $query, 'dosage_form' => $dosageForm]) }}">Close Variant Details</a>
            </div>

            <div style="margin-top:14px;">
                <strong>Available Pack Sizes in Local Catalog (click any pack to compare branch prices in Module 2):</strong>
                <div style="margin-top:6px;">
                    @forelse ($selectedMedicine->packs as $pack)
                        <a class="pack-chip" href="{{ route('module2.price-comparison', ['medicine_pack_id' => $pack->id]) }}">
                            {{ $pack->pack_label }} ({{ $pack->pack_quantity }} {{ $pack->unit_name }}) â†’ Compare Prices
                        </a>
                    @empty
                        <span class="note">No active pack configurations listed for this variant.</span>
                    @endforelse
                </div>
            </div>

            @if ($relatedVariantsSameGeneric->count() > 0)
                <div style="margin-top:14px; padding-top:12px; border-top:1px solid #e2e8f0;">
                    <span class="note"><strong>Other distinct variants sharing generic "{{ $selectedMedicine->generic_name }}" (shown separately - not auto-substituted):</strong></span>
                    <div style="margin-top:6px;">
                        @foreach ($relatedVariantsSameGeneric as $rel)
                            <a class="pack-chip" href="{{ route('module3.catalog', ['q' => $query, 'dosage_form' => $dosageForm, 'medicine_id' => $rel->medicine_id]) }}">
                                {{ $rel->brand_name }} - {{ $rel->strength }} {{ $rel->dosage_form }} ({{ $rel->manufacturer_name }})
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif

    <div class="card">
        <h3 style="margin-top:0;">
            Local Catalog Results
            <span class="note" style="font-weight:normal; margin-left:8px;">({{ $searchResult['matches']->count() }} variant(s) found)</span>
        </h3>

        @if ($searchResult['has_typo_fallback'])
            <div class="alert-typo">
                No exact match was found for <strong>"{{ $searchResult['query'] }}"</strong>. Showing closest local catalog suggestions below - please select the intended variant manually (no automatic substitution is applied).
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Brand Name</th>
                    <th>Generic Name</th>
                    <th>Strength & Dosage Form</th>
                    <th>Manufacturer</th>
                    <th>Local Pack Units</th>
                    <th>Match / Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($searchResult['matches'] as $row)
                    @php
                        $med = $row['medicine'];
                        $isTypoSuggestion = $row['score'] >= 10;
                    @endphp
                    <tr>
                        <td><strong>{{ $med->brand_name }}</strong></td>
                        <td>{{ $med->generic_name }}</td>
                        <td>
                            <strong>{{ $med->strength }}</strong> ·
                            <span class="badge-form">{{ $med->dosage_form }}</span>
                        </td>
                        <td>{{ $med->manufacturer_name }}</td>
                        <td>
                            @forelse ($med->packs as $pack)
                                <span class="pack-chip" style="cursor:default;">{{ $pack->pack_label }}</span>
                            @empty
                                <span class="note">-</span>
                            @endforelse
                        </td>
                        <td>
                            <div style="margin-bottom:6px;">
                                <span class="{{ $isTypoSuggestion ? 'badge-typo' : 'badge-match' }}">
                                    {{ $row['match_type'] }}
                                </span>
                            </div>
                            <a class="btn-secondary" href="{{ route('module3.catalog', ['q' => $query, 'dosage_form' => $dosageForm, 'medicine_id' => $med->medicine_id]) }}">
                                View Variant
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="note">
                            No local catalog medicines matched "{{ $query }}". Try checking the spelling or reviewing external RxNorm terminology below.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($rxNormResult['queried'])
        <div class="card">
            <h3 style="margin-top:0;">
                External RxNorm Terminology Lookup
                <span class="badge-rxnorm" style="margin-left:8px;">Source: NLM RxNorm API</span>
            </h3>
            <div class="alert-disclaimer">
                <strong>Source Notice ({{ $rxNormContext ?? 'RxNorm Lookup' }}):</strong> Results below come from the external <strong>U.S. National Library of Medicine (RxNorm)</strong> terminology service for reference lookup of <em>"{{ $rxNormTerm }}"</em>. RxNorm is <strong>not</strong> a complete Bangladesh drug catalog and must <strong>not</strong> be treated as approved clinical or pharmacy substitution.
            </div>

            @if(($rxNormResult['status'] ?? '') === 'found' && !empty($rxNormResult['concepts']))
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>RxCUI</th>
                                <th>Active Ingredient(s)</th>
                                <th>Strength</th>
                                <th>Dosage Form / Pack</th>
                                <th>Reference Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rxNormResult['concepts'] as $concept)
                                <tr>
                                    <td>{{ $concept['rxcui'] }}</td>
                                    <td><strong>{{ $concept['ingredients'] }}</strong></td>
                                    <td>{{ $concept['strength'] }}</td>
                                    <td><span class="badge">{{ $concept['dosage_form'] }}</span></td>
                                    <td class="muted">{{ $concept['reference_name'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @elseif(!empty($rxNormResult['message']))
                <p class="muted" style="margin: 0;">{{ $rxNormResult['message'] }}</p>
            @endif
        </div>
    @endif
</div>

@php
    $variantPayload = $allVariants->map(fn ($v) => [
        'medicine_id' => $v->medicine_id,
        'brand_name' => $v->brand_name,
        'generic_name' => $v->generic_name,
        'strength' => $v->strength,
        'dosage_form' => $v->dosage_form,
        'manufacturer_name' => $v->manufacturer_name,
    ])->values();
@endphp
<script>
if ('scrollRestoration' in history) {
    history.scrollRestoration = 'manual';
}
window.scrollTo(0, 0);

(function resetCatalogOnReload() {
    const navEntries = performance.getEntriesByType ? performance.getEntriesByType('navigation') : [];
    const isReload = (navEntries.length > 0 && navEntries[0].type === 'reload')
        || (performance.navigation && performance.navigation.type === 1);

    if (isReload && window.location.search) {
        window.location.replace(window.location.pathname);
    }
})();
const localCatalogVariants = @json($variantPayload);

function levenshteinDist(a, b) {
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

function renderLiveSuggestions() {
    const input = document.getElementById('catalog-query-input');
    const panel = document.getElementById('live-suggestions');
    const q = (input.value || '').trim().toLowerCase();

    if (!q) {
        panel.style.display = 'none';
        return;
    }

    const matches = localCatalogVariants
        .map(v => {
            const brand = (v.brand_name || '').toLowerCase();
            const generic = (v.generic_name || '').toLowerCase();
            let score = 999;
            let tag = '';

            if (brand.startsWith(q) || generic.startsWith(q)) {
                score = 0;
                tag = 'Prefix Match';
            } else if (brand.includes(q) || generic.includes(q)) {
                score = 1;
                tag = 'Partial Match';
            } else {
                const dBrand = levenshteinDist(q, brand.slice(0, Math.max(q.length, brand.length)));
                const dGen = levenshteinDist(q, generic.slice(0, Math.max(q.length, generic.length)));
                const minD = Math.min(dBrand, dGen);
                if (minD <= Math.max(2, Math.floor(q.length / 2))) {
                    score = 2 + minD;
                    tag = 'Typo Suggestion';
                }
            }
            return { v, score, tag };
        })
        .filter(x => x.score < 999)
        .sort((a, b) => a.score - b.score)
        .slice(0, 7);

    if (matches.length === 0) {
        panel.innerHTML = `<div class="suggestion-item"><span class="note">No local catalog suggestion - press "Search Catalog" to check external RxNorm terminology.</span></div>`;
        panel.style.display = 'block';
        return;
    }

    panel.innerHTML = matches.map(({ v, tag }) => `
        <div class="suggestion-item" onclick="selectCatalogSuggestion('${escapeJs(v.brand_name)}')">
            <div>
                <strong>${escapeHtml(v.brand_name)}</strong> <span style="color:#475569;">(${escapeHtml(v.generic_name)})</span>
                <div class="note" style="margin-top:2px;">${escapeHtml(v.strength)} · ${escapeHtml(v.dosage_form)} · ${escapeHtml(v.manufacturer_name)}</div>
            </div>
            <span class="badge-form">${escapeHtml(tag)}</span>
        </div>
    `).join('');
    panel.style.display = 'block';
}

function selectCatalogSuggestion(brandName) {
    document.getElementById('catalog-query-input').value = brandName;
    document.getElementById('live-suggestions').style.display = 'none';
    document.getElementById('catalog-search-form').submit();
}

function escapeHtml(str) {
    return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function escapeJs(str) {
    return String(str || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
}

document.addEventListener('click', function (e) {
    if (!e.target.closest('.search-box')) {
        document.getElementById('live-suggestions').style.display = 'none';
    }
});
</script>
</body>
</html>



