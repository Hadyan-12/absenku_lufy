<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use Notifiable;

   protected $fillable = [
        'name',
        'email',
        'password',
        'nis',
        'kelas',
        'no_hp_ortu',
        'role',
        'gender',
        'negara_wilayah',
        'foto_profil',
        'pin_keamanan',
        'pin_aktif',
        'fingerprint_aktif',
        'webauthn_credential_id',
        'bahasa',
        'dark_mode',
        'chat_auto_delete_24h',
        'chat_wallpaper',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'pin_keamanan',
    ];

    protected $casts = [
        'email_verified_at'    => 'datetime',
        'password'             => 'hashed',
        'pin_aktif'            => 'boolean',
        'fingerprint_aktif'    => 'boolean',
        'dark_mode'            => 'boolean',
        'chat_auto_delete_24h' => 'boolean',
    ];

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function getOrCreateQrToken(): string
    {
        if (empty($this->qr_token)) {
            $this->qr_token = Str::random(32);
            $this->save();
        }
        return $this->qr_token;
    }
}