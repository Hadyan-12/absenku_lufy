<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use App\Models\PesanChat;
use App\Models\PengaturanJam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $user    = Auth::user();
        $isAdmin = ($user->role === 'admin');
        $hariIni = now()->toDateString();

        $jamAturan = PengaturanJam::first() ?? (object)[
            'masuk_mulai'    => '06:00',
            'masuk_selesai'  => '11:59',
            'pulang_mulai'   => '12:00',
            'pulang_selesai' => '23:59',
            'status_server'  => 'buka',
            'pesan_tutup'    => 'Server absensi sedang ditutup sementara.'
        ];

        $todayData = Absensi::where('user_id', $user->id)
            ->where('tanggal', $hariIni)
            ->first();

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

        if ($request->filled('tgl')) {
            $query->whereDate('absensis.tanggal', $request->tgl);
        }

        $daftarAbsensi = $query
            ->orderBy('absensis.tanggal', 'desc')
            ->orderBy('users.name', 'asc')
            ->get();

        $daftarSiswa = $isAdmin
            ? User::where('role', 'siswa')->orderBy('name', 'asc')->get()
            : collect();

        return view('absensi.index', compact(
            'user',
            'isAdmin',
            'hariIni',
            'jamAturan',
            'todayData',
            'daftarAbsensi',
            'daftarSiswa'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $hariIni = now()->toDateString();

        $request->validate([
            'status'     => 'required|string',
            'keterangan' => 'nullable|string|max:255',
            'bukti_foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'bukti_video'=> 'nullable|mimes:mp4,mov,avi|max:10240',
        ]);

        $fotoPath = null;
        if ($request->hasFile('bukti_foto')) {
            $fotoPath = $request->file('bukti_foto')->store('bukti_absen', 'public');
        }

        $videoPath = null;
        if ($request->hasFile('bukti_video')) {
            $videoPath = $request->file('bukti_video')->store('bukti_absen', 'public');
        }

        Absensi::updateOrCreate(
            [
                'user_id' => $user->id,
                'tanggal' => $hariIni,
            ],
            [
                'status'      => $request->status,
                'keterangan'  => $request->keterangan,
                'bukti_foto'  => $fotoPath,
                'bukti_video' => $videoPath,
            ]
        );

        return back()->with('sukses', 'Presensi kehadiran berhasil dikirim.');
    }

    public function halamanizin()
    {
        $user = Auth::user();
        $riwayatIzin = Absensi::where('user_id', $user->id)
            ->whereIn('status', ['Izin', 'Sakit'])
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('absensi.izin', compact('user', 'riwayatIzin'));
    }

    public function profilSiswa()
    {
        $user = Auth::user();
        $isAdmin = ($user->role === 'admin');

        return view('absensi.profil', compact('user', 'isAdmin'));
    }

    public function updateProfilSiswa(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'        => 'required|string|max:100',
            'kelas'       => 'nullable|string|max:50',
            'no_hp_ortu'  => 'nullable|string|max:100',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $user->name = trim($request->input('name'));
        $user->kelas = trim($request->input('kelas', $user->kelas));
        $user->no_hp_ortu = trim($request->input('no_hp_ortu', $user->no_hp_ortu));

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $user->foto_profil = $request->file('foto_profil')->store('profil_foto', 'public');
        }

        if ($request->filled('password_baru')) {
            $request->validate([
                'password_lama' => 'required|string',
                'password_baru' => 'required|string|min:6|confirmed',
            ]);

            if (!Hash::check($request->input('password_lama'), $user->password)) {
                return back()->with('error', 'Kata sandi lama Anda salah.');
            }

            $user->password = Hash::make($request->input('password_baru'));
        }

        $user->save();

        return redirect()->route('profil.index')->with('sukses', 'Profil berhasil diperbarui.');
    }

    public function hapusAkunSiswa(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return back()->with('error', 'Akun Administrator tidak dapat dihapus.');
        }

        $request->validate(['konfirmasi_password' => 'required|string']);

        if (!Hash::check($request->input('konfirmasi_password'), $user->password)) {
            return back()->with('error', 'Kata sandi konfirmasi salah.');
        }

        $daftarAbsensi = Absensi::where('user_id', $user->id)->get();
        foreach ($daftarAbsensi as $abs) {
            if ($abs->bukti_foto && Storage::disk('public')->exists($abs->bukti_foto)) {
                Storage::disk('public')->delete($abs->bukti_foto);
            }
            if ($abs->bukti_video && Storage::disk('public')->exists($abs->bukti_video)) {
                Storage::disk('public')->delete($abs->bukti_video);
            }
        }

        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $user->delete();

        return redirect()->route('login')->with('sukses', 'Akun berhasil dihapus.');
    }

    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }
    public function showAdminLogin() { return view('auth.admin_login'); }
    public function showAdminRegister() { return view('auth.admin_register'); }

    public function prosesLogin(Request $request) 
    {
        $request->validate([
            'nis' => 'required',
            'password' => 'required'
        ]);

        $field = filter_var($request->nis, FILTER_VALIDATE_EMAIL) ? 'email' : 'nis';

        if (Auth::attempt([$field => $request->nis, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors(['nis' => 'NIS/Email atau password yang Anda masukkan salah.'])->withInput();
    }

    public function prosesAdminLogin(Request $request) 
    {
        $request->validate([
            'nis' => 'required',
            'password' => 'required'
        ]);

        $field = filter_var($request->nis, FILTER_VALIDATE_EMAIL) ? 'email' : 'nis';

        if (Auth::attempt([$field => $request->nis, 'password' => $request->password, 'role' => 'admin'])) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors(['nis' => 'Akun admin atau password salah.'])->withInput();
    }

    public function prosesRegister(Request $request) 
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'nis' => 'required|unique:users,nis',
            'kelas' => 'required',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'nis' => $request->nis,
            'email' => $request->email,
            'kelas' => $request->kelas,
            'role' => 'siswa',
            'password' => Hash::make($request->password)
        ]);

        Auth::login($user);
        return redirect()->route('absensi.index')->with('sukses', 'Pendaftaran berhasil.');
    }

    public function logout(Request $request) 
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function kartuQr($id = null) 
    {
        $user = Auth::user();
        if ($id && $user->role === 'admin') {
            $targetUser = User::findOrFail($id);
        } else {
            $targetUser = $user;
        }
        return view('absensi.qr-kartu', compact('targetUser', 'user'));
    }

    public function halamanScanQr($nis, $token) 
    {
        $user = Auth::user();
        if (!$user || ($user->role === 'siswa' && $user->nis !== $nis)) {
            abort(403, 'Akses pemindaian QR ini khusus untuk akun pemilik yang sedang aktif.');
        }
        return view('absensi.scan', compact('nis', 'token', 'user'));
    }

    public function update(Request $request, $id) { return back(); }
    public function destroy($id) { return back(); }
    public function simpanPengaturanJam(Request $request) { return back(); }
    public function persetujuanEdit($id) { return back(); }
    public function prosesScanQr(Request $request, $nis, $token) { return back(); }
    public function mintaEdit($id) { return back(); }
    public function siswaUpdate(Request $request, $id) { return back(); }
    public function lihatBukti($id, $tipe) { return back(); }
}