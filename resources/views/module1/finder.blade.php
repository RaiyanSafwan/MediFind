<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediFind — Module 1: Multi-Medicine Availability Finder</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f8fa; color: #172033; margin: 0; padding: 24px; }
        .container { max-width: 1120px; margin: 0 auto; }
        .nav { background: #ffffff; padding: 14px 20px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #e2e8f0; }
        .brand { font-size: 22px; font-weight: bold; color: #087f8c; }
        .card { background: #ffffff; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 20px; }
        .row { display: flex; gap: 12px; margin-bottom: 12px; align-items: center; }
        select, input[type="number"] { padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; }
        select { flex: 1; }
        input[type="number"] { width: 140px; }
        button { padding: 10px 16px; border-radius: 8px; border: none; font-size: 14px; font-weight: bold; cursor: pointer; }
        .btn-secondary { background: #ffffff; color: #087f8c; border: 1px solid #087f8c; }
        .btn-primary { background: #087f8c; color: #ffffff; }
        .btn-remove { background: #fee2e2; color: #991b1b; }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(460px, 1fr)); gap: 16px; }
        .badge-full { display: inline-block; background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: bold; }
        .badge-partial { display: inline-block; background: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: bold; }
        .note { font-size: 13px; color: #64748b; margin-top: 10px; }
        .error-box { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        ul { margin: 6px 0 10px 20px; }
    </style>
</head>
<body>
<div class="container">
    <div class="nav">
        <div class="brand">+MediFind</div>
        <div>Module 1 — Multi-Medicine Availability Finder (Raiyan · 23101545)</div>
    </div>

    <div class="card">
        <h2 style="margin-top:0;">Find All Your Medicines</h2>
        <p class="note" style="margin-top:0; margin-bottom:16px;">
            Enter exact medicine variants/packs and required quantities. Results show single-pharmacy and two-pharmacy coverage, missing items, and reported totals. No substitutions are suggested.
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

        <form method="POST" action="{{ route('module1.finder.search') }}">
            @csrf
            <div id="medicine-rows">
                @foreach ($items as $idx => $item)
                    <div class="row medicine-row">
                        <select name="items[{{ $idx }}][medicine_pack_id]" required>
                            @foreach ($packs as $pack)
                                <option value="{{ $pack->pack_id }}" {{ (int)($item['medicine_pack_id'] ?? 0) === (int)$pack->pack_id ? 'selected' : '' }}>
                                    {{ $pack->brand_name }} ({{ $pack->generic_name }}) — {{ $pack->strength }} {{ $pack->dosage_form }} | {{ $pack->pack_label }} ({{ $pack->manufacturer_name }})
                                </option>
                            @endforeach
                        </select>
                        <input type="number" name="items[{{ $idx }}][quantity]" min="1" value="{{ $item['quantity'] ?? 10 }}" placeholder="Qty" required>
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
                            <strong>{{ $match['branch']->pharmacy_name ? $match['branch']->pharmacy_name . ' — ' : '' }}{{ $match['branch']->branch_name }}</strong>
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
                                    <li>{{ $c['medicine_label'] }} — Req: {{ $c['requested_qty'] }}, Avail: {{ $c['available_qty'] }}, Packs: {{ $c['packs_needed'] }}, Subtotal: BDT {{ number_format($c['subtotal'], 2) }}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if (count($match['missing_items']) > 0)
                            <div style="margin-top:8px; color:#991b1b;"><strong>Missing / Insufficient Items:</strong></div>
                            <ul>
                                @foreach ($match['missing_items'] as $m)
                                    <li>{{ $m['medicine_label'] }} — Req: {{ $m['requested_qty'] }}, Avail: {{ $m['available_qty'] }} ({{ $m['reason'] }})</li>
                                @endforeach
                            </ul>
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
                                        <li>{{ $m['medicine_label'] }} — Req: {{ $m['requested_qty'] }}, Combined Avail: {{ $m['combined_available_qty'] }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>

<script>
let rowIndex = {{ count($items) }};
const packOptionsHtml = `@foreach ($packs as $pack)<option value="{{ $pack->pack_id }}">{{ e($pack->brand_name . ' (' . $pack->generic_name . ') — ' . $pack->strength . ' ' . $pack->dosage_form . ' | ' . $pack->pack_label . ' (' . $pack->manufacturer_name . ')') }}</option>@endforeach`;

function addRow() {
    const container = document.getElementById('medicine-rows');
    const div = document.createElement('div');
    div.className = 'row medicine-row';
    div.innerHTML = `
        <select name="items[${rowIndex}][medicine_pack_id]" required>${packOptionsHtml}</select>
        <input type="number" name="items[${rowIndex}][quantity]" min="1" value="10" placeholder="Qty" required>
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
</body>
</html>