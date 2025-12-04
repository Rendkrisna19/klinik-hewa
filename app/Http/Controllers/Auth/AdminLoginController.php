<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); // nama file blade kamu
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role_id == 1) {
                return redirect('/admin/dashboard');
            } else {
                Auth::logout();
                return back()->withErrors(['Akun ini bukan admin.']);
            }
        }

        return back()->withErrors(['Email atau password salah.']);
    }
}
