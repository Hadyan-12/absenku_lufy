<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Administrator - Sekolah Absenku</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v={{ time() }}">
</head>
<body>
    <div class="auth-wrapper" style="max-width:480px;">
        <div class="auth-brand">
            <div class="auth-brand-icon">&#128737;</div>
            <h1>Sekolah Absenku</h1>
            <p>Registrasi Administrator Baru</p>
        </div>

        <div class="auth-card">
            <div class="auth-card-header">
                <span class="auth-badge admin">&#128273; Verifikasi Kode Sekolah</span>
                <h2>Daftar Akun Admin</h2>
            </div>

            @if(session('error'))
                <div class="alert alert-error">&#9888; {{ session('error') }}</div>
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

            <form action="{{ action([\App\Http\Controllers\AbsensiController::class, 'prosesAdminRegister']) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Kode Rahasia Sekolah</label>
                    <input type="text" name="kode_admin" class="form-control" placeholder="Masukkan kode rahasia sekolah" required>
                </div>

                <div class="form-group">
                    <label>Username Admin</label>
                    <input type="text" name="nis" class="form-control" value="{{ old('nis') }}" placeholder="Contoh: admin" required>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap Admin</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Operator Tata Usaha" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>

                <div class="form-group">
                    <label>Ulangi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang password" required>
                </div>

                <button type="submit" class="btn-submit admin">Buat Akun Admin</button>
            </form>

            <div class="auth-footer">
                Sudah punya akses? <a href="{{ action([\App\Http\Controllers\AbsensiController::class, 'showAdminLogin']) }}">Kembali ke Login Admin</a>
            </div>
        </div>
    </div>
</body>
</html>