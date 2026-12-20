<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'MediFind')</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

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
    <link rel="stylesheet" href="{{ asset('css/medifind.css') }}">
</head>

<body>
    @include('partials.site-header')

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
@include('partials.site-footer')
</body>
</html>