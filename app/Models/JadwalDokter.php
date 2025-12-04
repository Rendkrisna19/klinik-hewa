<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalDokter extends Model
{
    use HasFactory;

    protected $table = 'jadwal_dokters';
    protected $fillable = ['nama_dokter', 'hari', 'jam_praktek'];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'nama_dokter', 'nama');
    }
}
