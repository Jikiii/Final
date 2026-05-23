<!DOCTYPE html>
<html>
<head>
    <title>Book Car</title>

    <link rel="stylesheet" href="{{ asset('css/booking-create.css') }}">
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

    <div class="booking-box">

        <h2>Book Car: {{ $car->car_name }}</h2>

        <p><b>Brand:</b> {{ $car->brand }}</p>
        <p><b>Model:</b> {{ $car->model }}</p>
        <p><b>Price per day:</b> ₱{{ $car->price_per_day }}</p>

        <hr style="border:1px solid #222;">

        <form method="POST" action="/book">
            @csrf

            <input type="hidden" name="car_id" value="{{ $car->id }}">

            <label>Pickup Date</label>
            <input type="date" id="pickup" name="pickup_date" required>

            <label>Return Date</label>
            <input type="date" id="return" name="return_date" required>

            <input type="hidden" id="price" value="{{ $car->price_per_day }}">

            <div class="total-box">
                Total Amount: ₱<span id="total">0</span>
            </div>

            <input type="hidden" name="total_amount" id="total_input">

            <button type="submit" class="btn-book">Confirm Booking</button>
        </form>

        <br>

        <a class="back-link" href="/cars">← Back to Cars</a>

    </div>

</div>

</body>
</html>
<script>

function calculateTotal() {
    let pickup = document.getElementById("pickup").value;
    let returnDate = document.getElementById("return").value;
    let price = document.getElementById("price").value;

    if (pickup && returnDate) {
        let start = new Date(pickup);
        let end = new Date(returnDate);

        let diffTime = end - start;
        let diffDays = diffTime / (1000 * 3600 * 24);

        if (diffDays > 0) {
            let total = diffDays * price;

            // FIX 1: update span (VISIBLE TEXT)
            document.getElementById("total").innerText = total;

            // FIX 2: update hidden input (SEND TO LARAVEL)
            document.getElementById("total_input").value = total;

        } else {
            document.getElementById("total").innerText = 0;
            document.getElementById("total_input").value = 0;
        }
    }
}

document.getElementById("pickup").addEventListener("change", calculateTotal);
document.getElementById("return").addEventListener("change", calculateTotal);
</script>