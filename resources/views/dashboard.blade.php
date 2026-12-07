
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $role }} Dashboard | MediFind</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f1f5f9; padding: 50px; }
        .card { max-width: 650px; margin: auto; background: white; padding: 35px; border-radius: 14px; }
        button { background: #0d9488; color: white; border: 0; padding: 11px 22px; border-radius: 7px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h1>MediFind {{ $role }} Dashboard</h1>
        <p>Welcome, {{ auth()->user()->name }}!</p>
        <p>Your login was successful.</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</body>
</html>
