<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penilaian extends Model {
    use HasFactory;

    protected $table = 'penilaian';

    protected $fillable = [
        'wisatawan_id',
        'tempat_wisata_id',
        'penilaian',
        'ulasan',
        'judul_ulasan',
        'foto_ulasan',
        'tanggal_penilaian',
        'status_penilaian'
    ];

    public function wisatawan() {
        return $this->belongsTo(Wisatawan::class);
    }

    public function tempatWisata() {
        return $this->belongsTo(TempatWisata::class);
    }
}