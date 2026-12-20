@extends('layouts.site')

@section('title', ($role ?? 'Dashboard') . ' Dashboard | MediFind')

@php
    $mfUser = auth()->user();
    $mfIsAdmin = $mfUser?->role === 'admin';
    $mfCounts = ['pending' => null, 'approved' => null, 'branches' => null];
    $mfPharmacy = null;

    try {
        if ($mfIsAdmin) {
            $mfCounts['pending'] = \Illuminate\Support\Facades\DB::table('pharmacies')->where('status', 'pending')->count();
            $mfCounts['approved'] = \Illuminate\Support\Facades\DB::table('pharmacies')->where('status', 'approved')->count();
            $mfCounts['branches'] = \Illuminate\Support\Facades\DB::table('pharmacy_branches')->where('listing_status', 'active')->count();
        } else {
            $mfPharmacy = $mfUser?->pharmacy;
        }
    } catch (\Throwable $e) {
        // Dashboard still loads if a count is not available.
    }

    $mfTiles = $mfIsAdmin
        ? [
            ['🏥', 'Pharmacy approvals', 'Review new pharmacy applications and their licenses.', 'admin.pharmacies.index'],
            ['⏱️', 'Stock freshness settings', 'Choose when stock counts as confirmed for customers.', 'admin.stock-freshness.edit'],
            ['🔔', 'Inventory alerts', 'Low stock and near-expiry medicines across branches.', 'inventory-alerts'],
            ['📒', 'Pharmacy directory', 'See every published branch as customers see it.', 'directory.index'],
            ['💊', 'Medicine availability', 'Search stock with freshness and opening filters.', 'availability.index'],
            ['📍', 'Pharmacy map', 'Check branch locations and verification status.', 'pharmacy-map'],
        ]
        : [
            ['🏪', $mfPharmacy ? 'My pharmacy' : 'Register your pharmacy', $mfPharmacy ? 'See your application status and shop details.' : 'Add your shop details and license documents.', $mfPharmacy ? 'pharmacy.status' : 'pharmacy.create'],
            ['📦', 'Manage inventory', 'Add medicines, update prices and stock.', 'inventory.index'],
            ['🛍️', 'Review orders & pickups', 'Accept and confirm customer pickup requests.', 'pickups.staff'],
            ['🔔', 'Inventory alerts', 'Low stock and near-expiry medicines.', 'inventory-alerts'],
            ['📒', 'Pharmacy directory', 'See how your branch appears to customers.', 'directory.index'],
            ['📍', 'Pharmacy map', 'Check your branch location on the map.', 'pharmacy-map'],
        ];
@endphp

@section('content')
<div class="mf-page">
    <div class="mf-card" style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap">
        <div>
            <span class="mf-kicker">{{ $role ?? 'Dashboard' }}</span>
            <h1 class="mf-h1">Welcome, {{ $mfUser?->name }}</h1>
            <p class="mf-lead" style="margin:0">
                @if ($mfIsAdmin)
                    Manage pharmacies and platform settings from one place.
                @else
                    Manage your pharmacy, stock and customer pickups.
                @endif
            </p>
        </div>
        @if (!$mfIsAdmin && $mfPharmacy)
            <span class="mf-pill {{ $mfPharmacy->status === 'approved' ? '' : 'mf-pill-amber' }}">
                {{ $mfPharmacy->name }} · {{ ucfirst($mfPharmacy->status) }}
            </span>
        @endif
    </div>

    @if (session('status'))
        <div class="mf-alert mf-alert-ok" style="margin-top:16px" role="status">{{ session('status') }}</div>
    @endif

    @if ($mfIsAdmin)
        <div class="mf-grid mf-grid-3" style="margin-top:18px">
            <div class="mf-card"><span class="mf-muted">Pending applications</span><div style="font-size:30px;font-weight:800">{{ $mfCounts['pending'] ?? '–' }}</div></div>
            <div class="mf-card"><span class="mf-muted">Approved pharmacies</span><div style="font-size:30px;font-weight:800">{{ $mfCounts['approved'] ?? '–' }}</div></div>
            <div class="mf-card"><span class="mf-muted">Active branches</span><div style="font-size:30px;font-weight:800">{{ $mfCounts['branches'] ?? '–' }}</div></div>
        </div>
    @endif

    <h2 class="mf-h2" style="margin-top:28px">Quick actions</h2>
    <div class="mf-grid mf-grid-3" style="margin-top:12px">
        @foreach ($mfTiles as [$icon, $title, $text, $name])
            @if (\Illuminate\Support\Facades\Route::has($name))
                <a class="mf-tile" href="{{ route($name) }}">
                    <span class="mf-tile-icon">{{ $icon }}</span>
                    <span class="mf-tile-title">{{ $title }}</span>
                    <span class="mf-tile-text">{{ $text }}</span>
                </a>
            @endif
        @endforeach
    </div>
</div>
@endsection
