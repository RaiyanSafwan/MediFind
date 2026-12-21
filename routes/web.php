<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MultiMedicineFinderController;
use App\Http\Controllers\MedicinePriceComparisonController;
use App\Http\Controllers\PharmacyAddressValidationController;
use App\Http\Controllers\MedicineCatalogController;
use App\Http\Controllers\PharmacyDirectoryController;
use App\Http\Controllers\MedicineAvailabilityController;
use App\Http\Controllers\StockFreshnessSettingsController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PickupReviewController;
use App\Http\Controllers\Admin\PharmacyReviewController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\EmailVerificationController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Home (public landing page)
Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Password Reset (by email) and Email Verification
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/forgot-password', [
        PasswordResetController::class,
        'request'
    ])->name('password.request');

    Route::post('/forgot-password', [
        PasswordResetController::class,
        'email'
    ])->middleware('throttle:6,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [
        PasswordResetController::class,
        'edit'
    ])->name('password.reset');

    Route::post('/reset-password', [
        PasswordResetController::class,
        'update'
    ])->middleware('throttle:10,1')
        ->name('password.update');
});

// The emailed link is signed, so it also works when opened on another device.
Route::get('/email/verify/{id}/{hash}', [
    EmailVerificationController::class,
    'verify'
])->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::middleware('auth')->group(function () {

    Route::get('/email/verify', [
        EmailVerificationController::class,
        'notice'
    ])->name('verification.notice');

    Route::post('/email/verification-notification', [
        EmailVerificationController::class,
        'send'
    ])->middleware('throttle:6,1')
        ->name('verification.send');
});

// Module 1 - Multi-Medicine Finder
Route::get('/module1/finder', [
    MultiMedicineFinderController::class,
    'index'
])->name('module1.finder');

Route::post('/module1/finder', [
    MultiMedicineFinderController::class,
    'search'
])->name('module1.finder.search');

// Module 2 - Medicine Price & Availability Comparison
Route::get('/module2/price-comparison', [
    MedicinePriceComparisonController::class,
    'index'
])->name('module2.price-comparison');

// Module 3 - Medicine Catalog
Route::get('/module3/catalog', [
    MedicineCatalogController::class,
    'index'
])->name('module3.catalog');

// Pharmacy Map and Route
// Location features need a signed-in account.
Route::get('/pharmacies/route', function () {
    return view('pharmacy-route-demo');
})->middleware('auth')->name('pharmacy-route');

Route::get('/pharmacies/map', function () {
    return view('pharmacy-map');
})->middleware('auth')->name('pharmacy-map');

// Pharmacy Directory
Route::get('/pharmacies', [
    PharmacyDirectoryController::class,
    'index'
])->name('directory.index');

Route::get('/pharmacies/{branch}', [
    PharmacyDirectoryController::class,
    'show'
])->whereNumber('branch')->name('directory.show');

Route::get('/medicines/availability', [
    MedicineAvailabilityController::class,
    'index'
])->name('availability.index');

/*
|--------------------------------------------------------------------------
| Pharmacy Address Validation
|--------------------------------------------------------------------------
*/

Route::get('/staff/address-validation', [
    PharmacyAddressValidationController::class,
    'index',
])->middleware(['auth', 'role:pharmacy_staff'])
    ->name('staff.address-validation');

Route::post('/staff/address-validation/lookup', [
    PharmacyAddressValidationController::class,
    'lookup',
])->middleware(['auth', 'role:pharmacy_staff', 'throttle:6,1'])
    ->name('staff.address-validation.lookup');

Route::post('/staff/address-validation/save', [
    PharmacyAddressValidationController::class,
    'save',
])->middleware(['auth', 'role:pharmacy_staff', 'throttle:20,1'])
    ->name('staff.address-validation.save');

/*
|--------------------------------------------------------------------------
| Inventory Alerts
|--------------------------------------------------------------------------
*/

