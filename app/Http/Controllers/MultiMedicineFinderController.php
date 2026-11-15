<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MultiMedicineFinderController extends Controller
{
    public function index()
    {
        $packs = DB::table('medicine_packs as mp')
            ->join('medicines as m', 'm.id', '=', 'mp.medicine_id')
            ->join('medicine_generics as g', 'g.id', '=', 'm.generic_id')
            ->join('manufacturers as mf', 'mf.id', '=', 'm.manufacturer_id')
            ->where('m.is_active', true)
            ->where('mp.is_active', true)
            ->select(
                'mp.id as pack_id',
                'mp.medicine_id',
                'mp.pack_quantity',
                'mp.unit_name',
                'mp.pack_label',
                'm.brand_name',
                'm.strength',
                'm.dosage_form',
                'g.name as generic_name',
                'mf.name as manufacturer_name'
            )
            ->orderBy('m.brand_name')
            ->orderBy('mp.pack_quantity')
            ->get();

        return view('module1.finder', [
            'packs' => $packs,
            'items' => old('items', [['medicine_pack_id' => $packs->first()->pack_id ?? '', 'quantity' => 10]]),
            'result' => null,
        ]);
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_pack_id' => ['required', 'integer', 'exists:medicine_packs,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $requestedMap = [];
        foreach ($validated['items'] as $row) {
            $packId = (int) $row['medicine_pack_id'];
            $qty = (int) $row['quantity'];
            $requestedMap[$packId] = ($requestedMap[$packId] ?? 0) + $qty;
        }

        $packIds = array_keys($requestedMap);

        $packDetails = DB::table('medicine_packs as mp')
            ->join('medicines as m', 'm.id', '=', 'mp.medicine_id')
            ->join('medicine_generics as g', 'g.id', '=', 'm.generic_id')
            ->join('manufacturers as mf', 'mf.id', '=', 'm.manufacturer_id')
            ->whereIn('mp.id', $packIds)
            ->select(
                'mp.id as pack_id',
                'mp.medicine_id',
                'mp.pack_quantity',
                'mp.unit_name',
                'mp.pack_label',
                'm.brand_name',
                'm.strength',
                'm.dosage_form',
                'g.name as generic_name',
                'mf.name as manufacturer_name'
            )
            ->get()
            ->keyBy('pack_id');

        $customerId = Auth::id()
            ?? DB::table('users')->where('role', 'customer')->value('id')
            ?? DB::table('users')->min('id');

        $searchId = null;
        if ($customerId) {
            $now = now();
            $searchId = DB::table('medicine_searches')->insertGetId([
                'customer_id' => $customerId,
                'status' => 'results_ready',
                'max_pharmacies' => 2,
                'submitted_at' => $now,
                'completed_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            foreach ($requestedMap as $packId => $qty) {
                $pInfo = $packDetails->get($packId);
                DB::table('medicine_search_items')->insert([
                    'medicine_search_id' => $searchId,
                    'medicine_pack_id' => $packId,
                    'entered_medicine_name' => $pInfo->brand_name ?? ('Pack #' . $packId),
                    'entered_strength' => $pInfo->strength ?? null,
                    'entered_dosage_form' => $pInfo->dosage_form ?? null,
                    'entered_pack_unit' => $pInfo->pack_label ?? null,
                    'requested_quantity' => $qty,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $branches = DB::table('pharmacy_branches as pb')
            ->leftJoin('pharmacies as p', 'p.id', '=', 'pb.pharmacy_id')
            ->where('pb.listing_status', 'active')
            ->where(function ($q) {
                $q->where('p.status', 'approved')->orWhereNull('p.id');
            })
            ->select(
                'pb.id as branch_id',
                'pb.name as branch_name',
                'pb.address',
                'pb.contact_phone',
                'p.name as pharmacy_name'
            )
            ->orderBy('pb.id')
            ->get()
            ->keyBy('branch_id');

        $stockRows = DB::table('inventories as inv')
            ->join('pharmacy_branches as pb', 'pb.id', '=', 'inv.branch_id')
            ->leftJoin('inventory_batches as ib', 'ib.inventory_id', '=', 'inv.id')
            ->where('inv.is_listed', true)
            ->where('pb.listing_status', 'active')
            ->whereIn('inv.medicine_pack_id', $packIds)
            ->groupBy(
                'inv.id',
                'inv.branch_id',
                'inv.medicine_pack_id',
                'inv.displayed_price',
                'inv.last_stock_updated_at'
            )
            ->select(
                'inv.branch_id',
                'inv.medicine_pack_id',
                'inv.displayed_price',
                'inv.last_stock_updated_at',
                DB::raw('COALESCE(SUM(ib.quantity_on_hand), 0) as total_qty_on_hand')
            )
            ->get();

        $stockByBranchPack = [];
        foreach ($stockRows as $row) {
            $stockByBranchPack[(int) $row->branch_id][(int) $row->medicine_pack_id] = $row;
        }

        $branchEvaluations = [];
        foreach ($branches as $branchId => $branch) {
            $covered = [];
            $missingOrShort = [];
            $totalPrice = 0.0;

            foreach ($requestedMap as $packId => $reqQty) {
                $pInfo = $packDetails->get($packId);
                $packSize = max(1, (int) ($pInfo->pack_quantity ?? 1));
                $packsNeeded = (int) ceil($reqQty / $packSize);
                $stock = $stockByBranchPack[$branchId][$packId] ?? null;
                $availableQty = $stock ? (int) $stock->total_qty_on_hand : 0;

                if ($stock && $availableQty >= $reqQty) {
                    $lineCost = $packsNeeded * (float) $stock->displayed_price;
                    $totalPrice += $lineCost;
                    $covered[] = [
                        'pack_id' => $packId,
                        'medicine_label' => ($pInfo->brand_name ?? '') . ' ' . ($pInfo->strength ?? '') . ' (' . ($pInfo->pack_label ?? '') . ')',
                        'requested_qty' => $reqQty,
                        'available_qty' => $availableQty,
                        'packs_needed' => $packsNeeded,
                        'unit_price' => (float) $stock->displayed_price,
                        'subtotal' => round($lineCost, 2),
                        'last_stock_updated_at' => $stock->last_stock_updated_at,
                    ];
                } else {
                    $missingOrShort[] = [
                        'pack_id' => $packId,
                        'medicine_label' => ($pInfo->brand_name ?? 'Unknown') . ' ' . ($pInfo->strength ?? '') . ' (' . ($pInfo->pack_label ?? '') . ')',
                        'requested_qty' => $reqQty,
                        'available_qty' => $availableQty,
                        'reason' => !$stock ? 'Not listed at branch' : 'Insufficient reported stock',
                    ];
                }
            }

            $branchEvaluations[$branchId] = [
                'branch' => $branch,
                'covered' => $covered,
                'missing_items' => $missingOrShort,
                'covered_count' => count($covered),
                'total_requested' => count($requestedMap),
                'is_full_match' => count($missingOrShort) === 0,
                'total_price' => round($totalPrice, 2),
            ];
        }

        $singleMatches = collect($branchEvaluations)
            ->sortByDesc('covered_count')
            ->sortBy('total_price')
            ->values()
            ->all();

        $twoPharmacyCombos = [];
        $branchIdsList = array_keys($branchEvaluations);
        $numBranches = count($branchIdsList);

        for ($i = 0; $i < $numBranches; $i++) {
            for ($j = $i + 1; $j < $numBranches; $j++) {
                $b1 = $branchEvaluations[$branchIdsList[$i]];
                $b2 = $branchEvaluations[$branchIdsList[$j]];

                $combinedCovered = [];
                $combinedMissing = [];
                $combinedTotal = 0.0;

                foreach ($requestedMap as $packId => $reqQty) {
                    $pInfo = $packDetails->get($packId);
                    $packSize = max(1, (int) ($pInfo->pack_quantity ?? 1));
                    $packsNeeded = (int) ceil($reqQty / $packSize);

                    $s1 = $stockByBranchPack[$b1['branch']->branch_id][$packId] ?? null;
                    $s2 = $stockByBranchPack[$b2['branch']->branch_id][$packId] ?? null;

                    $q1 = $s1 ? (int) $s1->total_qty_on_hand : 0;
                    $q2 = $s2 ? (int) $s2->total_qty_on_hand : 0;

                    $label1 = ($b1['branch']->pharmacy_name ? $b1['branch']->pharmacy_name . ' - ' : '') . $b1['branch']->branch_name;
                    $label2 = ($b2['branch']->pharmacy_name ? $b2['branch']->pharmacy_name . ' - ' : '') . $b2['branch']->branch_name;

                    if ($s1 && $q1 >= $reqQty && $s2 && $q2 >= $reqQty) {
                        if ((float) $s1->displayed_price <= (float) $s2->displayed_price) {
                            $cost = $packsNeeded * (float) $s1->displayed_price;
                            $combinedTotal += $cost;
                            $combinedCovered[] = [
                                'medicine_label' => ($pInfo->brand_name ?? '') . ' ' . ($pInfo->strength ?? '') . ' (' . ($pInfo->pack_label ?? '') . ')',
                                'requested_qty' => $reqQty,
                                'packs_needed' => $packsNeeded,
                                'assigned_branch' => $label1,
                                'subtotal' => round($cost, 2),
                            ];
                        } else {
                            $cost = $packsNeeded * (float) $s2->displayed_price;
                            $combinedTotal += $cost;
                            $combinedCovered[] = [
                                'medicine_label' => ($pInfo->brand_name ?? '') . ' ' . ($pInfo->strength ?? '') . ' (' . ($pInfo->pack_label ?? '') . ')',
                                'requested_qty' => $reqQty,
                                'packs_needed' => $packsNeeded,
                                'assigned_branch' => $label2,
                                'subtotal' => round($cost, 2),
                            ];
                        }
                    } elseif ($s1 && $q1 >= $reqQty) {
                        $cost = $packsNeeded * (float) $s1->displayed_price;
                        $combinedTotal += $cost;
                        $combinedCovered[] = [
                            'medicine_label' => ($pInfo->brand_name ?? '') . ' ' . ($pInfo->strength ?? '') . ' (' . ($pInfo->pack_label ?? '') . ')',
                            'requested_qty' => $reqQty,
                            'packs_needed' => $packsNeeded,
                            'assigned_branch' => $label1,
                            'subtotal' => round($cost, 2),
                        ];
                    } elseif ($s2 && $q2 >= $reqQty) {
                        $cost = $packsNeeded * (float) $s2->displayed_price;
                        $combinedTotal += $cost;
                        $combinedCovered[] = [
                            'medicine_label' => ($pInfo->brand_name ?? '') . ' ' . ($pInfo->strength ?? '') . ' (' . ($pInfo->pack_label ?? '') . ')',
                            'requested_qty' => $reqQty,
                            'packs_needed' => $packsNeeded,
                            'assigned_branch' => $label2,
                            'subtotal' => round($cost, 2),
                        ];
                    } elseif (($q1 + $q2) >= $reqQty) {
                        $take1 = ($s1 && $q1 > 0) ? min($q1, $reqQty) : 0;
                        $rem = max(0, $reqQty - $take1);
                        $take2 = ($s2 && $q2 > 0) ? min($q2, $rem) : 0;

                        $packs1 = $take1 > 0 ? (int) ceil($take1 / $packSize) : 0;
                        $packs2 = $take2 > 0 ? (int) ceil($take2 / $packSize) : 0;

                        $cost1 = $packs1 * ($s1 ? (float) $s1->displayed_price : 0.0);
                        $cost2 = $packs2 * ($s2 ? (float) $s2->displayed_price : 0.0);
                        $cost = $cost1 + $cost2;
                        $combinedTotal += $cost;

                        $combinedCovered[] = [
                            'medicine_label' => ($pInfo->brand_name ?? '') . ' ' . ($pInfo->strength ?? '') . ' (' . ($pInfo->pack_label ?? '') . ')',
                            'requested_qty' => $reqQty,
                            'packs_needed' => $packs1 + $packs2,
                            'assigned_branch' => $label1 . ' (' . $take1 . ' u, ' . $packs1 . ' pk) + ' . $label2 . ' (' . $take2 . ' u, ' . $packs2 . ' pk)',
                            'subtotal' => round($cost, 2),
                        ];
                    } else {
                        $combinedMissing[] = [
                            'medicine_label' => ($pInfo->brand_name ?? 'Unknown') . ' ' . ($pInfo->strength ?? ''),
                            'requested_qty' => $reqQty,
                            'combined_available_qty' => $q1 + $q2,
                        ];
                    }
                }

                $twoPharmacyCombos[] = [
                    'branch_a' => $b1['branch'],
                    'branch_b' => $b2['branch'],
                    'covered' => $combinedCovered,
                    'missing_items' => $combinedMissing,
                    'covered_count' => count($combinedCovered),
                    'total_requested' => count($requestedMap),
                    'is_full_match' => count($combinedMissing) === 0,
                    'combined_total_price' => round($combinedTotal, 2),
                ];
            }
        }

        usort($twoPharmacyCombos, function ($a, $b) {
            if ($a['covered_count'] !== $b['covered_count']) {
                return $b['covered_count'] <=> $a['covered_count'];
            }
            return $a['combined_total_price'] <=> $b['combined_total_price'];
        });

        $packs = DB::table('medicine_packs as mp')
            ->join('medicines as m', 'm.id', '=', 'mp.medicine_id')
            ->join('medicine_generics as g', 'g.id', '=', 'm.generic_id')
            ->join('manufacturers as mf', 'mf.id', '=', 'm.manufacturer_id')
            ->where('m.is_active', true)
            ->where('mp.is_active', true)
            ->select(
                'mp.id as pack_id',
                'mp.medicine_id',
                'mp.pack_quantity',
                'mp.unit_name',
                'mp.pack_label',
                'm.brand_name',
                'm.strength',
                'm.dosage_form',
                'g.name as generic_name',
                'mf.name as manufacturer_name'
            )
            ->orderBy('m.brand_name')
            ->orderBy('mp.pack_quantity')
            ->get();

        return view('module1.finder', [
            'packs' => $packs,
            'items' => $validated['items'],
            'result' => [
                'search_id' => $searchId,
                'total_requested' => count($requestedMap),
                'single_matches' => $singleMatches,
                'two_pharmacy_combos' => $twoPharmacyCombos,
            ],
        ]);
    }
}