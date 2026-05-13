<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisatawan extends Model
{
    use HasFactory;

    protected $table = 'wisatawan';
    
    // UBAH INI: Pastikan menggunakan 'id' sesuai kolom di phpMyAdmin Anda
    protected $primaryKey = 'id'; 

    protected $fillable = [
        'id_user',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'usia',
        'status_akun',
        'kota_asal',
        'preferensi_wisata'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}