
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | MediFind</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 38px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 12px 40px rgba(0,0,0,.08);
        }
        .logo { color: #0d9488; font-size: 28px; font-weight: bold; }
        h2 { margin-bottom: 8px; }
        .subtitle { color: #64748b; margin-bottom: 28px; }
        label { display: block; margin: 16px 0 7px; font-weight: 600; }
        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
        }
        input:focus { outline: 2px solid #99f6e4; border-color: #0d9488; }
        button {
            width: 100%;
            margin-top: 24px;
            padding: 14px;
            border: 0;
            border-radius: 8px;
            background: #0d9488;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover { background: #0f766e; }
        .error {
            padding: 11px;
            margin-bottom: 15px;
            border-radius: 7px;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 14px;
        }
        .status {
            padding: 11px;
            margin-bottom: 15px;
            border-radius: 7px;
            background: #dcfce7;
            color: #166534;
            font-size: 14px;
        }
        .remember { display: flex; align-items: center; gap: 8px; margin-top: 15px; }
        .remember input { width: auto; }
        .footer { margin-top: 24px; text-align: center; color: #94a3b8; font-size: 13px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">MediFind</div>
        <h2>Welcome Back</h2>
        <p class="subtitle">Sign in to your MediFind account.</p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <label for="email">Email Address</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                required
                autofocus
            >

            <label for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <div class="remember">
                <input type="checkbox" name="remember" value="1" id="remember">
                <label for="remember" style="margin:0;font-weight:normal">Remember me</label>
            </div>

            <button type="submit">Sign In</button>
        </form>

        <div class="footer">© 2026 MediFind. All rights reserved.</div>
    </div>
</body>
</html>
