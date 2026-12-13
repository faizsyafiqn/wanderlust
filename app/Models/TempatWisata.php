<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempatWisata extends Model
{
    use HasFactory;

    protected $table = 'tempat_wisata';

    protected $fillable = [
        'pemilik_id',
        'nama_tempat',
        'kategori',
        'lokasi_kota',
        'alamat_lengkap',
        'deskripsi',
        'harga_tiket_mulai',
        'status',
        'foto_utama',
        'rating_rata_rata',
        'alasan_penolakan',
        'verified_by',
        'verified_at',
        'waktu_buka',
        'waktu_tutup',
        'fasilitas',
        'jam_buka',
        'jam_tutup',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function pemilik()
    {
        return $this->belongsTo(PemilikTempatWisata::class, 'pemilik_id', 'id');
    }

    public function fotos()
    {
        return $this->hasMany(FotoTempatWisata::class, 'tempat_wisata_id', 'id');
    }

    public function tikets()
    {
        return $this->hasMany(TiketTempatWisata::class, 'tempat_wisata_id', 'id');
    }

    public function ulasans()
    {
        return $this->hasMany(Ulasan::class, 'tempat_wisata_id', 'id');
    }
}