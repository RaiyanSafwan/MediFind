@php
    $mfUser = auth()->user();
    $mfRole = $mfUser?->role;
    $mfRoleLabels = [
        'customer' => 'Customer',
        'pharmacy_staff' => 'MediFind Staff',
        'pharmacy_owner' => 'Pharmacist',
        'admin' => 'Admin',
    ];
    $mfDashboard = match ($mfRole) {
        'admin' => 'admin.dashboard',
        'pharmacy_owner' => 'owner.dashboard',
        'pharmacy_staff' => 'staff.dashboard',
        'customer' => 'customer.dashboard',
        default => null,
    };

    // [label, route name] pairs; links whose route does not exist are skipped.
    $mfMedicineLinks = [
        ['Find medicine in stock', 'availability.index'],
        ['Multi-medicine finder', 'module1.finder'],
        ['Compare prices', 'module2.price-comparison'],
        ['Medicine catalog', 'module3.catalog'],
    ];
    $mfPharmacyLinks = [
        ['Pharmacy directory', 'directory.index'],
        ['Pharmacy map', 'pharmacy-map'],
        ['Route & travel time', 'pharmacy-route'],
    ];
    $mfRoleLinks = match ($mfRole) {
        'customer' => [
            ['My dashboard', 'customer.dashboard'],
            ['Order from pharmacy stock', 'catalog'],
            ['My orders & pickups', 'pickups.mine'],
            ['Find medicines & request pickup', 'module1.finder'],
            ['My pickup requests', 'customer.pickup-requests.index'],
            ['Request a medicine', 'customer.availability-requests.create'],
            ['My medicine requests', 'customer.availability-requests.index'],
            ['Notifications', 'customer.notifications.index'],
        ],
        'pharmacy_staff' => [
            ['Staff dashboard', 'staff.dashboard'],
            ['Low-stock & expiry alerts, thresholds', 'inventory-alerts'],
            ['Manage inventory', 'inventory.index'],
            ['Inventory search', 'staff.inventory-search.index'],
            ['Review orders & pickups', 'pickups.staff'],
            ['Pickup requests', 'staff.pickup-requests.index'],
            ['Medicine requests', 'staff.availability-requests.index'],
            ['Address validation', 'staff.address-validation'],
            ['Notifications', 'staff.notifications.index'],
        ],
        'pharmacy_owner' => [
            ['Pharmacist dashboard', 'owner.dashboard'],
            ['My pharmacy & documents', 'pharmacy.status'],
        ],
        'admin' => [
            ['Admin dashboard', 'admin.dashboard'],
            ['Pharmacy approvals', 'admin.pharmacies.index'],
            ['Staff & assignments', 'admin.staff.index'],
            ['Stock freshness settings', 'admin.stock-freshness.edit'],
        ],
        default => [],
    };

    // For MediFind staff: the assigned branch they are currently working on.
    $mfStaffBranch = null;
    if ($mfRole === 'pharmacy_staff') {
        try {
            $mfStaffBranch = app(\App\Services\StaffBranchContext::class)->selectedBranch(request());
        } catch (\Throwable $e) {
            $mfStaffBranch = null;
        }
    }

    $mfIsActive = function (array $links): bool {
        foreach ($links as $link) {
            if (\Illuminate\Support\Facades\Route::has($link[1]) && request()->routeIs($link[1])) {
                return true;
            }
        }

        return false;
    };
@endphp

