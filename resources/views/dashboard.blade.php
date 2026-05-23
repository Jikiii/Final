<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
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
        Welcome, {{ session('user_name') }}
    </div>

    <div class="card">
        <h3>Welcome to Car Booking System</h3>
        <p>Browse available cars and make bookings easily.</p>
    </div>

    <div class="card">
        <h3>Your Quick Stats</h3>
        <p>Check your bookings, payments, and notifications here.</p>
    </div>

</div>

</body>
</html>