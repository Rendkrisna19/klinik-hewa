<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AdminAppointmentController extends Controller
{
    // Menampilkan semua janji temu
    public function index()
    {
        $appointments = Appointment::orderBy('tanggal', 'desc')->get();
        return view('admin.janji_temu', compact('appointments'));
    }

    // Ubah status janji + kirim WhatsApp otomatis
    public function updateStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        // update status
        $appointment->status = $request->status;
        $appointment->save();

        // kirim WA otomatis
        $this->sendWhatsAppReminder($appointment);

        return redirect()
            ->route('admin.janji_temu')
            ->with('success', 'Status berhasil diperbarui dan pesan WhatsApp telah dikirim!');
    }

    // ==== FUNGSI KIRIM PESAN WHATSAPP ====
    private function sendWhatsAppReminder($appointment)
    {
        $token = "ISI_DENGAN_TOKEN_FONNTE_MU";

        // pesan sesuai status
        if ($appointment->status == "Diterima") {
            $message = "
Halo {$appointment->nama}! 😊

Janji temu hewan peliharaan kamu SUDAH DISETUJUI ✔️

📅 Tanggal: {$appointment->tanggal}
⏰ Jam: {$appointment->jam}
👨‍⚕️ Dokter: {$appointment->dokter}

Silakan datang 10 menit sebelum jadwal ya.
Terima kasih! 🙏
";
        } elseif ($appointment->status == "Dibatalkan") {
            $message = "
Halo {$appointment->nama} 👋

Maaf, janji temu kamu BELUM BISA kami setujui ❌  
Silakan pilih jadwal lain ya.

Terima kasih 🙏
";
        } else {
            return; // status lain → tidak kirim WA
        }

        // === API FONNTE ===
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.fonnte.com/send",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'target' => $appointment->telepon,
                'message' => $message,
            ],
            CURLOPT_HTTPHEADER => [
                "Authorization: $token"
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);
    }
}
