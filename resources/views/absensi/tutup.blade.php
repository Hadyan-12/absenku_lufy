<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Sedang Tutup - Sekolah Absenku</title>
    <link rel="stylesheet" href="{{ asset('css/absensi.css') }}?v={{ time() }}">
    <style>
        .closed-wrapper {
            min-height: 100vh;
            background: linear-gradient(155deg, #0f172a 0%, #1e3a8a 65%, #1d4ed8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .closed-card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            border-radius: 24px;
            padding: 32px 24px;
            text-align: center;
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.3);
        }
        .closed-icon {
            width: 74px;
            height: 74px;
            border-radius: 50%;
            background: #fef3c7;
            color: #b45309;
            font-size: 2.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }
        .closed-card h2 {
            font-size: 1.3rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
        }
        .closed-card p {
            font-size: 0.9rem;
            color: #64748b;
            line-height: 1.55;
            margin-bottom: 18px;
        }
        .closed-schedule-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 20px;
            font-size: 0.86rem;
            color: #334155;
        }
    </style>
</head>
<body>
<div class="closed-wrapper">
    <div class="closed-card">
        <div class="closed-icon">&#127769;</div>
        <h2>Aplikasi Sedang Tutup / Istirahat</h2>
        <p>
            Maaf, aplikasi absensi sedang tutup atau dalam jam istirahat. Layar akan terbuka otomatis saat Admin membuka layanan.
        </p>

        <div class="closed-schedule-box">
            <div>Halo, <strong>{{ $user->name }}</strong> (NIS: {{$user->nis }})</div>
            <div style="margin-top:6px; color:#1d4ed8; font-weight:700;">
                Jam Operasional: {{ $jamAturan->apk_buka }} &ndash; {{$jamAturan->apk_tutup }} WIB
            </div>
            <div style="margin-top:4px; font-size:0.8rem; color:#64748b;">
                Waktu Saat Ini: <span id="jamTutupLive">{{ now('Asia/Jakarta')->format('H:i:s') }}</span> WIB
            </div>
        </div>

        <div style="display:flex; gap:10px; justify-content:center;">
            <a href="{{ route('absensi.index') }}" class="btn btn-primary" style="flex:1; border-radius:999px;">Cek Ulang</a>
            <form action="{{ route('logout') }}" method="POST" style="flex:1; margin:0;">
                @csrf
                <button type="submit" class="btn btn-outline btn-block" style="border-radius:999px;">Keluar Akun</button>
            </form>
        </div>
    </div>
</div>

<script>
    setInterval(() => {
        const now = new Date();
        document.getElementById('jamTutupLive').textContent = now.toTimeString().split(' ')[0];
    }, 1000);

    setInterval(async () => {
        try {
            const res = await fetch("{{ url('/absensi/cek-realtime') }}", {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.apk_tutup === false) {
                window.location.href = "{{ route('absensi.index') }}";
            }
        } catch (_) {}
    }, 3000);
</script>
</body>
</html>