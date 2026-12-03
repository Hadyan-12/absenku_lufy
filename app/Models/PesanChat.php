<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PesanChat extends Model
{
    protected $table = 'pesan_chats';

    protected $fillable = [
        'pengirim_id',
        'penerima_id',
        'tipe',
        'isi_pesan',
        'file_media',
        'durasi_audio',
        'is_edited',
        'dibaca_at',
        'expires_at',
    ];

    protected $casts = [
        'is_edited'  => 'boolean',
        'dibaca_at'  => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }

    public function penerima()
    {
        return $this->belongsTo(User::class, 'penerima_id');
    }

    /**
     * Menghapus permanen pesan & file media yang sudah melewati batas 24 jam
     */
    public static function bersihkanPesanKedaluwarsa(): void
    {
        $expired = static::whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->get();

        foreach ($expired as $item) {
            if ($item->file_media && Storage::disk('public')->exists($item->file_media)) {
                Storage::disk('public')->delete($item->file_media);
            }
            $item->delete();
        }
    }
}