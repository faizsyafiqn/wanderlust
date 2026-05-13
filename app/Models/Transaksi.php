<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model {
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'wisatawan_id',
        'tiket_id',
        'jumlah_tiket',
        'status_transaksi',
        'tanggal_transaksi',
        'total_harga',
        'kode_transaksi',
        'catatan_transaksi'
    ];

    public function wisatawan() {
        return $this->belongsTo(Wisatawan::class);
    }

    public function tiket() {
        return $this->belongsTo(TiketTempatWisata::class, 'tiket_id');
    }

    public function pembayaran() {
        return $this->hasOne(Pembayaran::class);
    }
}