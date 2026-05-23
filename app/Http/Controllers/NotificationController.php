<?php

namespace App\Http\Controllers;

use App\Models\EmailNotification;

class NotificationController extends Controller
{
    public function index()
{
    $notifications = EmailNotification::where('recipient_email', session('user_email'))
        ->orWhere('recipient_email', function($query) {
            $query->select('email')
                  ->from('users')
                  ->where('id', session('user_id'));
        })
        ->get();

    return view('notifications.index', compact('notifications'));
}


}