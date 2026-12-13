<?php

namespace App\Models;

use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable {
    use HasApiTokens, HasFactory, Notifiable;

    protected $primaryKey = 'id_user';
    protected $fillable = [
        'name',
        'email',
        'foto_profil',
        'password',
        'bio',
        'role',
        'google_id',
        'status',
        'alasan_pemblokiran',
    ];

    protected $hidden = [
        'password',
    ];

    public function administrator() {
        return $this->hasOne(Administrator::class, 'id_user');
    }

    public function wisatawan(){
        return $this->hasOne(Wisatawan::class, 'id_user', 'id_user');
    }

    public function pemilikTempatWisata() {
       return $this->hasOne(PemilikTempatWisata::class, 'id_user', 'id_user');
    }

    public function bookmarks() {
        return $this->hasManyThrough(Bookmark::class, Wisatawan::class, 'id_user', 'wisatawan_id', 'id_user', 'id');
    }

    /**
     * Send the password reset notification using Wanderlust's custom notification.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
