<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TiketTempatWisata extends Model {
    use HasFactory;

    protected $table = 'tiket_tempat_wisata';

    protected $fillable = [
        'tempat_wisata_id',
        'nama_tiket',
        'kategori',
        'harga',
        'harga_weekend',
        'jumlah',
        'deskripsi',
        'is_active',
        'status_aktif',
        'foto_tiket'
    ];

    public function tempatWisata() {
        return $this->belongsTo(TempatWisata::class);
    }

    public function transaksi() {
        return $this->hasMany(Transaksi::class, 'tiket_id');
    }
}