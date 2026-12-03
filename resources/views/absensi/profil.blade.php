<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Profil Saya - Sekolah Absenku</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', system-ui, 'Segoe UI', Roboto, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
        }
        .sidebar {
            width: 240px; background: #0f172a; color: #fff; padding: 24px 16px;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .brand { font-size: 1.15rem; font-weight: 800; margin-bottom: 24px; padding: 0 12px; }
        .nav-menu { display: flex; flex-direction: column; gap: 6px; }
        .nav-item {
            display: flex; align-items: center; gap: 10px; padding: 11px 14px; border-radius: 12px;
            color: #cbd5e1; text-decoration: none; font-size: 0.88rem; font-weight: 600;
        }
        .nav-item:hover { background: #1e293b; color: #fff; }
        .nav-item.active { background: #2563eb; color: #fff; }
        
        .main-container { flex: 1; padding: 24px 16px; max-width: 680px; margin: 0 auto; width: 100%; }
        .header-profile { text-align: center; margin-bottom: 20px; }
        .avatar-wrapper {
            width: 96px; height: 96px; border-radius: 50%; margin: 0 auto 12px auto;
            overflow: hidden; border: 3px solid #2563eb; background: #e2e8f0;
            display: flex; align-items: center; justify-content: center;
        }
        .avatar-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .card {
            background: #ffffff; border-radius: 20px; padding: 22px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); margin-bottom: 20px;
        }
        .card-title { font-size: 1rem; font-weight: 800; margin-bottom: 16px; color: #1e293b; }
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 5px; }
        .form-control {
            width: 100%; padding: 10px 13px; border: 1.5px solid #cbd5e1; border-radius: 12px;
            font-size: 0.9rem; color: #0f172a; outline: none;
        }
        .form-control:focus { border-color: #2563eb; }
        .btn-primary {
            width: 100%; padding: 12px; border: none; border-radius: 12px;
            background: #2563eb; color: #fff; font-size: 0.92rem; font-weight: 700; cursor: pointer;
        }
        .danger-zone {
            background: #fef2f2; border: 1.5px solid #fecaca; border-radius: 20px; padding: 20px;
        }
        .btn-danger {
            width: 100%; padding: 11px; border: none; border-radius: 12px;
            background: #dc2626; color: #fff; font-size: 0.88rem; font-weight: 700; cursor: pointer; margin-top: 10px;
        }
        .alert { padding: 12px 16px; border-radius: 12px; font-size: 0.85rem; font-weight: 700; margin-bottom: 16px; }
        .alert-sukses { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        .mobile-nav { display: none; background: #0f172a; position: fixed; bottom: 0; left: 0; right: 0; justify-content: space-around; padding: 10px 0; }
        .mobile-nav a { color: #94a3b8; text-decoration: none; font-size: 0.72rem; font-weight: 700; display: flex; flex-direction: column; align-items: center; }
        .mobile-nav a.active { color: #3b82f6; }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .mobile-nav { display: flex; }
            .main-container { padding-bottom: 80px; }
        }
    </style>
</head>
<body>
<aside class="sidebar">
    <div>
        <div class="brand">&#128737;&#65039; Sekolah Absenku</div>
        <nav class="nav-menu">
            <a href="{{ route('absensi.index') }}" class="nav-item">&#127968; Absensi Harian</a>
            <a href="{{ route('absensi.izin') }}" class="nav-item">&#128196; Izin &amp; Surat Dokter</a>
            <a href="{{ route('chat.index') }}" class="nav-item">&#128172; Chat Admin</a>
            <a href="{{ route('profil.index') }}" class="nav-item active">&#128100; Profil Saya</a>
        </nav>
    </div>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" style="background:none; border:none; color:#f87171; font-weight:700; cursor:pointer; padding:12px;">&#10140; Keluar Akun</button>
    </form>
</aside>

<main class="main-container">
    @if(session('sukses'))
        <div class="alert alert-sukses">&#9989; {{ session('sukses') }}</div>
    @endif
    @if(session('error') || $errors->any())
        <div class="alert alert-error">&#9888;&#65039; {{ session('error') ?? $errors->first() }}</div>
    @endif

    <div class="header-profile">
        <div class="avatar-wrapper">
            @if($user->foto_profil)
                <img id="previewAvatar" src="{{ asset('storage/' . $user->foto_profil) }}?v={{ time() }}" alt="Foto Profil">
            @else
                <img id="previewAvatar" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=2563eb&color=fff" alt="Avatar">
            @endif
        </div>
        <h2 style="font-size: 1.25rem; font-weight: 800;">{{ $user->name }}</h2>
        <p style="font-size: 0.82rem; color: #64748b;">
            {{ $isAdmin ? 'Administrator Sekolah' : 'NIS: ' . $user->nis . ' • Kelas ' . $user->kelas }}
        </p>
    </div>

    <div class="card">
        <div class="card-title">&#9881;&#65039; Pengaturan Informasi Akun</div>
        <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Ganti Foto Profil (JPG/PNG, Maks. 5MB)</label>
                <input type="file" name="foto_profil" accept="image/*" class="form-control" onchange="previewGambar(event)">
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            </div>

            @if(!$isAdmin)
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" value="{{ old('kelas', $user->kelas) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label>No. HP Orang Tua / Wali</label>
                    <input type="text" name="no_hp_ortu" value="{{ old('no_hp_ortu', $user->no_hp_ortu) }}" class="form-control">
                </div>
            </div>
            @endif

            <hr style="border:0; border-top:1px solid #e2e8f0; margin:16px 0;">
            <div class="card-title" style="font-size:0.9rem;">Ubah Kata Sandi (Opsional)</div>

            <div class="form-group">
                <label>Kata Sandi Lama</label>
                <input type="password" name="password_lama" placeholder="Kosongkan jika tidak ingin ganti password" class="form-control">
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                <div class="form-group">
                    <label>Kata Sandi Baru</label>
                    <input type="password" name="password_baru" placeholder="Min. 6 karakter" class="form-control">
                </div>
                <div class="form-group">
                    <label>Ulangi Kata Sandi Baru</label>
                    <input type="password" name="password_baru_confirmation" placeholder="Ketik ulang" class="form-control">
                </div>
            </div>

            <button type="submit" class="btn-primary">Simpan Perubahan Profil</button>
        </form>
    </div>

    @if(!$isAdmin)
    <div class="danger-zone">
        <div style="font-size:0.95rem; font-weight:800; color:#b91c1c; margin-bottom:6px;">&#9888;&#65039; Zona Berbahaya: Hapus Akun</div>
        <p style="font-size:0.8rem; color:#7f1d1d; margin-bottom:12px;">
            Menghapus akun akan menghilangkan seluruh riwayat absensi, izin/sakit, dan data Anda secara permanen dari database.
        </p>
        <form action="{{ route('profil.hapus_akun') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun ini secara permanen?');">
            @csrf
            @method('DELETE')
            <input type="password" name="konfirmasi_password" placeholder="Masukkan password Anda untuk konfirmasi hapus..." class="form-control" required style="border-color:#fca5a5;">
            <button type="submit" class="btn-danger">&#128465;&#65039; Hapus Akun Saya Permanen</button>
        </form>
    </div>
    @endif
</main>

<nav class="mobile-nav">
    <a href="{{ route('absensi.index') }}">&#127968;<span>Absensi</span></a>
    <a href="{{ route('absensi.izin') }}">&#128196;<span>Izin</span></a>
    <a href="{{ route('chat.index') }}">&#128172;<span>Chat</span></a>
    <a href="{{ route('profil.index') }}" class="active">&#128100;<span>Profil</span></a>
</nav>

<script>
    function previewGambar(event) {
        const reader = new FileReader();
        reader.onload = function(){
            document.getElementById('previewAvatar').src = reader.result;
        };
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
</body>
</html>