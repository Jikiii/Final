<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>

    <link rel="stylesheet" href="{{ asset('css/bookings.css') }}">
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
        <h2>My Bookings</h2>
        <p>Track your rental history</p>

    </div>

    <div class="booking-grid">

        @foreach($bookings as $booking)

        <div class="booking-card">

            <p><b>Car ID:</b> {{ $booking->car_id }}</p>

            <p>
                <b>Status:</b>
                @if($booking->booking_status == 'pending')
                    <span class="status-pending">Pending</span>
                @elseif($booking->booking_status == 'approved')
                    <span class="status-approved">Approved</span>
                @endif
            </p>

            <p>
                <b>Payment:</b>
                @if($booking->payment_status == 'paid')
                    <span class="status-paid">Paid</span>
                @else
                    <span class="status-pending">Pending</span>
                @endif
            </p>

        </div>

        @endforeach

    </div>

</div>

</body>
</html>