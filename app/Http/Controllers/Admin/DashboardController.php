<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Perawat;
use App\Models\JanjiTemu;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung jumlah dokter
        $jumlahDokter = Doctor::count();

        // Hitung jumlah perawat
        $jumlahPerawat = Perawat::count();

        // Hitung jumlah janji temu hari ini
        $jumlahJanjiTemu = JanjiTemu::whereDate('tanggal', Carbon::today())->count();

        return view('admin.dashboard', compact('jumlahDokter', 'jumlahPerawat', 'jumlahJanjiTemu'));
    }
}
