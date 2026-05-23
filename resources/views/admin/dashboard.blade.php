<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="sidebar">
    <h2>ADMIN</h2>

    <a href="/admin/dashboard">Dashboard</a>
    <a href="/admin/bookings">Manage Bookings</a>
    <a href="/cars">Manage Cars</a>
    <a href="/logout">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        Welcome Admin: {{ session('user_name') }}
    </div>

    <div class="card">
        <h3>Total Bookings</h3>
        <p>{{ $totalBookings }}</p>
    </div>

    <div class="card">
        <h3>Total Revenue</h3>
        <p>₱ {{ number_format($totalRevenue, 2) }}</p>
    </div>

    <div class="card">
        <h3>Pending Bookings</h3>
        <p>{{ $pendingBookings }}</p>
    </div>

    <div class="card">
        <h3>Available Cars</h3>
        <p>{{ $availableCars }}</p>
    </div>

    <div class="card">
        <h3>Notifications Sent</h3>
        <p>{{ $notifications }}</p>
    </div>

    <div class="card">
    <h3>Revenue Chart</h3>

    <canvas id="revenueChart"></canvas>
</div>

</div>

</body>
</html>

<script>
const ctx = document.getElementById('revenueChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Paid Bookings'],
        datasets: [{
            label: 'Revenue',
            data: [{{ $totalRevenue }}],
            backgroundColor: 'gold',
            borderColor: '#e6c200',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>