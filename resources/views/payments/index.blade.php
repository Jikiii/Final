<!DOCTYPE html>
<html>
<head>
    <title>Payments</title>
</head>
<body>

<h2>Payments</h2>

<a href="/dashboard">Back</a>

<hr>

@if(count($payments) > 0)
    @foreach($payments as $payment)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <p><b>Booking ID:</b> {{ $payment->booking_id }}</p>
            <p><b>Amount:</b> {{ $payment->amount }}</p>
            <p><b>Transaction ID:</b> {{ $payment->transaction_id }}</p>
            <p><b>Method:</b> {{ $payment->payment_method }}</p>
        </div>
    @endforeach
@else
    <p>No payments yet.</p>
@endif

</body>
</html>