<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $fillable = [
    'user_id',
    'tanggal',
    'jam_masuk',
    'jam_pulang',
    'status',
    'keterangan',
    'konfirmasi_ortu',
    'bukti_foto',
    'bukti_video',
    'file_hash',
    'izin_edit_status',
    'alasan_edit',
    'izin_edit_sampai',
];

    protected $casts = [
        'izin_edit_sampai' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bisaDieditSiswa(): bool
    {
        if ($this->izin_edit_status !== 'approved' || !$this->izin_edit_sampai) {
            return false;
        }

        $batas = \Carbon\Carbon::parse($this->izin_edit_sampai, 'Asia/Jakarta');
        return now('Asia/Jakarta')->lte($batas);
    }
}