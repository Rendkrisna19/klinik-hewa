<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    // Halaman form janji
    public function janji()
    {
        // Jadwal dokter dengan jam kerja
        $doctors = [
            'drh. Dewi Naike Nainggolan,MSi' => '09:00 - 13:00',
            'drh. Sarah Minarni, MP' => '13:00 - 17:00',
            'drh. Bella Angela' => '17:00 - 20:00',
        ];

        return view('appointments.janji', compact('doctors'));
    }


    // ============================
    //  STORE: SIMPAN JANJI BARU
    //  LOGIC BARU SESUAI PERMINTAAN
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'email' => 'required|email',
            'telepon' => 'required|string|max:20',
            'tanggal' => 'required|date',
            'dokter' => 'required|string',
            'hewan' => 'required|string',
        ]);

        // Jadwal dokter berdasarkan praktek
        $jadwal = [
            'drh. Dewi Naike Nainggolan,MSi' => '09:00 - 13:00',
            'drh. Sarah Minarni, MP' => '13:00 - 17:00',
            'drh. Bella Angela' => '17:00 - 20:00',
        ];

        $dokter = $request->dokter;
        $tanggal = $request->tanggal;

        // HITUNG antrian berdasarkan dokter + tanggal yang sama
        $jumlahPasien = Appointment::where('dokter', $dokter)
            ->whereDate('tanggal', $tanggal)
            ->count();

        // Nomor antrian baru
        $nomorAntrian = $jumlahPasien + 1;

        // HITUNG JAM KEDATANGAN otomatis berdasarkan nomor antrian
        // Pecah jadwal jadi jam mulai & jam selesai
list($jamMulai, $jamSelesai) = explode(' - ', $jadwal[$dokter]);

$mulai = Carbon::parse($jamMulai);

// Hitung jam kedatangan otomatis
$jamKedatangan = $mulai->copy()->addMinutes(15 * ($nomorAntrian - 1));


        // Simpan data
        $appointment = Appointment::create([
            'user_id' => auth()->id(),
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'tanggal' => $tanggal,
            'dokter' => $dokter,
            'jam' => $jamKedatangan->format('H:i'),   // JAM AUTO
            'hewan' => $request->hewan,
            'queue_number' => $nomorAntrian,          // ANTRIAN AUTO
            'status' => 'Menunggu',
        ]);

        return redirect()->route('appointments.thankyou', $appointment->id);
    }


    // Halaman daftar janji milik user
    public function index()
    {
        $appointments = Appointment::where('user_id', auth()->id())->get();
        return view('appointments.index', compact('appointments'));
    }


    // Halaman Thank You (Nomor Antrian)
    public function thankyou($id)
    {
        $appointment = Appointment::findOrFail($id);
        return view('appointments.thankyou', compact('appointment'));
    }
}
