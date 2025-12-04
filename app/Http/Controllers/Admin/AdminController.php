<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Perawat;
use App\Models\Appointment;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $dokterShift = Doctor::all();
        $totalDokter = $dokterShift->count();

        $perawatShift = Perawat::all();
        $totalPerawat = $perawatShift->count();

        $today = Carbon::today()->toDateString();
        $janjiHariIni = Appointment::whereDate('tanggal', $today)->count();

        $laporanBulanIni = Appointment::whereMonth('tanggal', Carbon::now()->month)
            ->whereYear('tanggal', Carbon::now()->year)
            ->count();

        return view('admin.dashboard', compact(
            'totalDokter',
            'totalPerawat',
            'dokterShift',
            'perawatShift',
            'janjiHariIni',
            'laporanBulanIni'
        ));
    }

    // =====================================================
    // HALAMAN LIST APPOINTMENT (dengan search + filter)
    // =====================================================
    public function janjiTemu()
    {
        $query = Appointment::query();

        // Search
        if ($search = request('search')) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%$search%")
                  ->orWhere('hewan', 'like', "%$search%")
                  ->orWhere('dokter', 'like', "%$search%");
            });
        }

        // Filter tanggal
        if ($tanggal = request('tanggal')) {
            $query->whereDate('tanggal', $tanggal);
        }

        // Filter bulan
        if ($bulan = request('bulan')) {
            $query->whereMonth('tanggal', $bulan);
        }

        // Filter tahun
        if ($tahun = request('tahun')) {
            $query->whereYear('tanggal', $tahun);
        }

        // Final result
        $appointments = $query->orderBy('tanggal', 'desc')->get();

        return view('admin.janji_temu', compact('appointments'));
    }

    // =====================================================
    // STORE ADMIN — JAM OTOMATIS & ANTRIAN
    // =====================================================
    public function storeJanji(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'email' => 'nullable|email',
            'telepon' => 'required|string|max:20',
            'tanggal' => 'required|date',
            'dokter' => 'required|string',
            'hewan' => 'required|string',
            'status' => 'nullable|string',
            'user_id' => 'nullable'
        ]);

        // Jadwal dokter
        $jadwal = [
            'drh. Dewi Naike Nainggolan,MSi' => '09:00 - 13:00',
            'drh. Sarah Minarni, MP'         => '13:00 - 17:00',
            'drh. Bella Angela'              => '17:00 - 20:00',
        ];

        $dokter   = $request->dokter;
        $tanggal  = $request->tanggal;

        // Hitung antrian
        $jumlahPasien = Appointment::where('dokter', $dokter)
            ->whereDate('tanggal', $tanggal)
            ->count();

        $nomorAntrian = $jumlahPasien + 1;

        // Hitung jam sesuai antrian (15 menit per pasien)
        list($mulai, $selesai) = explode(' - ', $jadwal[$dokter]);
        $jamMulai = Carbon::parse($mulai);
        $jamKedatangan = $jamMulai->copy()->addMinutes(15 * ($nomorAntrian - 1));

        // Simpan data
        Appointment::create([
            'user_id' => $request->user_id ?? auth()->id(),
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'tanggal' => $tanggal,
            'dokter' => $dokter,
            'jam' => $jamKedatangan->format('H:i'),
            'hewan' => $request->hewan,
            'queue_number' => $nomorAntrian,
            'status' => $request->status ?? 'Menunggu',
        ]);

        return redirect()->back()->with('success', 'Janji temu berhasil dibuat!');
    }

    // =====================================================
    // EXPORT PDF BULANAN
    // =====================================================
    public function exportLaporanBulananPdf(Request $request)
    {
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);

        $appointments = Appointment::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->where('status', 'Selesai')
            ->get();

        $total = $appointments->count();

        $pdf = Pdf::loadView('admin.laporan_bulanan_pdf', [
            'appointments' => $appointments,
            'total' => $total,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ])->setPaper('A4', 'portrait');

        return $pdf->download("Laporan-Bulanan-$bulan-$tahun.pdf");
    }

    // =====================================================
    // LAPORAN BULANAN
    // =====================================================
   public function laporanBulanan(Request $request)
{
    // Ambil bulan & tahun dari request (default: bulan & tahun sekarang)
    $bulan = $request->get('bulan', now()->month);
    $tahun = $request->get('tahun', now()->year);

    // Ambil data yang selesai saja
    $appointments = Appointment::whereMonth('tanggal', $bulan)
        ->whereYear('tanggal', $tahun)
        ->where('status', 'Selesai')
        ->get();

    // Statistik (hanya selesai)
    $total = $appointments->count();

    return view('admin.laporan_bulanan', compact(
        'appointments',
        'total',
        'bulan',
        'tahun'
    ));
}

    // =====================================================
    // LOGOUT
    // =====================================================
    public function logout()
    {
        Auth::logout();
        return redirect('/login')->with('success', 'Logged out successfully');
    }
}
