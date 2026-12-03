<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Masuk ke Akun Siswa - Sekolah Absenku</title>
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
        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 440px;
            border-radius: 26px;
            padding: 30px 24px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.28);
        }
        .login-header { text-align: center; margin-bottom: 24px; }
        .badge-portal {
            background: #e0f2fe; color: #0369a1; padding: 6px 14px;
            border-radius: 20px; font-size: 0.75rem; font-weight: 700;
            display: inline-block; margin-bottom: 10px;
        }
        .login-header h1 { font-size: 1.4rem; font-weight: 800; color: #0f172a; }
        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block; font-size: 0.84rem; font-weight: 700;
            color: #1e293b; margin-bottom: 6px;
        }
        .form-control {
            width: 100%; padding: 12px 14px; border: 1.5px solid #cbd5e1;
            border-radius: 13px; font-size: 15px; color: #0f172a;
            background: #ffffff; outline: none; transition: all 0.15s ease;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .password-container { position: relative; }
        .btn-toggle-pass {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            background: none; border: none; font-size: 0.8rem; font-weight: 700;
            color: #64748b; cursor: pointer;
        }
        .btn-submit {
            width: 100%; padding: 14px; border: none; border-radius: 999px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #ffffff;
            font-size: 0.96rem; font-weight: 800; cursor: pointer; margin-top: 10px;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.3);
        }
        .alert-err {
            background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5;
            border-radius: 12px; padding: 10px 14px; font-size: 0.82rem; margin-bottom: 16px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .alert-sukses {
            background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0;
            border-radius: 12px; padding: 10px 14px; font-size: 0.82rem; margin-bottom: 16px;
        }
        .btn-close { background: none; border: none; font-weight: bold; cursor: pointer; color: inherit; }
        .footer-links { text-align: center; margin-top: 20px; font-size: 0.84rem; color: #64748b; }
        .footer-links a { color: #1d4ed8; font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <span class="badge-portal">Portal Khusus Siswa</span>
            <h1>Masuk ke Akun Siswa</h1>
        </div>

        @if($errors->any())
            <div class="alert-err" id="alertErr">
                <span>⚠️ {{ $errors->first() }}</span>
                <button class="btn-close" onclick="document.getElementById('alertErr').style.display='none'">×</button>
            </div>
        @endif

        @if(session('sukses'))
            <div class="alert-sukses">
                ✅ {{ session('sukses') }}
            </div>
        @endif

        <form action="{{ route('login.proses') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>NIS atau Email Siswa</label>
                <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS atau Email..." value="{{ old('nis') }}" required autofocus>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="password-container">
                    <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Masukkan password..." required style="padding-right: 50px;">
                    <button type="button" class="btn-toggle-pass" id="btnToggle" onclick="togglePassword()">Lihat</button>
                </div>
            </div>

            <button type="submit" class="btn-submit">Masuk ke Absensi</button>
        </form>

        <div class="footer-links">
            Siswa baru belum punya akun? <a href="{{ route('register') }}">Daftar Siswa</a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passInput = document.getElementById('passwordInput');
            const btnToggle = document.getElementById('btnToggle');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                btnToggle.textContent = 'Sembunyikan';
            } else {
                passInput.type = 'password';
                btnToggle.textContent = 'Lihat';
            }
        }
    </script>
</body>
</html>