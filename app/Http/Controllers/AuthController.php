<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
{
    $user = User::where('email', $request->email)
                ->where('password', $request->password)
                ->first();

    if ($user) {

        session([
            'user_id' => $user->id,
            'user_name' => $user->full_name,
            'user_email' => $user->email,
            'role' => $user->role
        ]);

        if ($user->role == 'admin') {
            return redirect('/admin/dashboard');
        }

        return redirect('/dashboard');
    }

    return back()->with('error', 'Invalid credentials');
}
    public function dashboard()
    {
        if (!Session::has('user_id')) {
            return redirect('/login');
        }

        return view('dashboard');
    }

    public function logout()
    {
        Session::flush();
        return redirect('/login');
    }

    public function showSignup()
{
    return view('signup');
}

public function register(Request $request) {
        $request->validate([
            'full_name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:3',
        ]);

        User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'customer'
        ]);

        return redirect('/login')->with('success', 'Account created successfully!');
    }


}