Route::get('/inventory-alerts', function (\Illuminate\Http\Request $request, \App\Services\StaffBranchContext $context) {
    return view('inventory-alerts', [
        'assignedBranches' => $context->assignedBranches($request->user()),
        'selectedBranch' => $context->selectedBranch($request),
    ]);
})->middleware(['auth', 'role:pharmacy_staff'])
    ->name('inventory-alerts');

// Alert data for the staff member's selected branch (session-authenticated).
Route::middleware(['auth', 'role:pharmacy_staff'])
    ->prefix('staff/alerts')
    ->group(function () {

        Route::get('/low-stock', [
            \App\Http\Controllers\Staff\InventoryAlertDataController::class,
            'lowStock'
        ])->name('staff.alerts.low-stock');

        Route::get('/near-expiry', [
            \App\Http\Controllers\Staff\InventoryAlertDataController::class,
            'nearExpiry'
        ])->name('staff.alerts.near-expiry');

        Route::get('/thresholds', [
            \App\Http\Controllers\Staff\InventoryAlertDataController::class,
            'thresholds'
        ])->name('staff.alerts.thresholds');

        Route::patch('/{inventoryId}/threshold', [
            \App\Http\Controllers\Staff\InventoryAlertDataController::class,
            'updateThreshold'
        ])->whereNumber('inventoryId')
            ->name('staff.alerts.threshold');
    });

// Switch the assigned pharmacy branch a staff member is working on.
Route::post('/staff/branch', [
    \App\Http\Controllers\Staff\StaffDashboardController::class,
    'selectBranch'
])->middleware(['auth', 'role:pharmacy_staff'])
    ->name('staff.branch.select');

