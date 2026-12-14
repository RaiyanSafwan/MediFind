
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications | MediFind</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink: #10312c;
            --muted: #55706a;
            --line: #d9e5e2;
            --bg: #f3f7f6;
            --pri: #0f8a74;
            --pri-dark: #0b5e4f;
            --soft: #e8f6f2;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Figtree, sans-serif;
            background: var(--bg);
            color: var(--ink);
        }

        a { text-decoration: none; }

        .navbar {
            height: 68px;
            background: white;
            border-bottom: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 48px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 21px;
            font-weight: 800;
            color: var(--pri-dark);
        }

        .brand-mark {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: var(--pri);
            color: white;
            display: grid;
            place-items: center;
        }

        .back {
            color: var(--pri-dark);
            font-weight: 700;
            font-size: 14px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            padding: 38px 28px 60px;
        }

        .crumb {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 12px;
        }

        .crumb a { color: var(--muted); }

        h1 {
            margin: 0 0 8px;
            font-size: 34px;
            font-weight: 800;
        }

        .subtitle {
            color: var(--muted);
            margin: 0;
            line-height: 1.6;
        }

        .success {
            margin-top: 22px;
            background: #e3f4ea;
            border: 1px solid #b9dfc8;
            color: #17613a;
            padding: 13px 16px;
            border-radius: 12px;
            font-weight: 600;
        }

        .summary {
            margin: 28px 0 18px;
            font-weight: 700;
            color: var(--muted);
        }

        .notification {
            background: white;
            border: 1px solid var(--line);
            border-radius: 15px;
            padding: 22px;
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }

        .notification.unread {
            border-left: 4px solid var(--pri);
            background: #fbfefd;
        }

        .notification h3 {
            margin: 0 0 7px;
            font-size: 17px;
            font-weight: 800;
        }

        .message {
            color: #405c55;
            line-height: 1.6;
            font-size: 14px;
            white-space: pre-line;
        }

        .meta {
            margin-top: 12px;
            font-size: 12px;
            color: var(--muted);
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: var(--soft);
            color: var(--pri-dark);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .status.read {
            background: #edf0ef;
            color: #60716c;
        }

        .read-form { flex: none; }

        .read-button {
            border: 0;
            background: var(--pri);
            color: white;
            border-radius: 9px;
            padding: 10px 14px;
            font-family: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .read-button:hover { background: var(--pri-dark); }

        .empty {
            background: white;
            border: 1px solid var(--line);
            border-radius: 16px;
            text-align: center;
            padding: 55px 24px;
        }

        .empty h3 { margin: 0 0 8px; }
        .empty p { color: var(--muted); margin: 0; }

        .pagination {
            margin-top: 25px;
            color: var(--muted);
        }

        .pagination nav {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .pagination a,
        .pagination span[aria-current] span,
        .pagination span[aria-disabled] span {
            display: inline-block;
            padding: 8px 12px;
            margin: 2px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: white;
            color: var(--pri-dark);
        }

        .pagination span[aria-current] span {
            background: var(--pri);
            color: white;
        }

        .pagination svg { width: 18px; }

        @media (max-width: 650px) {
            .navbar { padding: 0 18px; }
            .container { padding: 25px 16px 45px; }
            h1 { font-size: 27px; }
            .notification { flex-direction: column; }
            .read-form { width: 100%; }
            .read-button { width: 100%; }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="brand">
        <span class="brand-mark">+</span>
        MediFind
    </div>

    <a class="back" href="{{ route('customer.dashboard') }}">
        Back to Dashboard
    </a>
</header>

<main class="container">

    <div class="crumb">
        <a href="{{ route('customer.dashboard') }}">Dashboard</a>
        / Notifications
    </div>

    <h1>Notifications</h1>

    <p class="subtitle">
        Stay updated when pharmacies review your medicine requests.
    </p>

    @if (session('success'))
        <div class="success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <div class="summary">
        {{ $notifications->total() }} total notifications
    </div>

    @forelse ($notifications as $notification)

        <article class="notification {{ is_null($notification->read_at) ? 'unread' : '' }}">

            <div>
                <span class="status {{ $notification->read_at ? 'read' : '' }}">
                    {{ $notification->read_at ? 'Read' : 'Unread' }}
                </span>

                <h3>
                    {{ $notification->subject ?: 'MediFind Update' }}
                </h3>

                <div class="message">
                    {{ $notification->message }}
                </div>

                <div class="meta">
                    {{ \Illuminate\Support\Carbon::parse($notification->created_at)->format('d M Y, h:i A') }}
                </div>
            </div>

            @if (is_null($notification->read_at))
                <form class="read-form"
                      method="POST"
                      action="{{ route('customer.notifications.read', $notification->id) }}">
                    @csrf
                    <button class="read-button" type="submit">
                        Mark as read
                    </button>
                </form>
            @endif

        </article>

    @empty

        <div class="empty">
            <h3>No notifications yet</h3>
            <p>
                When pharmacy staff review your medicine request,
                updates will appear here.
            </p>
        </div>

    @endforelse

    <div class="pagination">
        {{ $notifications->links() }}
    </div>

</main>

</body>
</html>
