<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanJam extends Model
{
    protected $fillable = [
        'masuk_mulai',
        'masuk_selesai',
        'pulang_mulai',
        'pulang_selesai',
        'apk_buka',
        'apk_tutup',
        'mode_apk',
    ];
}