<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;

class RekapBulananController extends Controller
{
    public function up(): void
{
    Schema::table('absensis', function (Blueprint $table) {
        $table->string('catatan_guru')->nullable()->after('keterangan');
    });
}
}