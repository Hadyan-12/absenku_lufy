<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu QR Absensi - Sekolah Absenku</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; background: #f1f5f9; color: #0f172a; padding: 20px; }
        .container { max-width: 1060px; margin: 0 auto; }
        .card { background: #fff; border-radius: 16px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .server-ip-banner {
            background: #0f172a; color: #38bdf8; padding: 12px 18px; border-radius: 12px;
            font-size: 0.88rem; font-weight: 700; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center;
        }
        .qr-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; }
        .qr-card { background: #fff; border: 1.5px solid #cbd5e1; border-radius: 16px; padding: 20px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.04); }
        .qr-img { width: 190px; height: 190px; margin: 12px auto; display: block; border: 1px solid #e2e8f0; border-radius: 8px; padding: 4px; }
        .btn { display: inline-block; padding: 8px 16px; background: #2563eb; color: #fff; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 0.85rem; border: none; cursor: pointer; }
        .btn-outline { background: #fff; color: #1e293b; border: 1px solid #cbd5e1; }
        @media print { .no-print { display: none !important; } body { background: #fff; } }
    </style>
</head>
<body>
<div class="container">
    <div class="card no-print">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <div>
                <h1 style="font-size: 1.2rem; font-weight: 800;">📇 Kartu QR Absensi Otomatis</h1>
                <p style="font-size: 0.82rem; color: #64748b; margin-top:2px;">Scan dengan kamera HP untuk masuk langsung ke akun presensi siswa.</p>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('absensi.index') }}" class="btn btn-outline">&larr; Kembali</a>
                <button type="button" class="btn" onclick="window.print()">🖨️ Cetak Kartu</button>
            </div>
        </div>
    </div>

    <!-- Banner Informasi Host / IP Server yang Sedang Aktif -->
    <div class="server-ip-banner no-print">
        <div>🌐 Host Server Aktif Saat Ini: <span style="color: #fff;">{{ $baseHost }}</span></div>
        <div style="font-size: 0.75rem; color: #94a3b8;">Pastikan HP siswa terhubung ke Wi-Fi / Hotspot yang sama</div>
    </div>

    <div class="qr-grid">
        @foreach($kartuList as $item)
            <div class="qr-card">
                <span style="display:inline-block; background:#dbeafe; color:#1d4ed8; font-weight:700; font-size:0.72rem; padding:3px 10px; border-radius:999px; margin-bottom:8px;">KARTU ABSEN</span>
                <h3 style="font-size:1.1rem; font-weight:800; color:#0f172a;">{{ $item->siswa->name }}</h3>
                <p style="font-size:0.82rem; color:#475569; margin:4px 0;">NIS: {{ $item->siswa->nis }} • Kelas: {{ $item->siswa->kelas }}</p>
                
                <img src="{{ $item->qrImage }}" alt="QR {{ $item->siswa->name }}" class="qr-img">
                
                <!-- URL tujuan scan yang otomatis menyesuaikan IP / host laptop -->
                <div style="font-size: 0.72rem; color: #64748b; word-break: break-all; margin: 6px 0; background: #f8fafc; padding: 6px; border-radius: 6px;">
                    {{ $item->scanUrl }}
                </div>

                <a href="{{ $item->scanUrl }}" target="_blank" class="btn btn-outline no-print" style="font-size:0.78rem; margin-top:8px;">Uji Buka Scan &rarr;</a>
            </div>
        @endforeach
    </div>
</div>
</body>
</html>