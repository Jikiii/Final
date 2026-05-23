<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Car;
use App\Models\EmailNotification;

class AdminController extends Controller
{
    /**
     * ADMIN DASHBOARD
     */
    public function dashboard()
    {
        $totalBookings = Booking::count();

        $totalRevenue = Booking::where('payment_status', 'paid')
            ->sum('total_amount');

        $pendingBookings = Booking::where('booking_status', 'pending')
            ->count();

        $approvedBookings = Booking::where('booking_status', 'approved')
            ->count();

        $availableCars = Car::where('availability', 'available')
            ->count();

        $notifications = EmailNotification::count();

        return view('admin.dashboard', compact(
            'totalBookings',
            'totalRevenue',
            'pendingBookings',
            'approvedBookings',
            'availableCars',
            'notifications'
        ));
    }

    /**
     * SHOW ALL BOOKINGS (ADMIN)
     */
    public function bookings()
    {
        $bookings = Booking::with(['car', 'user'])->get();
        return view('admin.bookings', compact('bookings'));
    }

    /**
     * APPROVE BOOKING + SIMULATE PAYMENT + EMAIL
     */
    public function approveBooking($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->booking_status = 'approved';
        $booking->payment_status = 'paid';
        $booking->save();

        $user = \App\Models\User::find($booking->user_id);

        // EMAIL NOTIFICATION SIMULATION
        EmailNotification::create([
            'booking_id' => $booking->id,
            'recipient_email' => $user->email,
            'subject' => 'Booking Approved',
            'message' => 'Your booking has been approved and payment is confirmed.',
            'status' => 'sent',
            'sent_at' => now()
        ]);

        return back()->with('success', 'Booking approved successfully!');
    }

    /**
     * SHOW CARS (ADMIN)
     */
    public function cars()
    {
        $cars = Car::all();
        return view('admin.cars', compact('cars'));
    }
}