<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pharmacy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PharmacyReviewController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $filters = $request->validate([
            'status' => [
                'nullable',
                Rule::in(['pending', 'approved', 'rejected']),
            ],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $status = $filters['status'] ?? 'pending';
        $search = trim($filters['search'] ?? '');

        $pharmacies = Pharmacy::query()
            ->with('owner')
            ->whereNotNull('submitted_at')
            ->where('status', $status)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('area', 'like', "%{$search}%")
                        ->orWhere(
                            'drug_license_number',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhereHas('owner', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('submitted_at')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'pending' => Pharmacy::whereNotNull('submitted_at')
                ->where('status', 'pending')->count(),

            'approved' => Pharmacy::whereNotNull('submitted_at')
                ->where('status', 'approved')->count(),

            'rejected' => Pharmacy::whereNotNull('submitted_at')
                ->where('status', 'rejected')->count(),
        ];

        return view('admin.pharmacies.index', compact(
            'pharmacies',
            'status',
            'search',
            'counts'
        ));
    }

    public function show(Request $request, Pharmacy $pharmacy)
    {
        abort_unless($request->user()?->isAdmin(), 403);
        abort_unless($pharmacy->submitted_at, 404);

        $pharmacy->load(['owner', 'reviewer']);

        return view('admin.pharmacies.show', compact('pharmacy'));
    }

    public function approve(Request $request, Pharmacy $pharmacy)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        DB::transaction(function () use ($request, $pharmacy) {
            $application = Pharmacy::query()
                ->lockForUpdate()
                ->findOrFail($pharmacy->id);

            abort_unless($application->submitted_at, 404);

            if ($application->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'This application has already been reviewed.',
                ]);
            }

            if (
                !$application->drug_license_expiry ||
                $application->drug_license_expiry->startOfDay()->lt(today())
            ) {
                throw ValidationException::withMessages([
                    'status' => 'A valid drug license is required for approval.',
                ]);
            }

            $now = now();

            $application->status = 'approved';
            $application->reviewed_by = $request->user()->id;
            $application->reviewed_at = $now;
            $application->approved_by = $request->user()->id;
            $application->approved_at = $now;
            $application->rejection_reason = null;

            $application->save();

            if (!$application->branches()->exists()) {
                $application->branches()->create([
                    'name' => $application->name,
                    'address' => $application->address . ', '
                        . $application->area . ', '
                        . $application->city,
                    'contact_phone' => $application->contact_phone,
                    'contact_email' => $application->contact_email,
                    'listing_status' => 'active',
                ]);
            }
        });

        return redirect()
            ->route('admin.pharmacies.index', ['status' => 'approved'])
            ->with('success', 'Pharmacy approved successfully.');
    }

    public function reject(Request $request, Pharmacy $pharmacy)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $data = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($request, $pharmacy, $data) {
            $application = Pharmacy::query()
                ->lockForUpdate()
                ->findOrFail($pharmacy->id);

            abort_unless($application->submitted_at, 404);

            if ($application->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'This application has already been reviewed.',
                ]);
            }

            $application->status = 'rejected';
            $application->reviewed_by = $request->user()->id;
            $application->reviewed_at = now();
            $application->rejection_reason = $data['rejection_reason'];

            $application->save();
        });

        return redirect()
            ->route('admin.pharmacies.index', ['status' => 'rejected'])
            ->with('success', 'Pharmacy application rejected.');
    }
}
