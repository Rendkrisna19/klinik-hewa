<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'alamat',
        'email',
        'telepon',
        'tanggal',
        'dokter',
        'jam',
        'hewan',
        'queue_number',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
