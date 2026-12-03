<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu QR Absensi - Sekolah Absenku</title>
    <link rel="stylesheet" href="{{ asset('css/absensi.css') }}?v={{ time() }}">
    <style>
        .qr-admin-banner {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px 22px;
            margin-bottom: 20px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
        }
        .qr-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 18px;
        }
        .qr-card {
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 22px;
            padding: 24px 20px;
            text-align: center;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
        }
        .qr-img-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 14px;
            display: inline-block;
            margin: 14px 0;
        }
        .qr-img-box img {
            width: 215px;
            height: 215px;
            display: block;
        }
        @media print {
            .no-print, .bottom-nav { display: none !important; }
            .qr-card { break-inside: avoid; box-shadow: none; border: 1px solid #000; }
        }
    </style>
</head>
<body style="background:#f1f5f9;">

<div style="max-width:1060px; margin:0 auto; padding:20px 16px 96px;">

    @if($isAdmin)
        <div class="qr-admin-banner no-print">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                <div>
                    <h1 style="font-size:1.18rem; font-weight:800; color:#0f172a;">
                        &#128241; Kartu QR Code Absensi Otomatis
                    </h1>
                    <p style="font-size:0.84rem; color:#64748b; margin-top:2px;">
                        Scan QR Code di bawah dengan kamera HP siswa untuk langsung masuk otomatis sesuai NIS &amp; Nama terdaftar tanpa login manual.
                    </p>
                    <div style="margin-top:8px;">
                        @if($serverAktif)
                            <span class="badge" style="background:#dcfce7; color:#15803d;">
                                &#9989; Server Scan HP: AKTIF ({{ $baseHost }})
                            </span>
                        @else
                            <span class="badge" style="background:#fee2e2; color:#dc2626;">
                                &#9888; Server Scan HP Belum Aktif ({{ $baseHost }}) &mdash; Jalankan: php artisan serve --host=0.0.0.0 --port=8000
                            </span>
                        @endif
                    </div>
                </div>

                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <a href="{{ route('absensi.index') }}" class="btn btn-outline">
                        &larr; Kembali
                    </a>
                    <button type="button" class="btn btn-primary" onclick="window.print()">
                        &#128424; Cetak Semua Kartu QR
                    </button>
                </div>
            </div>

            <form action="{{ route('absensi.qr.kartu') }}" method="GET" style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; padding-top:12px; border-top:1px solid #e2e8f0;">
                <label style="font-size:0.84rem; font-weight:700; color:#334155;">Alamat Server / IP Wi-Fi:</label>
                <input type="text" name="host" class="form-control" style="max-width:280px;" value="{{ $baseHost }}" placeholder="http://192.168.1.41:8000">
                <button type="submit" class="btn btn-success">
                    Perbarui Link QR
                </button>
            </form>
        </div>
    @else
        <div class="no-print" style="display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:18px;">
            <a href="{{ route('absensi.index') }}" class="btn btn-outline" style="background:#ffffff; border-radius:999px;">
                &larr; Kembali
            </a>
        </div>
    @endif

    <div class="qr-grid" style="{{ !$isAdmin ? 'max-width:420px; margin:0 auto;' : '' }}">
        @foreach($kartuList as $kartu)
            <div class="qr-card">
                <span class="badge" style="background:#dbeafe; color:#1d4ed8; margin-bottom:10px;">
                    KARTU ABSENSI QR
                </span>
                <h2 style="font-size:1.25rem; font-weight:800; color:#0f172a;">
                    {{ $kartu->siswa->name }}
                </h2>
                <p style="font-size:0.84rem; color:#475569; font-weight:600; margin-top:4px;">
                    NIS: {{ $kartu->siswa->nis }} | Kelas: {{ $kartu->siswa->kelas }}
                </p>
                <p style="font-size:0.8rem; color:#64748b; margin-top:2px;">
                    Ortu/HP: {{ $kartu->siswa->no_hp_ortu }}
                </p>

                <div class="qr-img-box">
                    <img src="{{ $kartu->qrImage }}" alt="QR Code {{ $kartu->siswa->name }}">
                </div>

                <p style="font-size:0.78rem; color:#64748b;">
                    Arahkan kamera HP ke QR ini untuk langsung masuk ke akun presensi Anda.
                </p>

                @if($isAdmin)
                    <div class="no-print" style="margin-top:12px;">
                        <a href="{{ $kartu->scanUrl }}" target="_blank" class="btn btn-outline btn-sm" style="border-radius:999px;">
                            Uji Buka Halaman Scan &rarr;
                        </a>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

@if(!$isAdmin)
    <nav class="bottom-nav no-print">
        <a href="{{ route('absensi.index') }}" class="bottom-nav-item">
            <span class="nav-icon-pill">&#127968;</span>
            <span>Beranda</span>
        </a>
        <a href="{{ route('absensi.izin') }}" class="bottom-nav-item">
            <span class="nav-icon-pill">&#128221;</span>
            <span>Izin/Sakit</span>
        </a>
        <a href="{{ route('absensi.qr.kartu') }}" class="bottom-nav-item active">
            <span class="nav-icon-pill">&#128241;</span>
            <span>Kartu QR</span>
        </a>
        <a href="{{ url('/profil') }}" class="bottom-nav-item">
            <span class="nav-icon-pill">&#128100;</span>
            <span>Profil</span>
        </a>
    </nav>
@endif

</body>
</html>