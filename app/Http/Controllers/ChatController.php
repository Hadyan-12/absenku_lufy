<?php

namespace App\Http\Controllers;

use App\Models\PesanChat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    /**
     * Enkripsi isi pesan dengan kunci unik pasangan percakapan (Anti-Intip Database)
     */
    private function enkripsiPesan(string $teks, int $idA, int $idB): string
    {
        $pasangan = min($idA, $idB) . ':' . max($idA, $idB);
        $signature = hash_hmac('sha256', $pasangan, (string) config('app.key'));

        return Crypt::encryptString(json_encode([
            'sig' => $signature,
            'msg' => $teks,
        ]));
    }

   
    private function dekripsiPesan(?string $cipher, int $idA, int $idB): string
    {
        if (empty($cipher)) {
            return '';
        }

        try {
            $json = Crypt::decryptString($cipher);
            $data = json_decode($json, true);

            $pasangan = min($idA, $idB) . ':' . max($idA, $idB);
            $expectedSig = hash_hmac('sha256', $pasangan, (string) config('app.key'));

            if (!is_array($data) || ($data['sig'] ?? '') !== $expectedSig) {
                return '[Pesan Terenkripsi - Kunci Tidak Cocok]';
            }

            return (string) ($data['msg'] ?? '');
        } catch (\Throwable $e) {
            return $cipher;
        }
    }

    public function index(Request $request)
    {
        PesanChat::bersihkanPesanKedaluwarsa();

        $user = Auth::user();
        $isAdmin = ($user->role === 'admin');
        $daftarKontak = collect();
        $daftarKelas = collect();
        $lawanAktif = null;

        if ($isAdmin) {
            $siswas = User::where('role', '!=', 'admin')
                ->orderBy('name')
                ->get();

            $daftarKelas = $siswas->pluck('kelas')->filter()->unique()->sort()->values();

            foreach ($siswas as $siswa) {
                $unread = PesanChat::where('pengirim_id', $siswa->id)
                    ->where('penerima_id', $user->id)
                    ->whereNull('dibaca_at')
                    ->count();

                $terakhir = PesanChat::where(function ($q) use ($user, $siswa) {
                    $q->where('pengirim_id', $user->id)->where('penerima_id', $siswa->id);
                })->orWhere(function ($q) use ($user, $siswa) {
                    $q->where('pengirim_id', $siswa->id)->where('penerima_id', $user->id);
                })->latest('id')->first();

                $previewTeks = 'Belum ada pesan';
                if ($terakhir) {
                    if ($terakhir->tipe === 'image') {
                        $previewTeks = '📷 Foto CameraLive';
                    } elseif ($terakhir->tipe === 'voice') {
                        $previewTeks = '🎤 Voice Note (' . ($terakhir->durasi_audio ?: '0:05') . ')';
                    } elseif ($terakhir->tipe === 'location') {
                        $previewTeks = '📍 Lokasi Terkini';
                    } else {
                        $previewTeks = $this->dekripsiPesan($terakhir->isi_pesan, $user->id, $siswa->id);
                    }
                }

                $siswa->unread_count = $unread;
                $siswa->has_replied = $terakhir ? ($terakhir->pengirim_id === $user->id) : false;
                $siswa->has_history = (bool) $terakhir;
                $siswa->preview_terakhir = $previewTeks;
                $siswa->waktu_terakhir = $terakhir ? $terakhir->created_at->format('H:i') : '';
                $daftarKontak->push($siswa);
            }

            $daftarKontak = $daftarKontak->sortByDesc(function ($s) {
                return ($s->unread_count * 1000000) + ($s->has_history ? 1 : 0);
            })->values();

            if ($request->filled('user_id')) {
                $lawanAktif = $daftarKontak->firstWhere('id', (int) $request->user_id);
            }
        } else {
            $admin = User::where('role', 'admin')->orderBy('id')->first();
            if ($admin) {
                $daftarKontak->push($admin);
                $lawanAktif = $admin;
            }
        }

        return view('absensi.chat', compact('user', 'isAdmin', 'daftarKontak', 'daftarKelas', 'lawanAktif'));
    }

    
    public function ambilPesan($lawanId)
    {
        PesanChat::bersihkanPesanKedaluwarsa();

        $user = Auth::user();
        $lawan = User::findOrFail($lawanId);

        if ($user->role !== 'admin' && $lawan->role !== 'admin') {
            abort(403, 'Akses ditolak. Percakapan bersifat privat.');
        }

        PesanChat::where('pengirim_id', $lawan->id)
            ->where('penerima_id', $user->id)
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        $pesanList = PesanChat::where(function ($q) use ($user, $lawan) {
            $q->where('pengirim_id', $user->id)->where('penerima_id', $lawan->id);
        })->orWhere(function ($q) use ($user, $lawan) {
            $q->where('pengirim_id', $lawan->id)->where('penerima_id', $user->id);
        })->orderBy('id', 'asc')->get();

        $dataPesan = $pesanList->map(function ($m) use ($user, $lawan) {
            $isiAsli = $this->dekripsiPesan($m->isi_pesan, $user->id, $lawan->id);

            return [
                'id'           => $m->id,
                'pengirim_id'  => $m->pengirim_id,
                'is_mine'      => ($m->pengirim_id === $user->id),
                'tipe'         => $m->tipe,
                'isi_pesan'    => $isiAsli,
                'media_url'    => $m->file_media ? route('chat.media', $m->id) : null,
                'durasi_audio' => $m->durasi_audio,
                'is_edited'    => (bool) $m->is_edited,
                'dibaca'       => !is_null($m->dibaca_at),
                'waktu'        => $m->created_at->format('H:i'),
                'sementara'    => !is_null($m->expires_at),
            ];
        });

        $unreadMap = [];
        if ($user->role === 'admin') {
            $unreadRows = PesanChat::selectRaw('pengirim_id, COUNT(*) as total')
                ->where('penerima_id', $user->id)
                ->whereNull('dibaca_at')
                ->groupBy('pengirim_id')
                ->get();

            foreach ($unreadRows as $row) {
                $unreadMap[$row->pengirim_id] = (int) $row->total;
            }
        }

        return response()->json([
            'sukses'     => true,
            'pesan'      => $dataPesan,
            'unread_map' => $unreadMap,
        ]);
    }

   
    public function kirimPesan(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'penerima_id' => 'required|exists:users,id',
            'tipe'        => 'required|in:text,voice,image,location',
        ]);

        $penerima = User::findOrFail($request->penerima_id);

        if ($user->role !== 'admin' && $penerima->role !== 'admin') {
            return response()->json(['message' => 'Siswa hanya dapat mengirim pesan ke Admin.'], 403);
        }

        $tipe = $request->input('tipe');
        $isiTerenkripsi = null;
        $fileMedia = null;
        $durasiAudio = null;

        if ($tipe === 'text') {
            $request->validate(['isi_pesan' => 'required|string|max:3000']);
            $isiTerenkripsi = $this->enkripsiPesan(trim($request->input('isi_pesan')), $user->id, $penerima->id);
        } elseif ($tipe === 'voice') {
            $request->validate([
                'file_audio'   => 'required|file|max:12288',
                'durasi_audio' => 'nullable|string|max:15',
            ]);
            $fileMedia = $request->file('file_audio')->store('chat_media/voice', 'public');
            $durasiAudio = $request->input('durasi_audio', '0:05');
            $isiTerenkripsi = $this->enkripsiPesan('Pesan Suara (' . $durasiAudio . ')', $user->id, $penerima->id);
        } elseif ($tipe === 'image') {
            if ($request->filled('foto_base64')) {
                $dataUri = $request->input('foto_base64');
                if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/', $dataUri, $match)) {
                    return response()->json(['message' => 'Format foto CameraLive tidak valid.'], 422);
                }
                $binary = base64_decode(substr($dataUri, strpos($dataUri, ',') + 1));
                if ($binary === false) {
                    return response()->json(['message' => 'Gagal memproses gambar kamera.'], 422);
                }
                $ext = strtolower($match[1]) === 'jpeg' ? 'jpg' : strtolower($match[1]);
                $path = 'chat_media/image/cam_' . $user->id . '_' . time() . '_' . rand(100, 999) . '.' . $ext;
                Storage::disk('public')->put($path, $binary);
                $fileMedia = $path;
            } else {
                $request->validate(['file_foto' => 'required|image|max:8192']);
                $fileMedia = $request->file('file_foto')->store('chat_media/image', 'public');
            }
            $caption = trim((string) $request->input('caption', ''));
            $isiTerenkripsi = $caption !== ''
                ? $this->enkripsiPesan($caption, $user->id, $penerima->id)
                : null;
        } elseif ($tipe === 'location') {
            $request->validate([
                'latitude'  => 'required|numeric',
                'longitude' => 'required|numeric',
            ]);
            $lat = round((float) $request->input('latitude'), 6);
            $lon = round((float) $request->input('longitude'), 6);
            $isiTerenkripsi = $this->enkripsiPesan($lat . ',' . $lon, $user->id, $penerima->id);
        }

        $expiresAt = $user->chat_auto_delete_24h ? now()->addHours(24) : null;

        $chat = PesanChat::create([
            'pengirim_id'  => $user->id,
            'penerima_id'  => $penerima->id,
            'tipe'         => $tipe,
            'isi_pesan'    => $isiTerenkripsi,
            'file_media'   => $fileMedia,
            'durasi_audio' => $durasiAudio,
            'is_edited'    => false,
            'expires_at'   => $expiresAt,
        ]);

        return response()->json([
            'sukses' => true,
            'id'     => $chat->id,
        ]);
    }

    public function editPesan(Request $request, $id)
    {
        $chat = PesanChat::findOrFail($id);

        if ($chat->pengirim_id !== Auth::id()) {
            return response()->json(['message' => 'Tidak diizinkan mengedit pesan ini.'], 403);
        }

        if ($chat->tipe !== 'text') {
            return response()->json(['message' => 'Hanya pesan teks yang dapat diedit.'], 422);
        }

        $request->validate(['isi_pesan' => 'required|string|max:3000']);

        $chat->isi_pesan = $this->enkripsiPesan(
            trim($request->input('isi_pesan')),
            $chat->pengirim_id,
            $chat->penerima_id
        );
        $chat->is_edited = true;
        $chat->save();

        return response()->json(['sukses' => true]);
    }

    
    public function hapusPesan($id)
    {
        $chat = PesanChat::findOrFail($id);

        if ($chat->pengirim_id !== Auth::id()) {
            return response()->json(['message' => 'Tidak diizinkan menghapus pesan ini.'], 403);
        }

        if ($chat->file_media && Storage::disk('public')->exists($chat->file_media)) {
            Storage::disk('public')->delete($chat->file_media);
        }

        $chat->delete();

        return response()->json(['sukses' => true]);
    }

    
    public function lihatMedia($id)
    {
        $chat = PesanChat::findOrFail($id);
        $uid = Auth::id();

        if ($chat->pengirim_id !== $uid && $chat->penerima_id !== $uid) {
            abort(403, 'Media ini bersifat privat.');
        }

        if (empty($chat->file_media) || !Storage::disk('public')->exists($chat->file_media)) {
            abort(404);
        }

        return response()->file(Storage::disk('public')->path($chat->file_media));
    }

    public function simpanPengaturanChat(Request $request)
    {
        $user = Auth::user();

        if ($request->has('chat_auto_delete_24h')) {
            $user->chat_auto_delete_24h = filter_var($request->input('chat_auto_delete_24h'), FILTER_VALIDATE_BOOLEAN);
        }

        if ($request->filled('wallpaper_preset')) {
            $user->chat_wallpaper = $request->input('wallpaper_preset');
        }

        if ($request->hasFile('wallpaper_file')) {
            $request->validate(['wallpaper_file' => 'image|max:5120']);
            if ($user->chat_wallpaper && str_starts_with($user->chat_wallpaper, 'custom:')) {
                $oldPath = substr($user->chat_wallpaper, 7);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $path = $request->file('wallpaper_file')->store('chat_wallpapers', 'public');
            $user->chat_wallpaper = 'custom:' . $path;
        }

        $user->save();

        $wallpaperUrl = null;
        if ($user->chat_wallpaper && str_starts_with($user->chat_wallpaper, 'custom:')) {
            $wallpaperUrl = asset('storage/' . substr($user->chat_wallpaper, 7));
        }

        return response()->json([
            'sukses'               => true,
            'chat_auto_delete_24h' => $user->chat_auto_delete_24h,
            'chat_wallpaper'       => $user->chat_wallpaper,
            'wallpaper_url'        => $wallpaperUrl,
            'pesan'                => 'Pengaturan chat pribadi berhasil disimpan.',
        ]);
    }
}