<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topup extends Model
{
    use HasFactory;

    protected $table = 'topups';

    protected $fillable = [
        'id_user',
        'nominal',
        'metode_pembayaran',
        'status',
        'kode_pembayaran',
        'alasan_penolakan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
