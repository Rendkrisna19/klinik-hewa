<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use \Illuminate\Foundation\Auth\AuthenticatesUsers;

    protected function authenticated(Request $request, $user)
    {
        if ($user->role_id == 1) {
            // Admin
            return redirect('/admin/dashboard');

        } elseif ($user->role_id == 2) {
            // Perawat
            return redirect()->route('perawat.appointments');

        } elseif ($user->role_id == 3) {
            // Pasien
            return redirect('/index');
        }

        // Jika tidak diketahui
        Auth::logout();
        return redirect('/login')->withErrors(['role' => 'Role tidak dikenali.']);
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
