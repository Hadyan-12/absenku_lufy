<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Dashboard - Sekolah Absenku</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', system-ui, 'Segoe UI', Roboto, sans-serif;
            background: #0f172a;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .layout-wrapper { display: flex; flex: 1; min-height: 100vh; }
        .sidebar {
            width: 250px; background: #1e293b; border-right: 1px solid #334155;
            padding: 24px 16px; display: flex; flex-direction: column; justify-content: space-between;
        }
        .brand { font-size: 1.15rem; font-weight: 800; color: #fff; margin-bottom: 24px; padding: 0 12px; }
        .nav-menu { display: flex; flex-direction: column; gap: 6px; }
        .nav-item {
            display: flex; align-items: center; gap: 10px; padding: 11px 14px;
            border-radius: 12px; color: #cbd5e1; text-decoration: none; font-size: 0.88rem; font-weight: 600;
        }
        .nav-item:hover { background: #334155; color: #fff; }
        .nav-item.active { background: #2563eb; color: #fff; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); }

        .main-content { flex: 1; padding: 24px; max-width: 1100px; margin: 0 auto; width: 100%; }
        .top-bar {
            display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
            gap: 12px; margin-bottom: 20px; background: #1e293b; padding: 16px 20px;
            border-radius: 18px; border: 1px solid #334155;
        }
        .clock-badge { background: #0f172a; border: 1px solid #334155; color: #38bdf8; padding: 6px 14px; border-radius: 10px; font-weight: 700; font-size: 0.85rem; }
        .btn-logout { background: #dc2626; color: #fff; border: none; padding: 8px 16px; border-radius: 999px; font-size: 0.82rem; font-weight: 700; cursor: pointer; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px; margin-bottom: 20px; }
        .stat-card { background: #1e293b; border: 1px solid #334155; border-radius: 16px; padding: 16px; }
        .stat-title { font-size: 0.72rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; }
        .stat-val { font-size: 1.6rem; font-weight: 800; margin-top: 4px; }

        .card { background: #1e293b; border: 1px solid #334155; border-radius: 20px; padding: 22px; margin-bottom: 22px; }
        .card-title { font-size: 1.05rem; font-weight: 800; margin-bottom: 16px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-bottom: 14px; }
        .form-control {
            width: 100%; padding: 11px 14px; border-radius: 12px; border: 1.5px solid #475569;
            background: #0f172a; color: #f8fafc; font-size: 0.9rem; outline: none;
        }
        .media-box { background: #0f172a; border: 1.5px dashed #475569; border-radius: 14px; padding: 14px; text-align: center; }
        .camera-preview { width: 100%; max-height: 240px; border-radius: 10px; background: #000; display: none; margin: 10px auto; object-fit: cover; }
        .btn-cam { background: #334155; color: #fff; border: none; padding: 8px 14px; border-radius: 10px; font-size: 0.8rem; font-weight: 700; cursor: pointer; margin: 4px; }
        .btn-cam.capture { background: #059669; }
        .btn-submit {
            width: 100%; padding: 13px; border: none; border-radius: 14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff;
            font-size: 0.95rem; font-weight: 800; cursor: pointer; margin-top: 8px;
        }

        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        th { text-align: left; padding: 12px; background: #0f172a; color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #334155; }
        td { padding: 12px; border-bottom: 1px solid #334155; color: #e2e8f0; vertical-align: middle; }
        .status-badge { padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
        .status-Hadir { background: #065f46; color: #a7f3d0; }
        .status-Izin { background: #92400e; color: #fde68a; }
        .status-Sakit { background: #991b1b; color: #fecaca; }
        .status-Alpa { background: #7f1d1d; color: #fee2e2; }

        .alert { padding: 14px 18px; border-radius: 14px; font-size: 0.88rem; font-weight: 700; margin-bottom: 18px; display: flex; justify-content: space-between; align-items: center; }
        .alert-sukses { background: #065f46; color: #d1fae5; border: 1px solid #059669; }
        .alert-error { background: #7f1d1d; color: #fee2e2; border: 1px solid #dc2626; }
        .btn-close-alert { background: none; border: none; color: inherit; font-weight: bold; cursor: pointer; font-size: 1rem; }

        .chat-notification-popup {
            position: fixed; top: 20px; right: 20px; background: #1e293b; border: 1px solid #3b82f6;
            padding: 14px 18px; border-radius: 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            z-index: 9999; display: none; animation: slideIn 0.3s ease;
        }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }

        .mobile-nav { display: none; background: #1e293b; border-top: 1px solid #334155; position: fixed; bottom: 0; left: 0; right: 0; z-index: 50; justify-content: space-around; padding: 10px 0; }
        .mobile-nav a { color: #94a3b8; text-decoration: none; font-size: 0.72rem; font-weight: 700; display: flex; flex-direction: column; align-items: center; gap: 4px; }
        .mobile-nav a.active { color: #3b82f6; }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .mobile-nav { display: flex; }
            .main-content { padding: 16px 14px 80px 14px; }
        }
    </style>
</head>
<body>

<div id="chatPopup" class="chat-notification-popup">
    <div style="font-size: 0.75rem; color: #38bdf8; font-weight: 700; margin-bottom: 2px;">Pesan Baru Masuk</div>
    <div id="chatPopupText" style="font-size: 0.88rem; font-weight: 600; color: #fff;">Ada pesan baru.</div>
</div>

<div class="layout-wrapper">
    <aside class="sidebar">
        <div>
            <div class="brand">🏫 Sekolah Absenku</div>
            <nav class="nav-menu">
                <a href="{{ route('absensi.index') }}" class="nav-item active">🏠 Absensi Harian</a>
                <a href="{{ route('absensi.izin') }}" class="nav-item">📄 Izin &amp; Surat Dokter</a>
                <a href="{{ route('chat.index') }}" class="nav-item">💬 Chat Admin</a>
                <a href="{{ route('absensi.qr.kartu') }}" class="nav-item">📇 Kartu QR Saya</a>
                <a href="{{ route('profil.index') }}" class="nav-item">👤 Profil Saya</a>
            </nav>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" style="width:100%; background:none; border:none; color:#f87171; font-weight:700; font-size:0.88rem; cursor:pointer; text-align:left; padding:12px 14px;">
                ➔ Keluar Akun
            </button>
        </form>
    </aside>

    <main class="main-content">
        @if(session('sukses'))
            <div class="alert alert-sukses" id="alertBox">
                <span>✅ {{ session('sukses') }}</span>
                <button class="btn-close-alert" onclick="document.getElementById('alertBox').style.display='none'">×</button>
            </div>
        @endif
        @if(session('error') || $errors->any())
            <div class="alert alert-error" id="alertBoxErr">
                <span>⚠️ {{ session('error') ?? $errors->first() }}</span>
                <button class="btn-close-alert" onclick="document.getElementById('alertBoxErr').style.display='none'">×</button>
            </div>
        @endif

        <div class="top-bar">
            <div>
                <h1 style="font-size: 1.25rem; font-weight: 800;">
                    {{ $isAdmin ? 'Dashboard Rekapitulasi Admin' : 'Presensi Kehadiran Siswa' }}
                </h1>
                <p style="font-size: 0.82rem; color: #94a3b8; margin-top: 2px;">
                    {{ $user->name }} ({{ $isAdmin ? 'Administrator' : 'NIS: ' . $user->nis . ' • ' . $user->kelas }})
                </p>
            </div>
            <div style="display:flex; align-items:center; gap:10px;">
                <div id="realtimeClock" class="clock-badge">00:00:00 WIB</div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">Keluar</button>
                </form>
            </div>
        </div>

        @if($isAdmin)
        <div class="card" style="border-left: 5px solid #2563eb; background: #1e293b; margin-bottom: 20px;">
            <div class="card-title" style="color: #38bdf8;">⚙️ Panel Kontrol &amp; Pengaturan Jam Realtime (Host: {{ $baseHost }})</div>
            <form action="{{ route('admin.pengaturan.jam') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div>
                        <label style="font-size:0.75rem; color:#94a3b8;">Jam Masuk</label>
                        <input type="time" name="jam_masuk" value="{{ $jamAturan->jam_masuk }}" class="form-control" required>
                    </div>
                    <div>
                        <label style="font-size:0.75rem; color:#94a3b8;">Jam Pulang</label>
                        <input type="time" name="jam_pulang" value="{{ $jamAturan->jam_pulang }}" class="form-control" required>
                    </div>
                    <div>
                        <label style="font-size:0.75rem; color:#94a3b8;">Batas Alpa Otomatis</label>
                        <input type="time" name="batas_alpa" value="{{ $jamAturan->batas_alpa }}" class="form-control" required>
                    </div>
                    <div>
                        <label style="font-size:0.75rem; color:#94a3b8;">Status Server Absen</label>
                        <select name="status_server" class="form-control" required>
                            <option value="buka" {{ $jamAturan->status_server == 'buka' ? 'selected' : '' }}>🟢 BUKA (Aktif)</option>
                            <option value="tutup" {{ $jamAturan->status_server == 'tutup' ? 'selected' : '' }}>🔴 TUTUP / Istirahat</option>
                        </select>
                    </div>
                </div>
                <div style="margin-top:10px;">
                    <label style="font-size:0.75rem; color:#94a3b8;">Pesan Pengumuman Penutupan / Istirahat</label>
                    <input type="text" name="pesan_tutup" value="{{ $jamAturan->pesan_tutup }}" class="form-control" placeholder="Contoh: Istirahat siang sampai pukul 13.00 WIB">
                </div>
                <button type="submit" style="margin-top:12px; background:#059669; color:#fff; border:none; padding:10px 18px; border-radius:10px; font-weight:700; cursor:pointer;">💾 Simpan Pengaturan Server</button>
            </form>
        </div>
        @endif

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-title">Hadir Tercatat</div>
                <div class="stat-val" style="color: #34d399;">{{ $daftarAbsensi->where('status', 'Hadir')->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Izin / Sakit</div>
                <div class="stat-val" style="color: #fbbf24;">{{ $daftarAbsensi->whereIn('status', ['Izin', 'Sakit'])->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Alpa Otomatis</div>
                <div class="stat-val" style="color: #f87171;">{{ $daftarAbsensi->where('status', 'Alpa')->count() }}</div>
            </div>
        </div>

        @if(!$isAdmin)
        <div class="card">
            <div class="card-title">📝 Isi Presensi Kehadiran Hari Ini ({{ \Carbon\Carbon::parse($hariIni)->translatedFormat('d M Y') }})</div>
            <form action="{{ route('absensi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div>
                        <label style="font-size:0.78rem; color:#94a3b8; display:block; margin-bottom:5px;">Status Kehadiran</label>
                        <select name="status" class="form-control" required>
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-size:0.78rem; color:#94a3b8; display:block; margin-bottom:5px;">Keterangan / Catatan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Hadir tepat waktu">
                    </div>
                </div>

                <div class="form-grid">
                    <div class="media-box">
                        <div style="font-size:0.82rem; font-weight:700; margin-bottom:6px;">📸 Kamera Live / Bukti Foto</div>
                        <video id="videoLive" class="camera-preview" autoplay playsinline></video>
                        <canvas id="canvasFoto" style="display:none;"></canvas>
                        <img id="hasilFotoPreview" class="camera-preview" alt="Hasil Foto">
                        <div>
                            <button type="button" class="btn-cam" onclick="mulaiKamera()">Buka Kamera</button>
                            <button type="button" class="btn-cam capture" id="btnAmbilFoto" style="display:none;" onclick="ambilFoto()">Ambil Foto</button>
                        </div>
                        <input type="file" name="bukti_foto" id="inputBuktiFoto" accept="image/*" capture="environment" class="form-control" style="margin-top:6px; font-size:0.8rem;">
                    </div>
                </div>

                <button type="submit" class="btn-submit">✅ Kirim Presensi Sekarang</button>
            </form>
        </div>
        @endif

        <div class="card">
            <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:10px; margin-bottom:16px;">
                <div class="card-title" style="margin:0;">📋 {{ $isAdmin ? 'Data Kehadiran Seluruh Siswa' : 'Riwayat Presensi Saya' }}</div>
                <form action="{{ route('absensi.index') }}" method="GET" style="display:flex; gap:8px;">
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama, NIS, status..." class="form-control" style="padding:8px 12px; font-size:0.82rem;">
                    <button type="submit" style="background:#2563eb; color:#fff; border:none; padding:8px 14px; border-radius:10px; font-weight:700; cursor:pointer;">Cari</button>
                </form>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            @if($isAdmin) <th>Siswa &amp; Kelas</th> @endif
                            <th>Jam Masuk</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Bukti</th>
                            @if($isAdmin) <th>Aksi Admin</th> @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarAbsensi as $abs)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($abs->tanggal)->translatedFormat('d M Y') }}</td>
                            @if($isAdmin)
                            <td>
                                <strong>{{ $abs->user->name ?? 'Siswa' }}</strong><br>
                                <span style="font-size:0.75rem; color:#94a3b8;">{{ $abs->user->nis ?? '-' }} • {{ $abs->user->kelas ?? '-' }}</span>
                            </td>
                            @endif
                            <td>{{ $abs->jam_masuk ? \Carbon\Carbon::parse($abs->jam_masuk)->format('H:i:s') : '-' }}</td>
                            <td><span class="status-badge status-{{ $abs->status }}">{{ $abs->status }}</span></td>
                            <td>{{ $abs->keterangan ?: '-' }}</td>
                            <td>
                                @if($abs->bukti_foto)
                                    <a href="{{ asset('storage/' . $abs->bukti_foto) }}" target="_blank" style="color:#60a5fa; text-decoration:none; font-weight:700; font-size:0.8rem;">🖼️ Foto</a>
                                @else
                                    <span style="color:#64748b; font-size:0.78rem;">-</span>
                                @endif
                            </td>
                            @if($isAdmin)
                            <td>
                                <form action="{{ route('absensi.destroy', $abs->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data presensi ini?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:#dc2626; color:#fff; border:none; padding:5px 10px; border-radius:8px; font-size:0.75rem; font-weight:700; cursor:pointer;">Hapus</button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 7 : 6 }}" style="text-align:center; padding:24px; color:#94a3b8;">
                                Belum ada data presensi yang tercatat.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<nav class="mobile-nav">
    <a href="{{ route('absensi.index') }}" class="active">🏠<span>Absensi</span></a>
    <a href="{{ route('absensi.izin') }}">📄<span>Izin</span></a>
    <a href="{{ route('chat.index') }}">💬<span>Chat</span></a>
    <a href="{{ route('absensi.qr.kartu') }}">📇<span>QR</span></a>
    <a href="{{ route('profil.index') }}" class="profil">👤<span>Profil</span></a>
</nav>

<script>
    function updateRealtimeClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('realtimeClock').textContent = `${hours}:${minutes}:${seconds} WIB`;
    }
    setInterval(updateRealtimeClock, 1000);
    updateRealtimeClock();

    let streamKamera = null;
    async function mulaiKamera() {
        const video = document.getElementById('videoLive');
        const btnAmbil = document.getElementById('btnAmbilFoto');
        const preview = document.getElementById('hasilFotoPreview');
        try {
            streamKamera = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
            video.srcObject = streamKamera;
            video.style.display = 'block';
            preview.style.display = 'none';
            btnAmbil.style.display = 'inline-block';
        } catch (err) {
            alert('Gagal mengakses kamera perangkat.');
        }
    }

    function ambilFoto() {
        const video = document.getElementById('videoLive');
        const canvas = document.getElementById('canvasFoto');
        const preview = document.getElementById('hasilFotoPreview');
        const inputFile = document.getElementById('inputBuktiFoto');

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);

        canvas.toBlob((blob) => {
            const file = new File([blob], 'camera_' + Date.now() + '.jpg', { type: 'image/jpeg' });
            const dt = new DataTransfer();
            dt.items.add(file);
            inputFile.files = dt.files;

            preview.src = URL.createObjectURL(blob);
            preview.style.display = 'block';
            video.style.display = 'none';
            document.getElementById('btnAmbilFoto').style.display = 'none';

            if (streamKamera) {
                streamKamera.getTracks().forEach(t => t.stop());
            }
        }, 'image/jpeg', 0.85);
    }
</script>
</body>
</html>