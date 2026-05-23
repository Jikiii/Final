<!DOCTYPE html>
<html>
<head>
    <title>Cars</title>

    <link rel="stylesheet" href="{{ asset('css/cars.css') }}">
</head>

<body>

<div class="sidebar">
    <h2>CarBook</h2>

    <a href="/dashboard">Dashboard</a>
    <a href="/cars">Cars</a>
    <a href="/bookings">My Bookings</a>
    <a href="/notifications">Notifications</a>
    <a href="/logout">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        <h2>Available Cars</h2>
        <p>Choose your perfect ride</p>
    </div>

    <div class="card">

        <div class="car-grid">

            @foreach($cars as $car)

                <div class="car-card">

                    <h3>{{ $car->car_name }}</h3>

                    <p><b>Brand:</b> {{ $car->brand }}</p>
                    <p><b>Model:</b> {{ $car->model }}</p>
                    <p><b>Price:</b> ₱{{ $car->price_per_day }}/day</p>

                    <p>
                        <b>Status:</b>
                        @if($car->availability == 'available')
                            <span class="available">Available</span>
                        @else
                            <span class="unavailable">Unavailable</span>
                        @endif
                    </p>

                    @if($car->availability == 'available')
                        <a href="/book/{{ $car->id }}">
                            <button class="btn-approve">Book Now</button>
                        </a>
                    @endif

                </div>

            @endforeach

        </div>

    </div>

</div>

</body>
</html>