/*
|--------------------------------------------------------------------------
| Existing Customer Dashboard and Availability Requests
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified.account', 'role:customer'])->group(function () {

    Route::get('/customer/dashboard', [
        \App\Http\Controllers\CustomerDashboardController::class,
        'index'
    ])->name('customer.dashboard');

    Route::get('/customer/availability-requests/create', [
        \App\Http\Controllers\CustomerDashboardController::class,
        'createAvailabilityRequest'
    ])->name('customer.availability-requests.create');

    Route::post('/customer/availability-requests', [
        \App\Http\Controllers\CustomerDashboardController::class,
        'storeAvailabilityRequest'
    ])->middleware('throttle:10,1')
        ->name('customer.availability-requests.store');

    Route::get('/customer/availability-requests', [
        \App\Http\Controllers\CustomerDashboardController::class,
        'myAvailabilityRequests'
    ])->name('customer.availability-requests.index');

    // Existing Customer Pickup Requests
    Route::get('/customer/pickup-requests/create', [
        \App\Http\Controllers\CustomerPickupRequestController::class,
        'create'
    ])->name('customer.pickup-requests.create');

    Route::post('/customer/pickup-requests', [
        \App\Http\Controllers\CustomerPickupRequestController::class,
        'store'
    ])->middleware('throttle:10,1')
        ->name('customer.pickup-requests.store');

    Route::get('/customer/pickup-requests', [
        \App\Http\Controllers\CustomerPickupRequestController::class,
        'index'
    ])->name('customer.pickup-requests.index');

    // Customer Notifications
    Route::get('/customer/notifications', [
        \App\Http\Controllers\CustomerDashboardController::class,
        'notificationsIndex'
    ])->name('customer.notifications.index');

    Route::post('/customer/notifications/{id}/read', [
        \App\Http\Controllers\CustomerDashboardController::class,
        'markNotificationRead'
    ])->whereNumber('id')
        ->middleware('throttle:30,1')
        ->name('customer.notifications.read');
});

/*
|--------------------------------------------------------------------------
| Existing Staff Dashboard and Requests
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pharmacy_staff'])->group(function () {

    Route::get('/staff/dashboard', [
        \App\Http\Controllers\Staff\StaffDashboardController::class,
        'index'
    ])->name('staff.dashboard');

    Route::get('/staff/inventory-search', [
        \App\Http\Controllers\Staff\InventorySearchController::class,
        'index'
    ])->name('staff.inventory-search.index');

    Route::get('/staff/availability-requests', [
        \App\Http\Controllers\Staff\AvailabilityRequestController::class,
        'index'
    ])->name('staff.availability-requests.index');

    Route::post('/staff/availability-requests/{id}/match', [
        \App\Http\Controllers\Staff\AvailabilityRequestController::class,
        'match'
    ])->whereNumber('id')
        ->middleware('throttle:20,1')
        ->name('staff.availability-requests.match');

    Route::get('/staff/notifications', [
        \App\Http\Controllers\Staff\StaffNotificationController::class,
        'index'
    ])->name('staff.notifications.index');

    Route::post('/staff/notifications/{id}/read', [
        \App\Http\Controllers\Staff\StaffNotificationController::class,
        'markAsRead'
    ])->whereNumber('id')
        ->name('staff.notifications.read');
});

// Existing Staff Pickup Request Management
Route::middleware(['auth', 'role:pharmacy_staff'])->group(function () {

    Route::get('/staff/pickup-requests', [
        \App\Http\Controllers\Staff\PickupRequestController::class,
        'index'
    ])->name('staff.pickup-requests.index');

    Route::get('/staff/pickup-requests/{id}', [
        \App\Http\Controllers\Staff\PickupRequestController::class,
        'show'
    ])->whereNumber('id')
        ->name('staff.pickup-requests.show');

    Route::post('/staff/pickup-requests/{id}/status', [
        \App\Http\Controllers\Staff\PickupRequestController::class,
        'update'
    ])->whereNumber('id')
        ->middleware('throttle:20,1')
        ->name('staff.pickup-requests.update');
});

/*
|--------------------------------------------------------------------------
| Protected Dashboard Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::middleware('role:admin')
        ->get('/admin/dashboard', function () {
            return view('dashboard', ['role' => 'Admin']);
        })->name('admin.dashboard');

    Route::middleware('role:pharmacy_owner')
        ->get('/owner/dashboard', function () {
            return view('dashboard', ['role' => 'Pharmacy Owner']);
        })->name('owner.dashboard');
});

/*
|--------------------------------------------------------------------------
| Stock Freshness Settings
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/stock-freshness', [
            StockFreshnessSettingsController::class,
            'edit'
        ])->name('admin.stock-freshness.edit');

        Route::put('/stock-freshness', [
            StockFreshnessSettingsController::class,
            'update'
        ])->name('admin.stock-freshness.update');
    });

Route::get('/favicon.ico', function () {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><rect width="32" height="32" rx="8" fill="#0f6b4a"/><path fill="#ffffff" d="M14 8h4v6h6v4h-6v6h-4v-6H8v-4h6z"/></svg>';

    return response($svg, 200, [
        'Content-Type' => 'image/svg+xml'
    ]);
});

/*
|--------------------------------------------------------------------------
| Module 1 - Customer and Pharmacy Owner Registration
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/register', [
        AuthController::class,
        'showRegister'
    ])->name('register');

    Route::post('/register', [
        AuthController::class,
        'register'
    ])->middleware('throttle:10,1')
        ->name('register.store');

    Route::view('/register/customer', 'auth.customer')
        ->name('customer.register');

    Route::post('/register/customer', [
        AuthController::class,
        'register'
    ])->middleware('throttle:10,1')
        ->name('customer.store');
});

/*
|--------------------------------------------------------------------------
| Module 1 - Pharmacy Registration and Application Status
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified.account', 'role:pharmacy_owner'])
    ->group(function () {

        Route::get('/owner/pharmacy/register', [
            PharmacyController::class,
            'create'
        ])->name('pharmacy.create');

        Route::post('/owner/pharmacy/register', [
            PharmacyController::class,
            'store'
        ])->name('pharmacy.store');

        Route::get('/owner/pharmacy/status', [
            PharmacyController::class,
            'status'
        ])->name('pharmacy.status');
    });

// Protected pharmacy license documents
Route::middleware(['auth', 'role:admin,pharmacy_owner'])
    ->get('/pharmacy-documents/{pharmacy}/{type}', [
        PharmacyController::class,
        'document'
    ])->whereNumber('pharmacy')
        ->name('pharmacy.document');

/*
|--------------------------------------------------------------------------
| Module 1 - Admin Pharmacy Approval
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/pharmacies', [
        PharmacyReviewController::class,
        'index'
    ])->name('admin.pharmacies.index');

    Route::get('/admin/pharmacies/{pharmacy}', [
        PharmacyReviewController::class,
        'show'
    ])->whereNumber('pharmacy')
        ->name('admin.pharmacies.show');

    Route::post('/admin/pharmacies/{pharmacy}/approve', [
        PharmacyReviewController::class,
        'approve'
    ])->whereNumber('pharmacy')
        ->name('admin.pharmacies.approve');

    Route::post('/admin/pharmacies/{pharmacy}/reject', [
        PharmacyReviewController::class,
        'reject'
    ])->whereNumber('pharmacy')
        ->name('admin.pharmacies.reject');
});

/*
|--------------------------------------------------------------------------
| Module 3 - Medicine Inventory Management
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:pharmacy_staff'
])->group(function () {

    Route::get('/staff/medicine-inventory', [
        InventoryController::class,
        'index'
    ])->name('inventory.index');

    Route::post('/staff/medicine-inventory', [
        InventoryController::class,
        'store'
    ])->name('inventory.store');

    Route::get('/staff/medicine-inventory/{id}/edit', [
        InventoryController::class,
        'edit'
    ])->whereNumber('id')
        ->name('inventory.edit');

    Route::match(
        ['put', 'delete'],
        '/staff/medicine-inventory/{id}',
        [InventoryController::class, 'save']
    )->whereNumber('id')
        ->name('inventory.change');
});

/*
|--------------------------------------------------------------------------
| Module 2 - Pharmacy Pickup Review and Confirmation
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:pharmacy_staff'
])->group(function () {

    Route::get('/staff/inventory-pickups', [
        PickupReviewController::class,
        'index'
    ])->name('pickups.staff');

    Route::post('/staff/inventory-pickups/{id}/review', [
        PickupReviewController::class,
        'review'
    ])->whereNumber('id')
        ->name('pickups.review');

    Route::post('/staff/inventory-pickups/{id}/confirm', [
        PickupReviewController::class,
        'confirm'
    ])->whereNumber('id')
        ->name('pickups.confirm');
});

/*
|--------------------------------------------------------------------------
| Customer Medicine Catalog, Pickup History and Resend Consent
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified.account', 'role:customer'])->group(function () {

    Route::get('/customer/inventory-catalog', [
        InventoryController::class,
        'catalog'
    ])->name('catalog');

    Route::post('/customer/inventory-catalog/{id}/pickup', [
        InventoryController::class,
        'submit'
    ])->whereNumber('id')
        ->name('catalog.submit');

    Route::get('/customer/inventory-pickups', [
        PickupReviewController::class,
        'mine'
    ])->name('pickups.mine');

    Route::put('/customer/inventory-pickups/consent', [
        PickupReviewController::class,
        'consent'
    ])->name('pickups.consent');
});

/*
|--------------------------------------------------------------------------
| Admin: MediFind Staff Accounts and Branch Assignments
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/staff')
    ->group(function () {

        Route::get('/', [
            \App\Http\Controllers\Admin\StaffAccountController::class,
            'index'
        ])->name('admin.staff.index');

        Route::post('/', [
            \App\Http\Controllers\Admin\StaffAccountController::class,
            'store'
        ])->name('admin.staff.store');

        Route::put('/{user}/branches', [
            \App\Http\Controllers\Admin\StaffAccountController::class,
            'assign'
        ])->whereNumber('user')
            ->name('admin.staff.assign');

        Route::patch('/{user}/status', [
            \App\Http\Controllers\Admin\StaffAccountController::class,
            'toggle'
        ])->whereNumber('user')
            ->name('admin.staff.toggle');
    });
