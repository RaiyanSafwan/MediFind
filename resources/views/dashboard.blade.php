<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $role }} Dashboard | MediFind</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; color: #0f172a; margin: 0; padding: 0; }
        .container { max-width: 1180px; margin: 0 auto; padding: 0 24px 36px; }
        .hero { background: #0f6b4a; color: #ffffff; padding: 26px 30px; border-radius: 14px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
        .hero h1 { margin: 0 0 6px 0; font-size: 24px; }
        .hero p { margin: 0; color: #dcfce7; font-size: 14px; }
        .hero-btn { background: #ffffff; color: #0f6b4a; text-decoration: none; padding: 10px 16px; border-radius: 8px; font-weight: 700; font-size: 14px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; }
        .card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; }
        .card h3 { margin: 0 0 8px 0; font-size: 17px; color: #0f172a; }
        .card p { margin: 0 0 14px 0; font-size: 13px; color: #475569; line-height: 1.45; }
        .btn-link { display: inline-block; background: #0f6b4a; color: #ffffff; text-decoration: none; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; }
    </style>
</head>
<body>
<style>
    .site-topbar {
        background: #0f6b4a;
        color: #ffffff;
        width: 100%;
        box-shadow: 0 2px 8px rgba(15, 107, 74, 0.16);
        margin-bottom: 24px;
    }
    .site-topbar-inner {
        max-width: 1180px;
        margin: 0 auto;
        padding: 14px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
    }
    .site-nav-links {
        display: flex;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
        margin-left: auto;
    }
    .site-nav-links a {
        color: #ecfdf5;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        padding: 6px 2px;
        border-bottom: 2px solid transparent;
    }
    .site-nav-links a:hover {
        color: #ffffff;
        border-bottom-color: #a7f3d0;
    }
</style>
<header class="site-topbar">
    <div class="site-topbar-inner">
        @include('partials.brand-logo')
        <nav class="site-nav-links" aria-label="Primary Navigation">
            <a href="{{ route('module1.finder') }}">Medicine Finder</a>
            <a href="{{ route('module2.price-comparison') }}">Comparison</a>
            <a href="{{ route('module3.catalog') }}">Medicine Catalog</a>
            <a href="{{ route('directory.index') }}">Pharmacies</a>
            <a href="{{ route('availability.index') }}">Availability</a>
            <a href="{{ route('pharmacy-map') }}">Map</a>
            <a href="{{ route('pharmacy-route') }}">Route</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;margin:0;">@csrf<button type="submit" style="background:#ffffff;color:#0f6b4a;border:0;padding:6px 12px;border-radius:7px;font-weight:700;cursor:pointer;font-size:13px;">Logout</button></form></nav>
    </div>
</header>
<div class="container">
    <div class="hero">
        <div>
            <h1>Welcome to MediFind, {{ auth()->user()?->name ?? $role }}!</h1>
            <p>{{ $role }} Workspace — quick access to prescription pickup finder, Comparison, medicine catalog, pharmacies, availability, and map/route.</p>
        </div>
        <a href="{{ route('module3.catalog') }}" class="hero-btn">Browse Medicine Catalog &rarr;</a>
    </div>

    <div class="grid">
        <div class="card">
            <h3>Medicine Finder</h3>
            <p>Check single or two-pharmacy pickup combinations, totals, and missing items without medicine substitutions.</p>
            <a href="{{ route('module1.finder') }}" class="btn-link">Open Medicine Finder</a>
        </div>

        <div class="card">
            <h3>Comparison</h3>
            <p>Compare availability, last stock update times, and exact pack prices across participating pharmacy branches.</p>
            <a href="{{ route('module2.price-comparison') }}" class="btn-link">Compare Prices</a>
        </div>

        <div class="card">
            <h3>Medicine Catalog</h3>
            <p>Search local Bangladesh medicines with spelling-tolerant suggestions plus supplementary RxNorm terminology lookup.</p>
            <a href="{{ route('module3.catalog') }}" class="btn-link">Open Medicine Catalog</a>
        </div>

        <div class="card">
            <h3>Pharmacies, Availability &amp; Map</h3>
            <p>Browse published pharmacy branches, check medicine availability, and view pharmacy map or route.</p>
            <a href="{{ route('directory.index') }}" class="btn-link">Pharmacies</a>
            <a href="{{ route('pharmacy-map') }}" class="btn-link" style="background:#1e293b;margin-left:6px;">Map</a>
        </div>
    </div>
</div>
</body>
</html>

