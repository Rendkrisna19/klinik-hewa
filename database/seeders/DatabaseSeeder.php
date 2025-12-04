<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;      // Admin
use App\Models\Doctor;
use App\Models\Perawat;
use App\Models\JadwalDokter;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ Buat Admin default
        User::create([
            'name' => 'Admin Klinik',
            'email' => 'admin@klinik.com',
            'password' => Hash::make('password123'), // ganti sesuai kebutuhan
            'role' => 'admin',
        ]);

        // 2️⃣ Buat Dokter dan Perawat + Jadwal
        $dokterData = [
            [
                'nama' => 'drh. Dewi Naike Nainggolan,MSi',
                'spesialis' => 'Umum',
                'jadwal' => '09:00 - 13:00',
                'perawat' => 'Siti'
            ],
            [
                'nama' => 'drh. Sarah Minarni, MP',
                'spesialis' => 'Bedah',
                'jadwal' => '13:00 - 17:00',
                'perawat' => 'Rina'
            ],
            [
                'nama' => 'drh. Bella Angela',
                'spesialis' => 'Vaksinasi',
                'jadwal' => '17:00 - 21:00',
                'perawat' => 'Lina'
            ],
        ];

        foreach ($dokterData as $dok) {
            // Simpan Dokter
            $doctor = Doctor::create([
                'nama' => $dok['nama'],
                'spesialis' => $dok['spesialis'],
                'jadwal' => $dok['jadwal'],
            ]);

            // Simpan Perawat pendamping dokter
            Perawat::create([
                'nama_perawat' => $dok['perawat'],
                'dokter_pendamping' => $dok['nama'],
                'jadwal' => $dok['jadwal'],
                'spesialisasi' => null,
                'no_hp' => null,
            ]);

            // Simpan JadwalDokter harian (Senin - Minggu)
            $hari = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
            foreach ($hari as $h) {
                JadwalDokter::create([
                    'nama_dokter' => $dok['nama'],
                    'hari' => $h,
                    'jam_praktek' => $dok['jadwal'],
                ]);
            }
        }
    }
}
