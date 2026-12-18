<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'MediFind')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            background: #f5f8f7;
            color: #172b29;
            font-family: Arial, sans-serif;
            font-size: 16px;
        }

        .site-header {
            background: white;
            border-bottom: 1px solid #dce8e4;
        }

        .brand {
            color: #085950;
            font-size: 25px;
            font-weight: 700;
            text-decoration: none;
        }

        .nav-link {
            color: #085950;
            font-weight: 600;
        }

        .btn-primary {
            --bs-btn-bg: #008f82;
            --bs-btn-border-color: #008f82;
            --bs-btn-hover-bg: #076c63;
            --bs-btn-hover-border-color: #076c63;
            --bs-btn-active-bg: #085950;
            --bs-btn-active-border-color: #085950;
        }

        .card {
            border: 1px solid #dce8e4;
            border-radius: 16px;
            box-shadow: 0 8px 28px rgba(8, 89, 80, 0.05);
        }

        .form-control,
        .form-select {
            min-height: 46px;
            border-radius: 8px;
        }

        .form-label {
            font-weight: 600;
        }

        .text-brand {
            color: #085950;
        }
    </style>

    @stack('styles')
</head>

<body>
    <header class="site-header">
        <nav class="container py-3 d-flex flex-wrap align-items-center
                    justify-content-between gap-3">

            <a class="brand" href="{{ route('home') }}">
                MediFind
            </a>

            <div class="d-flex flex-wrap align-items-center gap-3">
                @guest
                    <a class="nav-link" href="{{ route('register') }}">
                        Register Shop
                    </a>

                    <a class="btn btn-outline-secondary"
                       href="{{ route('login') }}">
                        Log In
                    </a>
                @endguest

                @auth
                    @if(auth()->user()->isAdmin())
                        <a class="nav-link"
                           href="{{ route('admin.pharmacies.index') }}">
                            Pharmacy Requests
                        </a>
                    @elseif(auth()->user()->isOwner())
                        <a class="nav-link"
                           href="{{ route('pharmacy.status') }}">
                            My Pharmacy
                        </a>
                    @endif

                    @if(auth()->user()->pickupPharmacies()->exists())
                        <a class="nav-link" href="{{ route('inventory.index') }}">Inventory</a>
                        <a class="nav-link" href="{{ route('pickups.staff') }}">Review pickups</a>
                    @endif
                    @if(auth()->user()->role === 'customer')
                        <a class="nav-link" href="{{ route('catalog') }}">Find medicine</a>
                        <a class="nav-link" href="{{ route('pickups.mine') }}">My pickups</a>
                    @endif

                    <span class="text-muted">
                        {{ auth()->user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="btn btn-outline-secondary">
                            Log Out
                        </button>
                    </form>
                @endauth
            </div>
        </nav>
    </header>

    <main class="container py-5">
        @if(session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Please check the following:</strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>