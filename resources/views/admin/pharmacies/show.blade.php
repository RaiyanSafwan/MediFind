@extends('layouts.app')

@section('title', 'Review Application | MediFind')

@section('content')
<div class="container py-4" style="max-width: 1000px;">
    <a
        href="{{ route('admin.pharmacies.index', ['status' => $pharmacy->status]) }}"
        class="btn btn-outline-secondary mb-4"
    >
        Back to Applications
    </a>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $pharmacy->name }}</h1>
            <p class="text-muted mb-0">
                Application #{{ $pharmacy->id }}
            </p>
        </div>

        @php
            $badgeClass = match ($pharmacy->status) {
                'approved' => 'bg-success',
                'rejected' => 'bg-danger',
                default => 'bg-warning text-dark',
            };
        @endphp

        <span class="badge {{ $badgeClass }} fs-6">
            {{ ucfirst($pharmacy->status) }}
        </span>
    </div>

    <div class="card mb-4">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">Owner and Shop Information</h2>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <tbody>
                        <tr>
                            <th scope="row">Owner</th>
                            <td>{{ $pharmacy->owner?->name ?? 'Unavailable' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Owner Email</th>
                            <td>{{ $pharmacy->owner?->email ?? 'Unavailable' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Shop Phone</th>
                            <td>{{ $pharmacy->phone }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Address</th>
                            <td style="white-space: pre-line;">{{ $pharmacy->address }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Area / City</th>
                            <td>{{ $pharmacy->area }}, {{ $pharmacy->city }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Pharmacist</th>
                            <td>{{ $pharmacy->pharmacist_name ?: 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Pharmacist Registration</th>
                            <td>
                                {{ $pharmacy->pharmacist_registration_number ?: 'Not provided' }}
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Opening Time</th>
                            <td>{{ $pharmacy->opening_time ?: 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Closing Time</th>
                            <td>{{ $pharmacy->closing_time ?: 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Submitted On</th>
                            <td>
                                {{ $pharmacy->submitted_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A') ?? '—' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body p-4">
            <h2 class="h5 mb-3">License Documents</h2>

            <div class="row g-4">
                <div class="col-md-6">
                    <h3 class="h6">Trade License</h3>

                    <p>{{ $pharmacy->trade_license_number }}</p>

                    <a
                        href="{{ route('pharmacy.document', ['pharmacy' => $pharmacy, 'type' => 'trade']) }}"
                        class="btn btn-outline-primary"
                    >
                        Download Trade License
                    </a>
                </div>

                <div class="col-md-6">
                    <h3 class="h6">Drug License</h3>

                    <p class="mb-1">
                        {{ $pharmacy->drug_license_number }}
                    </p>

                    <p class="text-muted">
                        Expires:
                        {{ $pharmacy->drug_license_expiry?->format('d M Y') ?? 'Not provided' }}
                    </p>

                    <a
                        href="{{ route('pharmacy.document', ['pharmacy' => $pharmacy, 'type' => 'drug']) }}"
                        class="btn btn-outline-primary"
                    >
                        Download Drug License
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if ($pharmacy->status === 'pending')
        <div class="card mb-4">
            <div class="card-body p-4">
                <h2 class="h5">Review Decision</h2>

                <p class="text-muted">
                    Check the shop information and both license documents
                    before making a decision.
                </p>

                <form
                    method="POST"
                    action="{{ route('admin.pharmacies.approve', $pharmacy) }}"
                    class="mb-4"
                    onsubmit="return confirm('Approve this pharmacy application?');"
                >
                    @csrf

                    <button type="submit" class="btn btn-success">
                        Approve Pharmacy
                    </button>
                </form>

                <hr>

                <form
                    method="POST"
                    action="{{ route('admin.pharmacies.reject', $pharmacy) }}"
                    onsubmit="return confirm('Reject this pharmacy application?');"
                >
                    @csrf

                    <label for="rejection_reason" class="form-label fw-semibold">
                        Reason for Rejection
                    </label>

                    <textarea
                        id="rejection_reason"
                        name="rejection_reason"
                        class="form-control @error('rejection_reason') is-invalid @enderror"
                        rows="4"
                        minlength="5"
                        maxlength="1000"
                        placeholder="Explain what is incorrect or missing."
                        required
                    >{{ old('rejection_reason') }}</textarea>

                    @error('rejection_reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text mb-3">
                        The pharmacy owner will see this reason.
                        Enter 5–1000 characters.
                    </div>

                    <button type="submit" class="btn btn-danger">
                        Reject Pharmacy
                    </button>
                </form>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Review Result</h2>

                <p>
                    <strong>Status:</strong>
                    {{ ucfirst($pharmacy->status) }}
                </p>

                <p>
                    <strong>Reviewed By:</strong>
                    {{ $pharmacy->reviewer?->name ?? 'Unavailable' }}
                </p>

                <p>
                    <strong>Reviewed On:</strong>
                    {{ $pharmacy->reviewed_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A') ?? '—' }}
                </p>

                @if ($pharmacy->status === 'rejected')
                    <div class="alert alert-danger mb-0">
                        <strong>Rejection Reason</strong>
                        <div style="white-space: pre-line;">{{ $pharmacy->rejection_reason }}</div>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection