<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use App\Models\PengaturanJam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use chillerlan\QRCode\QRCode;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    private function getJamAturan()
    {
        return PengaturanJam::first() ?? PengaturanJam::create([
            'jam_masuk'     => '07:00:00',
            'jam_pulang'    => '15:00:00',
            'batas_alpa'    => '09:00:00',
            'status_server' => 'buka',
            'pesan_tutup'   => 'Aplikasi absensi sedang ditutup (Istirahat / Tutup sampai besok).'
        ]);
    }

    private function waktuWib()
    {
        return Carbon::now('Asia/Jakarta');
    }

    public function index(Request $request)
    {
        $user    = Auth::user();
        $isAdmin = ($user->role === 'admin');
        $hariIni = $this->waktuWib()->toDateString();
        $wktSkrg = $this->waktuWib()->format('H:i:s');

        $jamAturan = $this->getJamAturan();

        if (!$isAdmin) {
            $existing = Absensi::where('user_id', $user->id)->where('tanggal', $hariIni)->first();
            if (!$existing && $wktSkrg > $jamAturan->batas_alpa) {
                Absensi::create([
                    'user_id'    => $user->id,
                    'tanggal'    => $hariIni,
                    'status'     => 'Alpa',
                    'keterangan' => 'Alpa Otomatis (Tidak absen sampai pukul ' . $jamAturan->batas_alpa . ' WIB)'
                ]);
            }
        }

        if (!$isAdmin && $jamAturan->status_server === 'tutup') {
            return view('absensi.tutup', compact('user', 'jamAturan'));
        }

        $todayData = Absensi::where('user_id', $user->id)->where('tanggal', $hariIni)->first();

        $query = Absensi::with('user')
            ->join('users', 'absensis.user_id', '=', 'users.id')
            ->select('absensis.*');

        if (!$isAdmin) {
            $query->where('absensis.user_id', $user->id);
        }

        if ($request->filled('cari')) {
            $keyword = trim($request->cari);
            $query->where(function ($q) use ($keyword) {
                $q->where('users.name', 'like', "%{$keyword}%")
                  ->orWhere('users.nis', 'like', "%{$keyword}%")
                  ->orWhere('absensis.status', 'like', "%{$keyword}%");
            });
        }

        $daftarAbsensi = $query->orderBy('absensis.tanggal', 'desc')->orderBy('users.name', 'asc')->get();
        $baseHost = $request->getSchemeAndHttpHost(); // Otomatis mendeteksi IP/Host Laragon (misal http://192.168.x.x:8080)

        return view('absensi.index', compact(
            'user', 'isAdmin', 'hariIni', 'jamAturan', 'todayData', 'daftarAbsensi', 'baseHost'
        ));
    }

    public function simpanPengaturanJam(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            abort(403, 'Akses khusus Admin.');
        }

        $request->validate([
            'jam_masuk'     => 'required',
            'jam_pulang'    => 'required',
            'batas_alpa'    => 'required',
            'status_server' => 'required|in:buka,tutup',
            'pesan_tutup'   => 'nullable|string|max:255',
        ]);

        $aturan = $this->getJamAturan();
        $aturan->update([
            'jam_masuk'     => $request->jam_masuk,
            'jam_pulang'    => $request->jam_pulang,
            'batas_alpa'    => $request->batas_alpa,
            'status_server' => $request->status_server,
            'pesan_tutup'   => $request->pesan_tutup ?? 'Aplikasi absensi sedang ditutup sementara.',
        ]);

        return back()->with('sukses', 'Pengaturan jam & status server berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $hariIni = $this->waktuWib()->toDateString();
        $wktSkrg = $this->waktuWib()->format('H:i:s');
        $jamAturan = $this->getJamAturan();

        if ($jamAturan->status_server === 'tutup') {
            return back()->with('error', 'Server sedang ditutup oleh Admin. Presensi ditolak.');
        }

        $request->validate([
            'status'     => 'required|in:Hadir,Izin,Sakit',
            'keterangan' => 'nullable|string|max:255',
            'bukti_foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $fotoPath = null;
        if ($request->hasFile('bukti_foto')) {
            $fotoPath = $request->file('bukti_foto')->store('bukti_absen', 'public');
        }

        Absensi::updateOrCreate(
            ['user_id' => $user->id, 'tanggal' => $hariIni],
            [
                'status'     => $request->status,
                'jam_masuk'  => $wktSkrg,
                'keterangan' => $request->keterangan ?: ($request->status === 'Hadir' ? 'Hadir tepat waktu' : $request->status),
                'bukti_foto' => $fotoPath,
            ]
        );

        return back()->with('sukses', 'Presensi kehadiran berhasil dikirim pada pukul ' . $wktSkrg . ' WIB.');
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') { abort(403); }

        $request->validate([
            'status'     => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $absensi = Absensi::findOrFail($id);
        $absensi->update([
            'status'     => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('sukses', 'Data presensi berhasil diperbarui oleh Admin.');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') { abort(403); }

        $absensi = Absensi::findOrFail($id);
        if ($absensi->bukti_foto && Storage::disk('public')->exists($absensi->bukti_foto)) {
            Storage::disk('public')->delete($absensi->bukti_foto);
        }
        $absensi->delete();

        return back()->with('sukses', 'Data presensi berhasil dihapus.');
    }

    public function kartuQr(Request $request, $id = null)
    {
        $user = Auth::user();
        $isAdmin = ($user->role === 'admin');

        $daftarSiswa = ($isAdmin && !$id)
            ? User::where('role', 'siswa')->orderBy('name', 'asc')->get()
            : User::where('id', ($isAdmin ? $id : $user->id))->get();

        $baseHost = $request->getSchemeAndHttpHost();

        $kartuList = $daftarSiswa->map(function ($siswa) use ($baseHost) {
            $token = $siswa->getOrCreateQrToken();
            $scanUrl = $baseHost . '/absensi/qr/' . urlencode($siswa->nis) . '/' . $token;
            return (object) [
                'siswa'   => $siswa,
                'scanUrl' => $scanUrl,
                'qrImage' => (new QRCode())->render($scanUrl),
            ];
        });

        return view('absensi.qr-kartu', compact('user', 'isAdmin', 'kartuList', 'baseHost'));
    }

    public function halamanScanQr($nis, $token)
    {
        $user = Auth::user();
        if (!$user || ($user->role === 'siswa' && $user->nis !== $nis)) {
            abort(403, 'Akses pemindaian QR khusus untuk akun pemilik yang sedang aktif.');
        }

        $jamAturan = $this->getJamAturan();
        if ($jamAturan->status_server === 'tutup') {
            $siswa = User::where('nis', $nis)->firstOrFail();
            return view('absensi.tutup', compact('user', 'jamAturan', 'siswa'));
        }

        $siswa = User::where('nis', $nis)->where('qr_token', $token)->where('role', 'siswa')->firstOrFail();
        $hariIni = $this->waktuWib()->toDateString();
        $todayData = Absensi::where('user_id', $siswa->id)->where('tanggal', $hariIni)->first();

        return view('absensi.scan_qr', compact('siswa', 'token', 'user', 'todayData', 'jamAturan'));
    }

    public function prosesLogin(Request $request) 
    {
        $request->validate(['nis' => 'required', 'password' => 'required']);
        $field = filter_var($request->nis, FILTER_VALIDATE_EMAIL) ? 'email' : 'nis';

        if (Auth::attempt([$field => $request->nis, 'password' => $request->password, 'role' => 'siswa'])) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }
        return back()->withErrors(['nis' => 'NIS/Email atau password salah.'])->withInput();
    }

    public function prosesAdminLogin(Request $request) 
    {
        $request->validate(['nis' => 'required', 'password' => 'required']);
        $field = filter_var($request->nis, FILTER_VALIDATE_EMAIL) ? 'email' : 'nis';

        if (Auth::attempt([$field => $request->nis, 'password' => $request->password, 'role' => 'admin'])) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }
        return back()->withErrors(['nis' => 'Akses ditolak! Bukan akun Administrator.'])->withInput();
    }

    public function logout(Request $request) 
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function cekRealtime()
    {
        $jamAturan = $this->getJamAturan();
        return response()->json([
            'status_server' => $jamAturan->status_server,
            'apk_tutup'     => ($jamAturan->status_server === 'tutup')
        ]);
    }
}