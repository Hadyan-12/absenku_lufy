<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class FiturPenggunaController extends Controller
{
    /**
     * Mengambil foto profil user secara aman dari storage lokal
     */
    public function lihatFotoProfil(Request $request)
    {
        $user = Auth::user();
        if ($request->filled('user_id') && $user->role === 'admin') {
            $target = User::find($request->user_id);
            if ($target) {
                $user = $target;
            }
        }

        if (empty($user?->foto_profil)) {
            abort(404);
        }

        if (!Storage::disk('public')->exists($user->foto_profil)) {
            abort(404);
        }

        return response()->file(Storage::disk('public')->path($user->foto_profil));
    }

  
    public function updateFotoProfil(Request $request)
    {
        $user = Auth::user();

        if ($request->filled('foto_base64')) {
            $dataUri = $request->input('foto_base64');
            if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/', $dataUri, $type)) {
                return response()->json(['message' => 'Format tangkapan kamera tidak valid.'], 422);
            }

            $base64Str = substr($dataUri, strpos($dataUri, ',') + 1);
            $binary = base64_decode($base64Str);

            if ($binary === false) {
                return response()->json(['message' => 'Data gambar kamera tidak dapat dibaca.'], 422);
            }

            if (strlen($binary) > 8 * 1024 * 1024) {
                return response()->json(['message' => 'Ukuran foto kamera terlalu besar (maks. 8 MB).'], 422);
            }

            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            $ext = strtolower($type[1]) === 'jpeg' ? 'jpg' : strtolower($type[1]);
            $path = 'profil_kamera/user_' . $user->id . '_' . time() . '.' . $ext;
            Storage::disk('public')->put($path, $binary);

            $user->foto_profil = $path;
            $user->save();

            return response()->json([
                'sukses' => true,
                'pesan'  => 'Foto profil CameraLive berhasil diperbarui!',
                'url'    => route('profil.foto') . '?v=' . time(),
            ]);
        }

        $request->validate([
            'foto_kamera' => 'required|image|mimes:jpg,jpeg,png,webp|max:8192',
        ]);

        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $path = $request->file('foto_kamera')->store('profil_kamera', 'public');
        $user->foto_profil = $path;
        $user->save();

        return back()->with('sukses', 'Foto profil CameraLive berhasil diperbarui!');
    }

    /**
     * Halaman Menu "More" (Bahasa, Dark Mode, Security, Term of Service, About App)
     */
    public function halamanMore()
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        return view('absensi.more', compact('user', 'isAdmin'));
    }

    public function simpanPreferensi(Request $request)
    {
        $user = Auth::user();

        if ($request->has('bahasa') && in_array($request->bahasa, ['id', 'en'])) {
            $user->bahasa = $request->bahasa;
        }

        if ($request->has('dark_mode')) {
            $user->dark_mode = filter_var($request->dark_mode, FILTER_VALIDATE_BOOLEAN);
        }

        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'sukses'    => true,
                'bahasa'    => $user->bahasa,
                'dark_mode' => $user->dark_mode,
            ]);
        }

        return back()->with('sukses', 'Pengaturan tampilan berhasil disimpan.');
    }

  
    public function halamanSecurity()
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        return view('absensi.security', compact('user', 'isAdmin'));
    }

    
    public function simpanPin(Request $request)
    {
        $user = Auth::user();

        if ($request->input('aksi') === 'toggle') {
            $aktif = filter_var($request->input('pin_aktif'), FILTER_VALIDATE_BOOLEAN);
            if ($aktif && !$user->pin_keamanan) {
                return response()->json([
                    'sukses'      => false,
                    'butuh_setup' => true,
                    'message'     => 'Silakan buat 6-digit PIN terlebih dahulu.',
                ], 422);
            }
            $user->pin_aktif = $aktif;
            $user->save();

            return response()->json([
                'sukses'    => true,
                'pin_aktif' => $user->pin_aktif,
                'pesan'     => $aktif ? 'Kunci PIN diaktifkan.' : 'Kunci PIN dinonaktifkan.',
            ]);
        }

        $request->validate([
            'pin_baru' => 'required|digits:6|confirmed',
        ], [
            'pin_baru.required'  => 'PIN wajib diisi 6 angka.',
            'pin_baru.digits'    => 'PIN harus tepat 6 digit angka.',
            'pin_baru.confirmed' => 'Konfirmasi PIN tidak cocok.',
        ]);

        $user->pin_keamanan = Hash::make($request->pin_baru);
        $user->pin_aktif = true;
        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'sukses'    => true,
                'pin_aktif' => true,
                'pesan'     => 'PIN keamanan 6-digit berhasil disimpan!',
            ]);
        }

        return back()->with('sukses', 'PIN keamanan 6-digit berhasil disimpan!');
    }

    
    public function simpanFingerprint(Request $request)
    {
        $user = Auth::user();
        $aktif = filter_var($request->input('fingerprint_aktif'), FILTER_VALIDATE_BOOLEAN);

        if ($aktif && $request->filled('credential_id')) {
            $user->webauthn_credential_id = $request->input('credential_id');
        }

        $user->fingerprint_aktif = $aktif;
        $user->save();

        return response()->json([
            'sukses'            => true,
            'fingerprint_aktif' => $user->fingerprint_aktif,
            'pesan'             => $aktif ? 'Keamanan Sidik Jari diaktifkan.' : 'Keamanan Sidik Jari dinonaktifkan.',
        ]);
    }

    
    public function verifikasiKunci(Request $request)
    {
        $user = Auth::user();
        $request->validate(['pin' => 'required|digits:6']);

        if (empty($user->pin_keamanan)) {
            return response()->json(['sukses' => false, 'message' => 'PIN belum diatur.'], 422);
        }

        if (!Hash::check($request->pin, $user->pin_keamanan)) {
            return response()->json(['sukses' => false, 'message' => 'PIN salah. Silakan coba lagi.'], 422);
        }

        session(['layar_terkunci_terbuka' => true]);
        return response()->json(['sukses' => true]);
    }
}