<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MediFind')</title>
    <link rel="icon" href="{{ url('/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('css/medifind.css') }}">
    @stack('styles')
</head>
<body>
@include('partials.site-header')

<main>
    @yield('content')
</main>

@include('partials.site-footer')
@stack('scripts')
</body>
</html>
