@extends('layouts.app')

@section('title', 'Register Your Pharmacy | MediFind')

@section('content')
<div class="row align-items-center g-5">
    <div class="col-lg-6">
        <p class="text-uppercase text-muted fw-semibold">
            Join MediFind
        </p>

        <h1 class="display-5 fw-bold text-brand mb-4">
            Register Your Pharmacy on MediFind
        </h1>

        <p class="lead text-muted">
            List your pharmacy, reach more customers,
            and grow your business online with MediFind.
        </p>

        <ul class="list-unstyled fs-5 mt-4">
            <li class="mb-3">✓ Get discovered by nearby users</li>
            <li class="mb-3">✓ Keep your pharmacy details in one place</li>
            <li class="mb-3">✓ Submit your shop for admin review</li>
        </ul>

        <p class="text-muted mt-4">
            First, create your owner account. Next, provide your
            shop details and license documents.
        </p>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <h2 class="h3 fw-bold mb-2">Create Shop Account</h2>

                <p class="text-muted mb-4">
                    Step 1: Pharmacy owner information
                </p>

                <form method="POST" action="{{ route('register.store') }}">
                    @include('auth.fields')
                    <button type="submit" class="btn btn-primary w-100 py-3">
                        Register as Pharmacy Owner
                    </button>

                    <p class="text-center text-muted mt-4 mb-0">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-brand">
                            Log in
                        </a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection