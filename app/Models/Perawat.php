<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perawat extends Model
{
    use HasFactory;

    protected $fillable = ['nama_perawat','jadwal','spesialisasi','no_hp','dokter_pendamping'];

    // Relasi ke dokter pendamping
    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'dokter_pendamping', 'nama');
    }
}
