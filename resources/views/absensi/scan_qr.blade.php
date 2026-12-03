<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Absensi QR - {{ $siswa->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/absensi.css') }}?v={{ time() }}">
</head>
<body style="background:linear-gradient(155deg, #0f172a 0%, #1e3a8a 100%); min-height:100vh; padding:16px; display:flex; align-items:center; justify-content:center;">

<div class="modal-overlay" id="modalServerTutupQr" style="z-index:4000; align-items:center; padding:18px;">
    <div class="modal-box" style="max-width:390px; border-radius:24px; text-align:center; padding:26px 20px;">
        <div style="width:66px; height:66px; border-radius:50%; background:#fef3c7; display:inline-flex; align-items:center; justify-content:center; font-size:2rem; margin-bottom:12px;">
            &#127769;
        </div>
        <h3 style="font-size:1.2rem; font-weight:800; color:#0f172a; margin-bottom:6px;">
            Apk Sedang Tutup / Istirahat
        </h3>
        <p style="font-size:0.85rem; color:#475569; margin-bottom:16px;">
            Admin baru saja menutup jam operasional absensi. Silakan tunggu hingga dibuka kembali.
        </p>
        <a href="{{ route('absensi.index') }}" class="btn btn-primary btn-block" style="border-radius:999px; padding:12px;">
            Kembali ke Beranda
        </a>
    </div>
</div>

<div class="card" style="width:100%; max-width:460px; margin:0; border-radius:24px; padding:22px 20px;">
    <div style="text-align:center; margin-bottom:16px;">
        <span style="background:#dcfce7; color:#15803d; font-weight:700; font-size:0.76rem; padding:4px 12px; border-radius:999px;">
            &#9989; QR CODE TERVERIFIKASI
        </span>
        <h2 style="margin:10px 0 4px; color:#0f172a; font-size:1.28rem; font-weight:800;">Absensi Cepat Siswa</h2>
        <p style="color:#64748b; font-size:0.83rem;">
            {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }} &mdash;
            <strong id="jamQr" style="color:#1d4ed8;">{{ now('Asia/Jakarta')->format('H:i:s') }} WIB</strong>
        </p>
    </div>

    @if(session('sukses'))
        <div class="alert alert-success">&#9989; {{ session('sukses') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="padding-left:18px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:16px; background:#f8fafc; padding:12px; border-radius:14px; border:1px solid #e2e8f0; text-align:center;">
        <div>
            <small style="color:#64748b; font-weight:700; font-size:0.72rem;">JAM MASUK</small>
            <div style="font-weight:800; color:#15803d; font-size:1.05rem;">{{ $todayData->jam_masuk ?? '--:--:--' }}</div>
        </div>
        <div>
            <small style="color:#64748b; font-weight:700; font-size:0.72rem;">JAM PULANG</small>
            <div style="font-weight:800; color:#c2410c; font-size:1.05rem;">{{ $todayData->jam_pulang ?? '--:--:--' }}</div>
        </div>
    </div>

    <form action="{{ route('absensi.qr.simpan', ['nis' => $siswa->nis, 'token' => $token]) }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap Siswa</label>
            <input type="text" class="form-control" value="{{ $siswa->name }}" readonly style="background:#f1f5f9; font-weight:700;">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
            <div class="form-group">
                <label>NIS</label>
                <input type="text" class="form-control" value="{{ $siswa->nis }}" readonly style="background:#f1f5f9;">
            </div>
            <div class="form-group">
                <label>Kelas</label>
                <input type="text" class="form-control" value="{{ $siswa->kelas }}" readonly style="background:#f1f5f9;">
            </div>
        </div>

        <div class="form-group">
            <label>Nomor HP / Kontak Orang Tua</label>
            <input type="text" name="konfirmasi_ortu" class="form-control" value="{{ $siswa->no_hp_ortu }}" required>
        </div>

        <div class="form-group">
            <label>Jenis Presensi</label>
            <select name="tipe_absen" class="form-control">
                <option value="masuk" {{ !$todayData ? 'selected' : '' }}>Absen Masuk ({{ $jamAturan->masuk_mulai }} &ndash; {{ $jamAturan->masuk_selesai }})</option>
                <option value="pulang" {{ $todayData ? 'selected' : '' }}>Absen Pulang ({{ $jamAturan->pulang_mulai }} &ndash; {{ $jamAturan->pulang_selesai }})</option>
            </select>
        </div>

        <div class="form-group">
            <label>Status Kehadiran</label>
            <select name="status" class="form-control">
                <option value="Hadir">Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
            </select>
        </div>

        <div class="form-group">
            <label>Keterangan (Opsional jika Hadir, Wajib jika Izin/Sakit)</label>
            <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Hadir tepat waktu">
        </div>

        <div class="form-group">
            <label>&#128247; Foto Selfie Bukti (Opsional)</label>
            <input type="file" accept="image/*" capture="user" class="form-control" onchange="prosesFotoQr(this)">
            <canvas id="canvasQr" style="width:100%; max-height:180px; border-radius:10px; margin-top:8px; display:none;"></canvas>
            <input type="hidden" name="live_foto_base64" id="live_foto_base64">
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="padding:13px; font-size:0.95rem; border-radius:999px;">
            &#9989; Konfirmasi &amp; Simpan Presensi
        </button>
    </form>

    <div style="text-align:center; margin-top:14px;">
        <a href="{{ route('absensi.index') }}" style="font-size:0.83rem; color:#1d4ed8; text-decoration:none; font-weight:700;">
            Buka Beranda Aplikasi &rarr;
        </a>
    </div>
</div>

<script>
    setInterval(() => {
        document.getElementById('jamQr').textContent = new Date().toTimeString().split(' ')[0] + ' WIB';
    }, 1000);

    setInterval(async () => {
        try {
            const res = await fetch("{{ url('/absensi/cek-realtime') }}", {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.apk_tutup) {
                document.getElementById('modalServerTutupQr')?.classList.add('show');
            }
        } catch (_) {}
    }, 3000);

    function prosesFotoQr(input) {
        if (!input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = new Image();
            img.onload = function () {
                const canvas = document.getElementById('canvasQr');
                const ctx = canvas.getContext('2d');
                const maxW = 720;
                const scale = img.width > maxW ? (maxW / img.width) : 1;
                canvas.width = Math.round(img.width * scale);
                canvas.height = Math.round(img.height * scale);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

                ctx.fillStyle = 'rgba(15, 23, 42, 0.78)';
                ctx.fillRect(0, canvas.height - 34, canvas.width, 34);
                ctx.fillStyle = '#ffffff';
                ctx.font = 'bold 13px sans-serif';
                ctx.fillText('{{ $siswa->name }} ({{ $siswa->nis }}) - ' + new Date().toLocaleString('id-ID') + ' WIB', 10, canvas.height - 12);

                document.getElementById('live_foto_base64').value = canvas.toDataURL('image/jpeg', 0.85);
                canvas.style.display = 'block';
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
</script>
</body>
</html>