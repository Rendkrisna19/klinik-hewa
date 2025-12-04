<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor; // kalau nanti pakai database

class DoctorController extends Controller
{
    /**
     * Tampilkan halaman daftar dokter di dashboard admin
     */
    public function index()
    {
        // Jika sudah pakai database, ganti dengan:
        // $doctors = Doctor::all();

        // Data dummy sementara
      $doctors = [
    [
        'nama_dokter' => 'drh. Dewi Naike Nainggolan,MSi',
        'spesialis' => 'Umum',
        'perawat' => 'Perawat Sinta',
        'jadwal' => [
            'Senin' => ['jam_mulai' => '09:00', 'jam_selesai' => '13:00'],
            'Selasa' => ['jam_mulai' => '09:00', 'jam_selesai' => '13:00'],
            'Rabu' => ['jam_mulai' => '09:00', 'jam_selesai' => '13:00'],
            'Kamis' => ['jam_mulai' => '09:00', 'jam_selesai' => '13:00'],
            'Jumat' => ['jam_mulai' => '09:00', 'jam_selesai' => '13:00'],
            'Sabtu' => ['jam_mulai' => '09:00', 'jam_selesai' => '13:00'],
        ],
    ],
    [
        'nama_dokter' => 'drh. Sarah Minarni, MP',
        'spesialis' => 'Bedah',
        'perawat' => 'Perawat Rini',
        'jadwal' => [
            'Senin' => ['jam_mulai' => '13:00', 'jam_selesai' => '17:00'],
            'Selasa' => ['jam_mulai' => '13:00', 'jam_selesai' => '17:00'],
            'Rabu' => ['jam_mulai' => '13:00', 'jam_selesai' => '17:00'],
            'Kamis' => ['jam_mulai' => '13:00', 'jam_selesai' => '17:00'],
            'Jumat' => ['jam_mulai' => '13:00', 'jam_selesai' => '17:00'],
            'Sabtu' => ['jam_mulai' => '13:00', 'jam_selesai' => '17:00'],
        ],
    ],
    [
        'nama_dokter' => 'drh. Bella Angela',
        'spesialis' => 'Vaksinasi',
        'perawat' => 'Perawat Nanda',
        'jadwal' => [
            'Senin' => ['jam_mulai' => '17:00', 'jam_selesai' => '20:00'],
            'Selasa' => ['jam_mulai' => '17:00', 'jam_selesai' => '20:00'],
            'Rabu' => ['jam_mulai' => '17:00', 'jam_selesai' => '20:00'],
            'Kamis' => ['jam_mulai' => '17:00', 'jam_selesai' => '20:00'],
            'Jumat' => ['jam_mulai' => '17:00', 'jam_selesai' => '20:00'],
            'Sabtu' => ['jam_mulai' => '17:00', 'jam_selesai' => '19:00'],
        ],
    ],
];

        // Tampilkan view admin
        return view('admin.doctor.index', compact('doctors'));
    }

    /**
     * Mengembalikan data dokter dalam format JSON
     */
    public function getDoctors()
    {
        $doctors = [
            [
                'nama_dokter' => 'drh. Dewi Naike Nainggolan,MSi',
                'spesialis' => 'Umum',
                'jadwal' => ['hari' => 'Senin', 'jam_mulai' => '09:00', 'jam_selesai' => '13:00']
            ],
            [
                'nama_dokter' => 'drh. Sarah Minarni, MP',
                'spesialis' => 'Bedah',
                'jadwal' => ['hari' => 'Senin', 'jam_mulai' => '13:00', 'jam_selesai' => '17:00']
            ],
            [
                'nama_dokter' => 'drh. Bella Angela',
                'spesialis' => 'Vaksinasi',
                'jadwal' => ['hari' => 'Senin', 'jam_mulai' => '17:00', 'jam_selesai' => '20:00']
            ],
        ];

        return response()->json($doctors);
    }

    /**
     * Contoh method tambah dokter (bisa dikembangkan)
     */
    public function create()
    {
        return view('admin.doctor.create');
    }

    /**
     * Simpan dokter baru
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_dokter' => 'required|string|max:255',
            'spesialis' => 'required|string|max:255',
            'hari' => 'required|string|max:50',
            'jam_mulai' => 'required|string|max:10',
            'jam_selesai' => 'required|string|max:10',
        ]);

        // Simpan ke database jika pakai model Doctor
        // Doctor::create([...]);

        return redirect()->route('admin.doctor.index')->with('success', 'Dokter berhasil ditambahkan.');
    }

}
