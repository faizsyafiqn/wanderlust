<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PemilikTempatWisata extends Model {
    use HasFactory;

    protected $table = 'pemilik_tempat_wisata';

    // Ini sudah benar
    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = [
        'id_user',
        'jabatan',
        'nomor_telepon',
        'nama_organisasi',
        'alamat_bisnis',
        'npwp',
        'siu',
        'foto_organisasi',
        'status_akun',
        'catatan_revisi',
        'alasan_penolakan',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function tempatWisata() {
        // PERBAIKAN: Harus 'pemilik_id' sesuai dengan nama kolom di database
        // Parameter: (ModelTujuan, Foreign_Key_di_tabel_Wisata, Local_Key_di_tabel_PTW)
        return $this->hasMany(TempatWisata::class, 'pemilik_id', 'id');
    }

    public function verifiedByAdmin() {
        return $this->belongsTo(User::class, 'verified_by', 'id_user');
    }
}