<div class="mf-site-header" role="banner" id="mf-site-header">
    <div class="mf-strip">
        <div class="mf-wrap">
            <span>Find medicines in stock at verified pharmacies across Dhaka</span>
            <span class="mf-strip-extra">
                @guest
                    Own a pharmacy?
                    @if (\Illuminate\Support\Facades\Route::has('register'))
                        <a class="mf-strip-link" href="{{ route('register') }}">List it on MediFind</a>
                    @endif
                @else
                    Signed in as {{ $mfRoleLabels[$mfRole] ?? 'User' }}
                    @if ($mfRole === 'pharmacy_staff')
                        ·
                        @if ($mfStaffBranch)
                            Working on <b>{{ $mfStaffBranch->pharmacy_name }} · {{ $mfStaffBranch->name }}</b>
                        @else
                            No branch assigned
                        @endif
                        @if (\Illuminate\Support\Facades\Route::has('staff.dashboard'))
                            <a class="mf-strip-link" href="{{ route('staff.dashboard') }}">Switch</a>
                        @endif
                    @endif
                @endguest
            </span>
        </div>
    </div>

    <div class="mf-wrap mf-bar">
        <a class="mf-logo" href="{{ \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/') }}" aria-label="MediFind home">
            <span class="mf-logo-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M10 4h4v6h6v4h-6v6h-4v-6H4v-4h6z" fill="#ffffff"/></svg>
            </span>
            <span class="mf-logo-text">Medi<span>Find</span></span>
        </a>

        <button type="button" class="mf-burger" aria-label="Open menu"
                onclick="document.getElementById('mf-site-header').classList.toggle('is-open')">☰</button>

        <div class="mf-nav" role="navigation" aria-label="Main">
            <a class="mf-link {{ request()->routeIs('home') ? 'is-active' : '' }}"
               href="{{ \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/') }}">Home</a>

            <details class="mf-menu">
                <summary class="mf-link {{ $mfIsActive($mfMedicineLinks) ? 'is-active' : '' }}">Medicines ▾</summary>
                <div class="mf-menu-panel">
                    @foreach ($mfMedicineLinks as [$label, $name])
                        @if (\Illuminate\Support\Facades\Route::has($name))
                            <a class="mf-menu-item" href="{{ route($name) }}">{{ $label }}</a>
                        @endif
                    @endforeach
                </div>
            </details>

            <details class="mf-menu">
                <summary class="mf-link {{ $mfIsActive($mfPharmacyLinks) ? 'is-active' : '' }}">Pharmacies ▾</summary>
                <div class="mf-menu-panel">
                    @foreach ($mfPharmacyLinks as [$label, $name])
                        @if (\Illuminate\Support\Facades\Route::has($name))
                            <a class="mf-menu-item" href="{{ route($name) }}">{{ $label }}</a>
                        @endif
                    @endforeach
                </div>
            </details>

            @if (count($mfRoleLinks))
                <details class="mf-menu">
                    <summary class="mf-link {{ $mfIsActive($mfRoleLinks) ? 'is-active' : '' }}">
                        {{ $mfRole === 'customer' ? 'My MediFind' : 'Workspace' }} ▾
                    </summary>
                    <div class="mf-menu-panel">
                        <span class="mf-menu-label">{{ $mfRoleLabels[$mfRole] ?? '' }}</span>
                        @foreach ($mfRoleLinks as [$label, $name])
                            @if (\Illuminate\Support\Facades\Route::has($name))
                                <a class="mf-menu-item" href="{{ route($name) }}">{{ $label }}</a>
                            @endif
                        @endforeach
                    </div>
                </details>
            @endif
        </div>

        <div class="mf-actions">
            @guest
                @if (\Illuminate\Support\Facades\Route::has('login'))
                    <a class="mf-btn mf-btn-ghost" href="{{ route('login') }}">Log in</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('customer.register'))
                    <a class="mf-btn mf-btn-solid" href="{{ route('customer.register') }}">Sign up</a>
                @endif
            @else
                <details class="mf-menu mf-menu-right">
                    <summary class="mf-link mf-user">
                        <span class="mf-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($mfUser->name ?? 'U', 0, 1)) }}</span>
                        <span>{{ \Illuminate\Support\Str::limit($mfUser->name ?? 'Account', 18) }}</span>
                    </summary>
                    <div class="mf-menu-panel">
                        <span class="mf-menu-label">
                            {{ $mfUser->email }}
                            <span class="mf-role">{{ $mfRoleLabels[$mfRole] ?? 'User' }}</span>
                        </span>
                        @if ($mfDashboard && \Illuminate\Support\Facades\Route::has($mfDashboard))
                            <a class="mf-menu-item" href="{{ route($mfDashboard) }}">My dashboard</a>
                        @endif
                        @if ($mfUser instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $mfUser->hasVerifiedEmail() && \Illuminate\Support\Facades\Route::has('verification.notice'))
                            <a class="mf-menu-item" href="{{ route('verification.notice') }}">Verify my email</a>
                        @endif
                        <div class="mf-menu-sep"></div>
                        <form method="POST" action="{{ route('logout') }}" style="margin:0">
                            @csrf
                            <button type="submit" class="mf-menu-item">Log out</button>
                        </form>
                    </div>
                </details>
            @endguest
        </div>
    </div>
</div>

<script>
    (function () {
        // Close any open header menu when clicking elsewhere on the page.
        document.addEventListener('click', function (event) {
            document.querySelectorAll('#mf-site-header details.mf-menu[open]').forEach(function (menu) {
                if (!menu.contains(event.target)) {
                    menu.removeAttribute('open');
                }
            });
        });
    })();
</script>
