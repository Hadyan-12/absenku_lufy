<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Masuk Portal Admin - Sekolah Absenku</title>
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
            border-top: 5px solid #dc2626;
        }
        .login-header { text-align: center; margin-bottom: 24px; }
        .badge-portal {
            background: #fee2e2; color: #b91c1c; padding: 6px 14px;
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
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
        }
        .btn-submit {
            width: 100%; padding: 14px; border: none; border-radius: 999px;
            background: linear-gradient(135deg, #dc2626, #b91c1c); color: #ffffff;
            font-size: 0.96rem; font-weight: 800; cursor: pointer; margin-top: 10px;
            box-shadow: 0 8px 18px rgba(220, 38, 38, 0.3);
        }
        .alert-err {
            background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5;
            border-radius: 12px; padding: 10px 14px; font-size: 0.82rem; margin-bottom: 16px;
        }
        .footer-links { text-align: center; margin-top: 20px; font-size: 0.84rem; color: #64748b; }
        .footer-links a { color: #2563eb; font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <span class="badge-portal">Portal Administrator</span>
            <h1>Login Operator Sekolah</h1>
        </div>

        @if($errors->any())
            <div class="alert-err">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.proses') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>ID / NIS / Email Admin</label>
                <input type="text" name="nis" class="form-control" placeholder="Masukkan ID Admin..." value="{{ old('nis') }}" required autofocus>
            </div>

            <div class="form-group">
                <label>Password Admin</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password admin..." required>
            </div>

            <button type="submit" class="btn-submit">Masuk sebagai Admin</button>
        </form>

        <div class="footer-links">
            <a href="{{ route('login') }}">&larr; Kembali ke Login Siswa</a>
        </div>
    </div>
</body>
</html>