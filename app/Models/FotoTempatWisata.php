<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoTempatWisata extends Model {
    use HasFactory;

    protected $table = 'foto_tempat_wisata';

    protected $fillable = [
        'tempat_wisata_id',
        'foto_wisata',
        'urutan'
    ];

    public function tempatWisata() {
        return $this->belongsTo(TempatWisata::class);
    }
}