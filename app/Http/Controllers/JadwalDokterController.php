<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JadwalDokterController extends Controller
{
    public function index()
    {
        // arahkan ke folder view: resources/views/admin/jadwal/index.blade.php
        return view('admin.jadwal.index');
    }
}
