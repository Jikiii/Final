<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\EmailNotification;
use App\Models\Car;
use App\Models\User;


class BookingController extends Controller
{
   public function index()
{
    $bookings = Booking::where('user_id', session('user_id'))->get();
    return view('bookings.index', compact('bookings'));
}

     // SHOW BOOKING FORM
    public function create($car)
    {
        $car = Car::findOrFail($car);
        return view('bookings.create', compact('car'));
    }

    // SAVE BOOKING (MAIN FLOW)
   public function store(Request $request)
{
    if (!session('user_id')) {
        return redirect('/login');
    }

    // 1. Create Booking
    $booking = Booking::create([
        'user_id' => session('user_id'),
        'car_id' => $request->car_id,
        'pickup_date' => $request->pickup_date,
        'return_date' => $request->return_date,
        'total_amount' => $request->total_amount,
        'payment_status' => 'pending',
        'booking_status' => 'pending'
    ]);

    // 2. Payment
    Payment::create([
        'booking_id' => $booking->id,
        'payment_method' => 'cash',
        'transaction_id' => 'TXN-' . rand(1000,9999),
        'amount' => $request->total_amount
    ]);

    // 3. Notification
    EmailNotification::create([
        'booking_id' => $booking->id,
        'recipient_email' => 'user@gmail.com',
        'subject' => 'Booking Confirmed',
        'message' => 'Your booking has been created successfully.',
        'status' => 'sent'
    ]);

    return redirect('/bookings');
}

public function adminIndex()
{
    if (session('role') != 'admin') {
        return redirect('/login');
    }

    $bookings = Booking::all();

    return view('admin.bookings', compact('bookings'));
}

public function approve($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->booking_status = 'approved';
        $booking->payment_status = 'paid';
        $booking->save();

        $user = User::find($booking->user_id);

        // 📧 EMAIL SIMULATION
        EmailNotification::create([
            'booking_id' => $booking->id,
            'recipient_email' => $user->email,
            'subject' => 'Booking Approved',
            'message' => 'Your booking has been approved and payment is confirmed.',
            'status' => 'sent',
            'sent_at' => now()
        ]);

        return back()->with('success', 'Booking approved and notification sent!');
    }

}
