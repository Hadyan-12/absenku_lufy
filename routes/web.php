<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\FiturPenggunaController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Artisan;

Route::get('/server-cmd/{token}', function (string $token) {
    $secret = env('DEPLOY_SECRET_KEY', 'uprak2026');
    abort_unless(hash_equals($secret, $token), 403, 'Akses ditolak.');

    Artisan::call('view:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('cache:clear');

    return response()->json([
        'status' => 'Berhasil',
        'pesan' => 'view:clear, config:clear, route:clear, dan cache:clear sudah dijalankan.',
    ]);
});

Route::get('/portal-admin/login', [AbsensiController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/portal-admin/login', [AbsensiController::class, 'prosesAdminLogin'])->name('admin.login.proses');
Route::get('/portal-admin/register', [AbsensiController::class, 'showAdminRegister'])->name('admin.register');
Route::post('/portal-admin/register', [AbsensiController::class, 'prosesAdminRegister'])->name('admin.register.proses');

Route::get('/login', [AbsensiController::class, 'showLogin'])->name('login');
Route::post('/login', [AbsensiController::class, 'prosesLogin'])->name('login.proses');
Route::get('/register', [AbsensiController::class, 'showRegister'])->name('register');
Route::post('/register', [AbsensiController::class, 'prosesRegister'])->name('register.proses');

Route::post('/logout', [AbsensiController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/izin-sakit', [AbsensiController::class, 'halamanizin'])->name('absensi.izin');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');

    Route::put('/absensi/{id}', [AbsensiController::class, 'update'])->name('absensi.update');
    Route::delete('/absensi/{id}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
        Route::post('/admin/pengaturan-jam', [AbsensiController::class, 'simpanPengaturanJam'])->name('admin.pengaturan.jam');
    Route::post('/pengaturan-jam', [AbsensiController::class, 'simpanPengaturanJam'])->name('jam.update');
    
    Route::post('/absensi/{id}/persetujuan-edit', [AbsensiController::class, 'persetujuanEdit'])->name('absensi.persetujuan');
    Route::get('/absensi/kartu-qr/{id?}', [AbsensiController::class, 'kartuQr'])->name('absensi.qr.kartu');
    Route::get('/absensi/qr/{nis}/{token}', [AbsensiController::class, 'halamanScanQr'])->name('absensi.qr.scan');
    Route::post('/absensi/qr/{nis}/{token}', [AbsensiController::class, 'prosesScanQr'])->name('absensi.qr.simpan');

    Route::post('/absensi/{id}/minta-edit', [AbsensiController::class, 'mintaEdit'])->name('absensi.minta_edit');
    Route::put('/absensi/{id}/siswa-update', [AbsensiController::class, 'siswaUpdate'])->name('absensi.siswa_update');

    Route::get('/bukti/{id}/{tipe}', [AbsensiController::class, 'lihatBukti'])->name('absensi.bukti');
    
    Route::get('/absensi/cek-realtime', [AbsensiController::class, 'cekRealtime'])->name('absensi.cek.realtime');
    Route::get('/absensi/realtime', [AbsensiController::class, 'cekRealtime'])->name('absensi.realtime');

    Route::get('/profil', [AbsensiController::class, 'profilSiswa'])->name('profil.index');
    Route::put('/profil', [AbsensiController::class, 'updateProfilSiswa'])->name('profil.update');
    Route::get('/profil/foto', [FiturPenggunaController::class, 'lihatFotoProfil'])->name('profil.foto');
    Route::post('/profil/update-foto', [FiturPenggunaController::class, 'updateFotoProfil'])->name('profil.update.foto');
    Route::delete('/profil/hapus-akun', [AbsensiController::class, 'hapusAkunSiswa'])->name('profil.hapus_akun');

    Route::get('/more', [FiturPenggunaController::class, 'halamanMore'])->name('fitur.more');
    Route::post('/more/preferensi', [FiturPenggunaController::class, 'simpanPreferensi'])->name('fitur.preferensi');

    Route::get('/security', [FiturPenggunaController::class, 'halamanSecurity'])->name('fitur.security');
    Route::post('/security/pin', [FiturPenggunaController::class, 'simpanPin'])->name('fitur.security.pin');
    Route::post('/security/fingerprint', [FiturPenggunaController::class, 'simpanFingerprint'])->name('fitur.security.fingerprint');
    Route::post('/security/verifikasi-kunci', [FiturPenggunaController::class, 'verifikasiKunci'])->name('fitur.security.verifikasi');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/pesan/{lawanId}', [ChatController::class, 'ambilPesan'])->name('chat.ambil');
    Route::post('/chat/kirim', [ChatController::class, 'kirimPesan'])->name('chat.kirim');
    Route::put('/chat/edit/{id}', [ChatController::class, 'editPesan'])->name('chat.edit');
    Route::delete('/chat/hapus/{id}', [ChatController::class, 'hapusPesan'])->name('chat.hapus');
    Route::get('/chat/media/{id}', [ChatController::class, 'lihatMedia'])->name('chat.media');
    Route::post('/chat/pengaturan', [ChatController::class, 'simpanPengaturanChat'])->name('chat.pengaturan');
});