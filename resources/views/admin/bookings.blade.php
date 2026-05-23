<!DOCTYPE html>
<html>
<head>
    <title>Manage Bookings</title>

   
    <link rel="stylesheet" href="{{ asset('css/admin-table.css') }}">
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
        <h2>Manage Bookings</h2>
        <p>Welcome Admin: {{ session('user_name') }}</p>
    </div>

    <div class="card">

        @if(count($bookings) > 0)

        <table>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Car</th>
                <th>Pickup</th>
                <th>Return</th>
                <th>Total</th>
                <th>Booking</th>
                <th>Payment</th>
                <th>Action</th>
            </tr>

            @foreach($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
                <td>{{ $booking->user_id }}</td>
                <td>{{ $booking->car_id }}</td>
                <td>{{ $booking->pickup_date }}</td>
                <td>{{ $booking->return_date }}</td>
                <td>₱{{ $booking->total_amount }}</td>
                <td>{{ $booking->booking_status }}</td>
                <td>{{ $booking->payment_status }}</td>

                <td>
                    @if($booking->booking_status == 'pending')

                        <form method="POST" action="/booking/approve/{{ $booking->id }}">
                            @csrf
                            <button class="btn-approve">Approve</button>
                        </form>

                    @else
                        <span class="status-approved">Approved</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </table>

        @else
            <p>No bookings found.</p>
        @endif

    </div>

</div>

</body>
</html>