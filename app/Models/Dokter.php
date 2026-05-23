<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokter';

    protected $fillable = [
        'nama_dokter',
        'foto'
    ];

    public function jadwal_dokter()
    {
        return $this->hasMany(JadwalDokter::class);
    }

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class);
    }
}