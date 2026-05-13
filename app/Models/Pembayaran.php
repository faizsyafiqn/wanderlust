<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pembayaran extends Model {
    use HasFactory;

    protected $table = 'pembayaran';

    // Primary key 'id' sudah dideteksi otomatis oleh Laravel

    protected $fillable = [
        'transaksi_id',
        'tanggal_bayar',
        'jumlah_pembayaran',
        'metode_pembayaran',
        'status_pembayaran',
        'bukti_pembayaran'
    ];

    public function transaksi() {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }
}