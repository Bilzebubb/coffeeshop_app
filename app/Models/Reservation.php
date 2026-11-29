<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = ['nama', 'email', 'telepon', 'tanggal', 'jam', 'jumlah_orang', 'catatan'];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
