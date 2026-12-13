<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bookmark extends Model {
    use HasFactory;

    protected $table = 'bookmark';

    protected $fillable = [
        'wisatawan_id',
        'tempat_wisata_id',
        'tanggal_simpan',
        'catatan',
        'kategori'
    ];

    public function wisatawan()
    {
        return $this->belongsTo('App\\Models\\Wisatawan', 'wisatawan_id');
    }

    public function tempatWisata()
    {
        return $this->belongsTo('App\\Models\\TempatWisata', 'tempat_wisata_id');
    }
}