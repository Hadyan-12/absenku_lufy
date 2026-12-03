<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Daftar Akun Siswa - Sekolah Absenku</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', system-ui, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(145deg, #0f172a 0%, #1e3a8a 60%, #1d4ed8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 14px;
            color: #0f172a;
        }
        .reg-card {
            background: #ffffff;
            width: 100%;
            max-width: 480px;
            border-radius: 26px;
            padding: 26px 22px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.28);
        }
        .reg-header { text-align: center; margin-bottom: 20px; }
        .reg-header h1 { font-size: 1.35rem; font-weight: 800; color: #0f172a; }
        .reg-header p { font-size: 0.84rem; color: #64748b; margin-top: 4px; }
        .form-group { margin-bottom: 15px; }
        .form-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 13px;
            font-size: 15px;
            color: #0f172a;
            background: #ffffff;
            outline: none;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .gender-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .gender-option input { display: none; }
        .gender-box {
            border: 1.5px solid #cbd5e1;
            border-radius: 13px;
            padding: 11px;
            text-align: center;
            font-weight: 700;
            font-size: 0.9rem;
            color: #475569;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .gender-option input:checked + .gender-box {
            border-color: #2563eb;
            background: #eff6ff;
            color: #1d4ed8;
        }
        .phone-row {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 8px;
        }
        .region-pill {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            background: #f8fafc;
            border: 1.5px solid #cbd5e1;
            border-radius: 13px;
            padding: 10px 13px;
            font-size: 0.84rem;
            font-weight: 700;
            color: #1e293b;
        }
        .btn-detect {
            background: #dbeafe;
            color: #1d4ed8;
            border: none;
            border-radius: 9px;
            padding: 6px 10px;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            font-size: 0.96rem;
            font-weight: 800;
            cursor: pointer;
            margin-top: 6px;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.3);
        }
        .alert-err {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fca5a5;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 0.82rem;
            margin-bottom: 14px;
        }
    </style>
</head>
<body>
    <div class="reg-card">
        <div class="reg-header">
            <h1>Daftar Akun Siswa</h1>
            <p>Sekolah Absenku &bull; Lengkapi identitas pendaftaran</p>
        </div>

        @if($errors->any())
            <div class="alert-err">
                <ul style="padding-left:16px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" onsubmit="gabungNomorHp()">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap siswa" value="{{ old('name') }}" required>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                <div class="form-group">
                    <label>NIS</label>
                    <input type="text" name="nis" class="form-control" placeholder="Contoh: 5001" value="{{ old('nis') }}" required>
                </div>
                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 1" value="{{ old('kelas') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Gender (Tidak dapat diubah setelah daftar)</label>
                <div class="gender-grid">
                    <label class="gender-option">
                        <input type="radio" name="gender" value="Male" {{ old('gender', 'Male') === 'Male' ? 'checked' : '' }} required>
                        <div class="gender-box">&#9794; Male</div>
                    </label>
                    <label class="gender-option">
                        <input type="radio" name="gender" value="Female" {{ old('gender') === 'Female' ? 'checked' : '' }} required>
                        <div class="gender-box">&#9792; Female</div>
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label>Nomor HP / Kontak Orang Tua</label>
                <div class="phone-row">
                    <select id="kodeNegara" class="form-control" style="padding:11px 8px; font-weight:700;">
                        <option value="+62" selected>&#127470;&#127465; +62</option>
                        <option value="+60">&#127474;&#127486; +60</option>
                        <option value="+65">&#127480;&#127468; +65</option>
                        <option value="+673">&#127463;&#127475; +673</option>
                        <option value="+61">&#127462;&#127482; +61</option>
                        <option value="+81">&#127471;&#127477; +81</option>
                    </select>
                    <input type="tel" id="nomorLokal" class="form-control" placeholder="81234567890" required>
                </div>
                <input type="hidden" name="no_hp_ortu" id="noHpGabungan" value="{{ old('no_hp_ortu') }}">
            </div>

            <div class="form-group">
                <label>Negara / Wilayah Terdeteksi (Otomatis)</label>
                <div class="region-pill">
                    <span id="teksWilayah">&#127758; Mendeteksi wilayah...</span>
                    <button type="button" class="btn-detect" onclick="deteksiWilayahMakro(true)">Perbarui</button>
                </div>
                <input type="hidden" name="negara_wilayah" id="inputNegaraWilayah" value="{{ old('negara_wilayah') }}">
                <small style="display:block; color:#64748b; font-size:0.73rem; margin-top:4px;">
                    Hanya mendeteksi batas negara/wilayah makro (tanpa menyimpan nama desa atau kota).
                </small>
            </div>

            <div class="form-group">
                <label>Email Aktif</label>
                <input type="email" name="email" class="form-control" placeholder="siswa@sekolah.local" value="{{ old('email') }}" required>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                </div>
                <div class="form-group">
                    <label>Ulangi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>
            </div>

            <button type="submit" class="btn-submit">Daftar &amp; Masuk Aplikasi</button>
        </form>

        <div style="text-align:center; margin-top:16px; font-size:0.84rem; color:#64748b;">
            Sudah punya akun? <a href="{{ route('login') }}" style="color:#1d4ed8; font-weight:700; text-decoration:none;">Masuk di sini</a>
        </div>
    </div>

    <script>
        function gabungNomorHp() {
            const kode = document.getElementById('kodeNegara').value;
            let num = document.getElementById('nomorLokal').value.trim().replace(/^0+/, '');
            document.getElementById('noHpGabungan').value = '(' + kode + ') ' + num;
        }

        function setHasilWilayah(label) {
            document.getElementById('teksWilayah').textContent = label;
            document.getElementById('inputNegaraWilayah').value = label;
        }

        function klasifikasiKoordinatNegara(lat, lon) {
            if (lat >= -11.2 && lat <= 6.2 && lon >= 94.8 && lon <= 141.2) {
                if (lon < 115.0) return 'Indonesia (Wilayah Barat)';
                if (lon < 125.0) return 'Indonesia (Wilayah Tengah)';
                return 'Indonesia (Wilayah Timur)';
            }
            if (lat >= 1.1 && lat <= 7.5 && lon >= 99.5 && lon <= 119.5) {
                return 'Asia Tenggara (Malaysia / Singapura / Brunei)';
            }
            return 'Wilayah Tidak Dikenal / Antah Berantah';
        }

        function deteksiWilayahMakro(mintaGps = false) {
            const tz = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
            let hasilAwal = 'Wilayah Tidak Dikenal / Antah Berantah';

            if (tz.includes('Jakarta') || tz.includes('Pontianak')) {
                hasilAwal = 'Indonesia (Wilayah Barat)';
            } else if (tz.includes('Makassar') || tz.includes('Ujung_Pandang')) {
                hasilAwal = 'Indonesia (Wilayah Tengah)';
            } else if (tz.includes('Jayapura')) {
                hasilAwal = 'Indonesia (Wilayah Timur)';
            } else if (tz.includes('Asia/')) {
                hasilAwal = 'Wilayah Asia (' + tz.split('/')[0] + ')';
            }
            setHasilWilayah(hasilAwal);

            if (mintaGps && navigator.geolocation) {
                document.getElementById('teksWilayah').textContent = 'Memeriksa sinyal wilayah...';
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        const wilayahGps = klasifikasiKoordinatNegara(pos.coords.latitude, pos.coords.longitude);
                        setHasilWilayah(wilayahGps);
                    },
                    () => {
                        setHasilWilayah(hasilAwal);
                    },
                    { timeout: 4000, maximumAge: 60000 }
                );
            }
        }

        window.addEventListener('DOMContentLoaded', () => deteksiWilayahMakro(true));
    </script>
</body>
</html>