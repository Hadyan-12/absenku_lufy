<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Sedang Tutup - Sekolah Absenku</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, sans-serif;
            min-height: 100vh;
            background: linear-gradient(155deg, #0f172a 0%, #1e3a8a 65%, #1d4ed8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #f8fafc;
        }
        .closed-card {
            background: #ffffff;
            color: #0f172a;
            width: 100%;
            max-width: 420px;
            border-radius: 24px;
            padding: 32px 24px;
            text-align: center;
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.3);
        }
        .closed-icon {
            width: 74px; height: 74px; border-radius: 50%;
            background: #fef3c7; color: #b45309; font-size: 2.1rem;
            display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;
        }
        .closed-schedule-box {
            background: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 14px; padding: 14px; margin: 18px 0; font-size: 0.86rem; color: #334155; text-align: left;
        }
        .btn { display: inline-block; padding: 12px 20px; border-radius: 999px; font-weight: 700; text-decoration: none; border: none; cursor: pointer; font-size: 0.88rem; }
        .btn-primary { background: #2563eb; color: #fff; width: 100%; }
    </style>
</head>
<body>
<div class="closed-card">
    <div class="closed-icon">🌙</div>
    <h2>Aplikasi Sedang Tutup / Istirahat</h2>
    <p style="font-size:0.9rem; color:#64748b; margin-top:6px;">
        {{ $jamAturan->pesan_tutup }}
    </p>

    <div class="closed-schedule-box">
        <div>Siswa: <strong>{{ $user->name ?? $siswa->name }}</strong></div>
        <div style="margin-top:6px; color:#1d4ed8; font-weight:700;">
            Jam Masuk: {{ $jamAturan->jam_masuk }} | Pulang: {{ $jamAturan->jam_pulang }} WIB
        </div>
        <div style="margin-top:4px; font-size:0.8rem; color:#64748b;">
            Waktu Server: <span id="jamTutupLive">{{ now('Asia/Jakarta')->format('H:i:s') }}</span> WIB
        </div>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">Keluar Akun</button>
    </form>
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
            if (data.status_server === 'buka') {
                window.location.href = "{{ route('absensi.index') }}";
            }
        } catch (_) {}
    }, 3000);
</script>
</body>
</html>