<?php

namespace App\Http\Controllers;

use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class PharmacyController extends Controller
{
    public function create(Request $request)
    {
        abort_unless($request->user()?->isOwner(), 403);

        if ($request->user()->pharmacy()->exists()) {
            return redirect()->route('pharmacy.status');
        }

        return view('pharmacy.create');
    }

    public function store(Request $request)
    {
        abort_unless($request->user()?->isOwner(), 403);

        if ($request->user()->pharmacy()->exists()) {
            return redirect()->route('pharmacy.status');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],

            'phone' => [
                'required',
                'string',
                'regex:/^\+?[0-9]{10,15}$/',
            ],

            'address' => ['required', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:100'],
            'area' => ['required', 'string', 'max:100'],

            'trade_license_number' => [
                'required',
                'string',
                'max:100',
            ],

            'drug_license_number' => [
                'required',
                'string',
                'max:100',
                'unique:pharmacies,drug_license_number',
            ],

            'drug_license_expiry' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'trade_license' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:2048',
            ],

            'drug_license' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:2048',
            ],

            'pharmacist_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'pharmacist_registration_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'opening_time' => [
                'nullable',
                'date_format:H:i',
                'required_with:closing_time',
            ],

            'closing_time' => [
                'nullable',
                'date_format:H:i',
                'required_with:opening_time',
            ],
        ], [
            // Shown when PHP rejects the file before Laravel sees it
            // (for example, larger than upload_max_filesize on the server).
            'trade_license.uploaded' => 'The trade license could not be uploaded. Please choose a PDF, JPG or PNG file of 2 MB or less and try again.',
            'drug_license.uploaded' => 'The drug license could not be uploaded. Please choose a PDF, JPG or PNG file of 2 MB or less and try again.',
            'trade_license.max' => 'The trade license must be 2 MB or smaller.',
            'drug_license.max' => 'The drug license must be 2 MB or smaller.',
            'trade_license.mimes' => 'The trade license must be a PDF, JPG or PNG file.',
            'drug_license.mimes' => 'The drug license must be a PDF, JPG or PNG file.',
        ]);

        // Store file paths in the database, not uploaded file objects.
        unset($data['trade_license'], $data['drug_license']);

        $paths = [];

        try {
            foreach (['trade_license', 'drug_license'] as $field) {
                $path = $request->file($field)->store(
                    'pharmacy-licenses/'.$request->user()->id,
                    'local'
                );

                if ($path === false) {
                    throw ValidationException::withMessages([
                        $field => 'The ' . str_replace('_', ' ', $field) . ' could not be saved on the server. Please try again.',
                    ]);
                }

                $paths[] = $path;
                $data[$field.'_path'] = $path;
            }

            DB::transaction(function () use ($request, $data) {

                // Prevent simultaneous submissions by the same owner.
                $owner = User::query()
                    ->lockForUpdate()
                    ->findOrFail($request->user()->id);

                if ($owner->pharmacy()->exists()) {
                    throw ValidationException::withMessages([
                        'name' => 'You have already submitted a pharmacy.',
                    ]);
                }

                $pharmacy = new Pharmacy($data);

                $pharmacy->owner_id = $owner->id;
                $pharmacy->contact_phone = $data['phone'];
                $pharmacy->contact_email = $owner->email;
                $pharmacy->registration_number = $data['trade_license_number'];
                $pharmacy->status = 'pending';
                $pharmacy->submitted_at = now();

                $pharmacy->save();
            });

        } catch (Throwable $exception) {

            // Remove uploaded documents if saving the application fails.
            foreach ($paths as $path) {
                Storage::disk('local')->delete($path);
            }

            throw $exception;
        }

        return redirect()
            ->route('pharmacy.status')
            ->with('success', 'Your pharmacy application was submitted.');
    }

    public function status(Request $request)
    {
        abort_unless($request->user()?->isOwner(), 403);

        $pharmacy = $request->user()->pharmacy;

        if (!$pharmacy) {
            return redirect()->route('pharmacy.create');
        }

        return view('pharmacy.status', compact('pharmacy'));
    }

    public function document(
        Request $request,
        Pharmacy $pharmacy,
        string $type
    ) {
        $user = $request->user();

        // Only the pharmacy owner or an admin may download documents.
        abort_unless(
            $user && (
                $user->isAdmin()
                || (int) $user->id === (int) $pharmacy->owner_id
            ),
            403
        );

        abort_unless(
            in_array($type, ['trade', 'drug'], true),
            404
        );

        $path = $pharmacy->{$type.'_license_path'};

        abort_unless(
            $path && Storage::disk('local')->exists($path),
            404
        );

        return Storage::disk('local')->download($path);
    }
}
