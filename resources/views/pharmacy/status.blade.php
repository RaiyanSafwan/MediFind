@extends('layouts.app')

@section('title', 'Application Status | MediFind')

@section('content')
<div class="mx-auto" style="max-width: 850px;">
    <div class="card">
        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                @if($pharmacy->status === 'pending')
                    <span class="badge bg-warning text-dark mb-3">
                        Pending Review
                    </span>

                    <h1 class="h2 fw-bold text-brand">
                        Registration Submitted!
                    </h1>

                    <p class="text-muted">
                        Your pharmacy application has been received.
                        An administrator will review your information
                        and license documents.
                    </p>

                @elseif($pharmacy->status === 'approved')
                    <span class="badge bg-success mb-3">
                        Approved
                    </span>

                    <h1 class="h2 fw-bold text-brand">
                        Your Pharmacy Has Been Approved
                    </h1>

                    <p class="text-muted">
                        An administrator has approved your pharmacy
                        registration on MediFind.
                    </p>

                @elseif($pharmacy->status === 'rejected')
                    <span class="badge bg-danger mb-3">
                        Rejected
                    </span>

                    <h1 class="h2 fw-bold">
                        Your Application Was Rejected
                    </h1>

                    <p class="text-muted">
                        Please read the administrator's reason below.
                    </p>
                @endif
            </div>

            @if($pharmacy->status === 'rejected')
                <div class="alert alert-danger">
                    <strong>Reason for rejection:</strong>
                    <p class="mb-0 mt-2" style="white-space: pre-wrap;">{{ $pharmacy->rejection_reason }}</p>
                </div>
            @endif

            <h2 class="h5 fw-bold mb-3">Application Details</h2>

            <div class="table-responsive">
                <table class="table align-middle">
                    <tbody>
                        <tr>
                            <th scope="row">Application ID</th>
                            <td>{{ $pharmacy->id }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Pharmacy Name</th>
                            <td>{{ $pharmacy->name }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Owner</th>
                            <td>{{ auth()->user()->name }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Shop Phone</th>
                            <td>{{ $pharmacy->phone }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Address</th>
                            <td>{{ $pharmacy->address }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Area / City</th>
                            <td>
                                {{ $pharmacy->area }},
                                {{ $pharmacy->city }}
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Trade License Number</th>
                            <td>{{ $pharmacy->trade_license_number }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Drug License Number</th>
                            <td>{{ $pharmacy->drug_license_number }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Drug License Expiry</th>
                            <td>
                                {{ $pharmacy->drug_license_expiry?->format('d M Y') }}
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Submitted On</th>
                            <td>
                                {{ $pharmacy->submitted_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}
                            </td>
                        </tr>

                        @if($pharmacy->reviewed_at)
                            <tr>
                                <th scope="row">Reviewed On</th>
                                <td>
                                    {{ $pharmacy->reviewed_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <h2 class="h5 fw-bold mt-4 mb-3">Submitted Documents</h2>

            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-secondary"
                   href="{{ route('pharmacy.document', [
                       'pharmacy' => $pharmacy->id,
                       'type' => 'trade',
                   ]) }}">
                    Download Trade License
                </a>

                <a class="btn btn-outline-secondary"
                   href="{{ route('pharmacy.document', [
                       'pharmacy' => $pharmacy->id,
                       'type' => 'drug',
                   ]) }}">
                    Download Drug License
                </a>
            </div>

            <div class="border-top mt-4 pt-4 text-center">
                <a href="{{ route('pharmacy.status') }}"
                   class="btn btn-primary px-4">
                    Refresh Status
                </a>

                <p class="small text-muted mt-3 mb-0">
                    Check this page for updates to your application.
                </p>
            </div>

        </div>
    </div>
</div>
@endsection