<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Lindungi semua halaman di controller ini dengan middleware auth.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Tampilkan halaman dashboard setelah login.
     */
    public function index()
    {
        // Tampilkan tampilan dashboard (bukan redirect)
        return view('dashboard');
    }
}
