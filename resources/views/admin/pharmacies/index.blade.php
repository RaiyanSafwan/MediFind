@extends('layouts.app')

@section('title', 'Review Pharmacies | MediFind')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-2">Pharmacy Applications</h1>
    <p class="text-muted mb-4">
        Review pharmacy details and license documents.
    </p>

    <div class="d-flex flex-wrap gap-2 mb-4">
        @foreach (['pending', 'approved', 'rejected'] as $tab)
            <a
                href="{{ route('admin.pharmacies.index', ['status' => $tab, 'search' => $search]) }}"
                class="btn {{ $status === $tab ? 'btn-primary' : 'btn-outline-secondary' }}"
            >
                {{ ucfirst($tab) }}
                <span class="badge bg-light text-dark ms-1">
                    {{ $counts[$tab] ?? 0 }}
                </span>
            </a>
        @endforeach
    </div>

    <form
        method="GET"
        action="{{ route('admin.pharmacies.index') }}"
        class="row g-2 mb-4"
    >
        <input type="hidden" name="status" value="{{ $status }}">

        <div class="col-md-9">
            <label for="search" class="visually-hidden">
                Search applications
            </label>
            <input
                id="search"
                type="search"
                name="search"
                class="form-control"
                value="{{ $search }}"
                maxlength="100"
                placeholder="Search by pharmacy, owner, location, or license number"
            >
        </div>

        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">
                Search
            </button>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Pharmacy</th>
                        <th scope="col">Owner</th>
                        <th scope="col">Location</th>
                        <th scope="col">Submitted</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pharmacies as $pharmacy)
                        <tr>
                            <td>{{ $pharmacy->id }}</td>

                            <td>
                                <strong>{{ $pharmacy->name }}</strong>
                                <div class="small text-muted">
                                    {{ $pharmacy->phone }}
                                </div>
                            </td>

                            <td>
                                {{ $pharmacy->owner?->name ?? 'Unavailable' }}
                            </td>

                            <td>
                                {{ $pharmacy->area }},
                                {{ $pharmacy->city }}
                            </td>

                            <td>
                                {{ $pharmacy->submitted_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A') ?? '—' }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.pharmacies.show', $pharmacy) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                No {{ $status }} applications found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($pharmacies->hasPages())
        <nav
            class="d-flex justify-content-between align-items-center mt-4"
            aria-label="Application pages"
        >
            <div>
                @if ($pharmacies->previousPageUrl())
                    <a
                        href="{{ $pharmacies->previousPageUrl() }}"
                        class="btn btn-outline-secondary"
                    >
                        Previous
                    </a>
                @endif
            </div>

            <span class="small text-muted">
                Page {{ $pharmacies->currentPage() }}
                of {{ $pharmacies->lastPage() }}
            </span>

            <div>
                @if ($pharmacies->nextPageUrl())
                    <a
                        href="{{ $pharmacies->nextPageUrl() }}"
                        class="btn btn-outline-secondary"
                    >
                        Next
                    </a>
                @endif
            </div>
        </nav>
    @endif
</div>
@endsection