<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PengaturanJam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        PengaturanJam::firstOrCreate(['id' => 1], [
            'masuk_mulai'    => '06:00',
            'masuk_selesai'  => '11:59',
            'pulang_mulai'   => '12:00',
            'pulang_selesai' => '23:59',
        ]);

        User::firstOrCreate(['nis' => 'admin'], [
            'name'       => 'Administrator',
            'email'      => 'admin@sekolah.com',
            'kelas'      => 'Operator',
            'no_hp_ortu' => '-',
            'password'   => Hash::make('123456'),
            'role'       => 'admin',
        ]);

        User::firstOrCreate(['nis' => '5666'], [
            'name'       => 'Budi',
            'email'      => '5666@sekolah.com',
            'kelas'      => 'XII RPL 1',
            'no_hp_ortu' => '0812-3456-7890 (Bpk. Budi)',
            'password'   => Hash::make('123456'),
            'role'       => 'siswa',
        ]);
    }
}