<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Pengajuan Izin &amp; Sakit - Sekolah Absenku</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', system-ui, 'Segoe UI', Roboto, sans-serif;
            background: #0f172a;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
        }
        .sidebar {
            width: 250px; background: #1e293b; border-right: 1px solid #334155;
            padding: 24px 16px; display: flex; flex-direction: column; justify-content: space-between;
        }
        .brand { font-size: 1.2rem; font-weight: 800; margin-bottom: 28px; padding: 0 12px; }
        .nav-menu { display: flex; flex-direction: column; gap: 6px; }
        .nav-item {
            display: flex; align-items: center; gap: 10px; padding: 12px 14px; border-radius: 12px;
            color: #cbd5e1; text-decoration: none; font-size: 0.9rem; font-weight: 600;
        }
        .nav-item:hover { background: #334155; color: #fff; }
        .nav-item.active { background: #2563eb; color: #fff; }

        .main-content { flex: 1; padding: 24px; max-width: 900px; margin: 0 auto; width: 100%; }
        .card { background: #1e293b; border: 1px solid #334155; border-radius: 20px; padding: 22px; margin-bottom: 22px; }
        .card-title { font-size: 1.1rem; font-weight: 800; margin-bottom: 16px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 0.82rem; font-weight: 700; color: #94a3b8; margin-bottom: 6px; }
        .form-control {
            width: 100%; padding: 11px 14px; border-radius: 12px; border: 1.5px solid #475569;
            background: #0f172a; color: #f8fafc; font-size: 0.9rem; outline: none;
        }
        .btn-submit {
            width: 100%; padding: 13px; border: none; border-radius: 14px;
            background: #2563eb; color: #fff; font-size: 0.95rem; font-weight: 800; cursor: pointer;
        }
        table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        th { text-align: left; padding: 12px; background: #0f172a; color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; }
        td { padding: 12px; border-bottom: 1px solid #334155; }
        .badge-Izin { background: #92400e; color: #fde68a; padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
        .badge-Sakit { background: #991b1b; color: #fecaca; padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
        
        .alert { padding: 14px 18px; border-radius: 14px; font-size: 0.88rem; font-weight: 700; margin-bottom: 18px; }
        .alert-sukses { background: #065f46; color: #d1fae5; border: 1px solid #059669; }
        .alert-error { background: #7f1d1d; color: #fee2e2; border: 1px solid #dc2626; }

        .mobile-nav { display: none; background: #1e293b; border-top: 1px solid #334155; position: fixed; bottom: 0; left: 0; right: 0; justify-content: space-around; padding: 10px 0; }
        .mobile-nav a { color: #94a3b8; text-decoration: none; font-size: 0.72rem; font-weight: 700; display: flex; flex-direction: column; align-items: center; }
        .mobile-nav a.active { color: #3b82f6; }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .mobile-nav { display: flex; }
            .main-content { padding: 16px 14px 80px 14px; }
        }
    </style>
</head>
<body>
<aside class="sidebar">
    <div>
        <div class="brand">&#128737;&#65039; Sekolah Absenku</div>
        <nav class="nav-menu">
            <a href="{{ route('absensi.index') }}" class="nav-item">&#127968; Absensi Harian</a>
            <a href="{{ route('absensi.izin') }}" class="nav-item active">&#128196; Izin &amp; Surat Dokter</a>
            <a href="{{ route('chat.index') }}" class="nav-item">&#128172; Chat Admin</a>
            <a href="{{ route('profil.index') }}" class="nav-item">&#128100; Profil Saya</a>
        </nav>
    </div>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" style="background:none; border:none; color:#f87171; font-weight:700; cursor:pointer; padding:12px;">&#10140; Keluar Akun</button>
    </form>
</aside>

<main class="main-content">
    @if(session('sukses'))
        <div class="alert alert-sukses">&#9989; {{ session('sukses') }}</div>
    @endif
    @if(session('error') || $errors->any())
        <div class="alert alert-error">&#9888;&#65039; {{ session('error') ?? $errors->first() }}</div>
    @endif

    <div class="card">
        <div class="card-title">&#128196; Formulir Pengajuan Izin / Sakit</div>
        <form action="{{ route('absensi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Jenis Pengajuan</label>
                <select name="status" class="form-control" required>
                    <option value="Izin">Izin (Keperluan Keluarga / Acara)</option>
                    <option value="Sakit">Sakit (Dengan Surat Dokter / Wali)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Alasan Lengkap &amp; Nama Wali</label>
                <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Sakit demam - Diketahui Ibu Ani" required>
            </div>

            <div class="form-group">
                <label>Unggah Foto Surat Izin / Surat Dokter (Kamera / Galeri)</label>
                <input type="file" name="bukti_foto" accept="image/*" capture="environment" class="form-control" required>
            </div>

            <button type="submit" class="btn-submit">&#128228; Kirim Pengajuan Izin / Sakit</button>
        </form>
    </div>

    <div class="card">
        <div class="card-title">&#128203; Riwayat Pengajuan Izin &amp; Sakit</div>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Alasan &amp; Wali</th>
                        <th>Lampiran Surat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatIzin as $izin)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($izin->tanggal)->translatedFormat('d M Y') }}</td>
                        <td><span class="badge-{{ $izin->status }}">{{ $izin->status }}</span></td>
                        <td>{{ $izin->keterangan }}</td>
                        <td>
                            @if($izin->bukti_foto)
                                <a href="{{ asset('storage/' . $izin->bukti_foto) }}" target="_blank" style="color:#60a5fa; text-decoration:none; font-weight:700;">Lihat Surat</a>
                            @else
                                <span style="color:#64748b;">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center; padding:20px; color:#94a3b8;">Belum ada riwayat pengajuan izin atau sakit.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>

<nav class="mobile-nav">
    <a href="{{ route('absensi.index') }}">&#127968;<span>Absensi</span></a>
    <a href="{{ route('absensi.izin') }}" class="active">&#128196;<span>Izin</span></a>
    <a href="{{ route('chat.index') }}">&#128172;<span>Chat</span></a>
    <a href="{{ route('profil.index') }}">&#128100;<span>Profil</span></a>
</nav>
</body>
</html>