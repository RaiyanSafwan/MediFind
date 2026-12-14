<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Notifications | MediFind</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f3f7f6;
            color: #10312c;
            font-family: Figtree, sans-serif;
        }
        nav {
            background: white;
            border-bottom: 1px solid #d9e5e2;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
        }
        nav a { color: #0b5e4f; text-decoration: none; font-weight: 700; }
        main { max-width: 950px; margin: 40px auto; padding: 0 20px; }
        h1 { margin-bottom: 8px; }
        .muted { color: #55706a; }
        .notification {
            background: white;
            border: 1px solid #d9e5e2;
            border-radius: 14px;
            padding: 22px;
            margin-top: 16px;
        }
        .notification.unread { border-left: 5px solid #0f8a74; }
        .notification h3 { margin: 0 0 8px; }
        .notification p { line-height: 1.6; color: #55706a; }
        .meta { font-size: 13px; color: #71847f; }
        button {
            border: 0;
            border-radius: 8px;
            padding: 10px 16px;
            background: #0f8a74;
            color: white;
            font-weight: 700;
            cursor: pointer;
        }
        .read-label { color: #0b806a; font-size: 13px; font-weight: 700; }
        .success {
            background: #e8f6f2;
            padding: 12px 16px;
            border-radius: 8px;
            margin: 18px 0;
        }
        .pagination { margin-top: 24px; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('staff.dashboard') }}">MediFind · Staff Portal</a>
        <a href="{{ route('staff.dashboard') }}">Back to Dashboard</a>
    </nav>

    <main>
        <h1>Notifications</h1>
        <p class="muted">
            Branch updates and customer availability request notifications.
            {{ $unreadCount }} unread.
        </p>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @forelse ($notifications as $notification)
            <article class="notification {{ $notification->read_at ? '' : 'unread' }}">
                <h3>{{ $notification->subject ?? 'Staff notification' }}</h3>
                <p>{{ $notification->message }}</p>

                <div class="meta">
                    {{ ucfirst(str_replace('_', ' ', $notification->type)) }}
                    · {{ \Carbon\Carbon::parse($notification->created_at)->format('d M Y, h:i A') }}
                </div>

                <div style="margin-top: 16px;">
                    @if (!$notification->read_at)
                        <form method="POST" action="{{ route('staff.notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit">Mark as read</button>
                        </form>
                    @else
                        <span class="read-label">✓ Read</span>
                    @endif
                </div>
            </article>
        @empty
            <div class="notification">
                <p>No notifications yet.</p>
            </div>
        @endforelse

        <div class="pagination">
            {{ $notifications->links() }}
        </div>
    </main>
</body>
</html>
