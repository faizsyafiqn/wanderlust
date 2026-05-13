<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TempatWisata extends Model {
    use HasFactory;

    // Pastikan nama tabel persis dengan yang di database
    protected $table = 'tempat_wisata'; 

    // Laravel otomatis mendeteksi 'id' sebagai primary key, jadi tidak perlu ditulis manual
    // protected $primaryKey = 'id'; 

    protected $fillable = [
        'pemilik_id',
        'nama_tempat',
        'kategori',
        'lokasi_kota',
        'alamat_lengkap',
        'deskripsi',
        'harga_tiket_mulai',
        'rating_rata_rata',
        'foto_utama'
    ];

    // --- RELASI ANTAR TABEL ---
    public function pemilik() {
        return $this->belongsTo(PemilikTempatWisata::class, 'pemilik_id');
    }

    // Catatan: Relasi ke tabel anak (Tiket, Foto, Penilaian, dll) 
    // akan kita rapikan nanti saat kita mengerjakan fitur detail & transaksi.
    // Sementara ini saya comment dulu agar tidak error saat memuat katalog.
    
    /*
    public function tiketTempatWisata() {
       return $this->hasMany(TiketTempatWisata::class, 'tempat_wisata_id');
    }

    public function fotoTempatWisata() {
        return $this->hasMany(FotoTempatWisata::class, 'tempat_wisata_id');
    }

    public function penilaian() {
        return $this->hasMany(Penilaian::class, 'tempat_wisata_id');
    }

    public function bookmark() {
        return $this->hasMany(Bookmark::class, 'tempat_wisata_id');
    }
    */
}