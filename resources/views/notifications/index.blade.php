<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
    <link rel="stylesheet" href="{{ asset('css/notifications.css') }}">
</head>

<body>

<div class="sidebar">
    <h2>CarBook</h2>

    <a href="/dashboard">Dashboard</a>
    <a href="/cars">Cars</a>
    <a href="/bookings">Bookings</a>
    <a href="/notifications">Notifications</a>
    <a href="/logout">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        <h2>Your Notifications</h2>
        <p>System updates and booking alerts</p>
    </div>

    @if(count($notifications) > 0)

        <div class="notification-grid">

            @foreach($notifications as $notif)

                <div class="notification-card">

                    <h3 style="color: gold;">{{ $notif->subject }}</h3>

                    <p>{{ $notif->message }}</p>

                    <small>
                        Status:
                        <span class="status-sent">{{ $notif->status }}</span>
                    </small>
                    <br>

                    <small>Date: {{ $notif->sent_at }}</small>

                </div>

            @endforeach

        </div>

    @else
        <p class="empty">No notifications found.</p>
    @endif

</div>

</body>
</html>