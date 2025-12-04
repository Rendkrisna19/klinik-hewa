<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $table = 'doctors';
    protected $fillable = ['nama', 'spesialis', 'jadwal'];

    // Relasi ke jadwal dokter
    public function jadwals()
    {
        return $this->hasMany(JadwalDokter::class, 'nama_dokter', 'nama'); 
        // 'nama_dokter' = kolom di jadwal_dokters
        // 'nama' = kolom di doctors
    }

    // Relasi ke perawat pendamping
    public function perawats()
    {
        return $this->hasMany(Perawat::class, 'dokter_pendamping', 'nama');
    }
}
