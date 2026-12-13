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
        'catatan_transaksi',
        'is_used',
        'scanned_at',
        'scanned_by',
    ];

    protected $casts = [
        'is_used' => 'boolean',
        'scanned_at' => 'datetime',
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

    public function scanner() {
        return $this->belongsTo(User::class, 'scanned_by', 'id_user');
    }

    public function isUsed(): bool {
        return (bool) $this->is_used || $this->scanned_at !== null;
    }
}