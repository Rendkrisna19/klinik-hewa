<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Carbon\Carbon;

class PerawatController extends Controller
{
    public function index(Request $request)
    {
        // Ambil dokter & tanggal dari query
        $filterDokter = $request->dokter;
        $filterTanggal = $request->tanggal;

        // Ambil daftar dokter unik
        $daftarDokter = Appointment::select('dokter')
            ->distinct()
            ->pluck('dokter');

        // Query appointments
        $appointments = Appointment::when($filterDokter, function ($query) use ($filterDokter) {
                return $query->where('dokter', $filterDokter);
            })
            ->when($filterTanggal, function ($query) use ($filterTanggal) {
                return $query->whereDate('tanggal', $filterTanggal);
            })
            ->orderBy('tanggal', 'desc')
            ->get();

        // Statistik
        $total = Appointment::count();
        $today = Appointment::whereDate('tanggal', Carbon::today())->count();
        $menunggu = Appointment::where('status', 'Menunggu')->count();
        $selesai = Appointment::where('status', 'Selesai')->count();

        return view('perawat.appointments', compact(
            'appointments',
            'total',
            'today',
            'menunggu',
            'selesai',
            'daftarDokter',
            'filterDokter',
            'filterTanggal'
        ));
    }

    // ===========================
    // UPDATE STATUS
    // ===========================
    public function updateStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();

        return back()->with('success', 'Status berhasil diperbarui');
    }
}
