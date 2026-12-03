<!DOCTYPE html>
<html lang="{{ $user->bahasa ?? 'id' }}" class="{{ $user->dark_mode ? 'dark-theme' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>More &amp; Pengaturan - Sekolah Absenku</title>
    <link rel="stylesheet" href="{{ asset('css/absensi.css') }}?v={{ time() }}">
    <style>
        html.dark-theme body { background-color: #0b1120; color: #f1f5f9; }
        html.dark-theme .more-card,
        html.dark-theme .bottom-nav,
        html.dark-theme .side-drawer,
        html.dark-theme .modal-box,
        html.dark-theme .dots-dropdown {
            background-color: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }
        html.dark-theme .more-item { border-color: #334155 !important; color: #f8fafc !important; }
        html.dark-theme .more-item:active { background-color: #0f172a !important; }
        html.dark-theme .more-sub { color: #94a3b8 !important; }
        html.dark-theme .lang-select {
            background-color: #0f172a !important;
            color: #f8fafc !important;
            border-color: #475569 !important;
        }
        html.dark-theme .info-box-doc {
            background-color: #0f172a !important;
            border-color: #334155 !important;
            color: #cbd5e1 !important;
        }

        .more-card {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            padding: 8px 18px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
            margin-bottom: 20px;
        }
        .more-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 2px;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            color: #0f172a;
            background: transparent;
            border-top: none;
            border-left: none;
            border-right: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
        }
        .more-item:last-child { border-bottom: none; }
        .more-left {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }
        .more-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }
        .more-title { font-size: 0.94rem; font-weight: 700; display: block; }
        .more-sub { font-size: 0.76rem; color: #64748b; display: block; margin-top: 1px; }
        .more-arrow { color: #94a3b8; font-size: 1.1rem; font-weight: 700; }

        .lang-select {
            padding: 7px 12px;
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            font-size: 0.84rem;
            font-weight: 700;
            color: #0f172a;
            outline: none;
            cursor: pointer;
        }

        .ios-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 28px;
            flex-shrink: 0;
        }
        .ios-switch input { opacity: 0; width: 0; height: 0; }
        .ios-slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background-color: #cbd5e1;
            border-radius: 999px;
            transition: 0.25s;
        }
        .ios-slider::before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 3px;
            bottom: 3px;
            background-color: #ffffff;
            border-radius: 50%;
            transition: 0.25s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        .ios-switch input:checked + .ios-slider { background-color: #0ea5e9; }
        .ios-switch input:checked + .ios-slider::before { transform: translateX(22px); }

        .dots-menu-wrap { position: relative; }
        .dots-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 48px;
            width: 205px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.2);
            z-index: 2800;
            overflow: hidden;
        }
        .dots-dropdown.show { display: block; }
        .dots-dropdown a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 15px;
            font-size: 0.86rem;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
            border-bottom: 1px solid #f1f5f9;
        }
        html.dark-theme .dots-dropdown a { color: #f1f5f9; border-color: #334155; }

        .info-box-doc {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 15px;
            font-size: 0.86rem;
            line-height: 1.6;
            color: #334155;
            margin-bottom: 12px;
        }
        .info-box-doc h4 {
            font-size: 0.94rem;
            font-weight: 800;
            color: #1d4ed8;
            margin-bottom: 6px;
        }
        html.dark-theme .info-box-doc h4 { color: #60a5fa; }
    </style>
</head>
<body class="{{ !$isAdmin ? 'siswa-android' : '' }}">

@php
    $inisial = collect(explode(' ', $user->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
@endphp

@if(!$isAdmin)
    <div class="side-drawer-overlay android-only" id="drawerBackdrop" onclick="tutupDrawer()"></div>
    <aside class="side-drawer android-only" id="androidSideDrawer">
        <div class="side-drawer-header">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div style="width:52px; height:52px; border-radius:50%; background:rgba(255,255,255,0.2); display:flex; align-items:center; justify-content:center; font-size:1.2rem; font-weight:800; margin-bottom:10px;">
                    {{ $inisial ?: 'S' }}
                </div>
                <button type="button" onclick="tutupDrawer()" style="background:rgba(255,255,255,0.15); border:none; color:#ffffff; width:34px; height:34px; border-radius:10px; font-size:1.2rem; cursor:pointer;">&times;</button>
            </div>
            <div style="font-size:1.05rem; font-weight:800;">{{ $user->name }}</div>
            <div style="font-size:0.78rem; color:#bfdbfe;">NIS: {{ $user->nis }} &bull; {{ $user->kelas }}</div>
        </div>
        <ul class="side-drawer-menu">
            <li><a href="{{ route('absensi.index') }}">&#127968; Beranda Absensi</a></li>
            <li><a href="{{ route('absensi.izin') }}">&#128221; Pengajuan Izin &amp; Sakit</a></li>
            <li><a href="{{ route('chat.index') }}">&#128172; Chat Admin</a></li>
            <li><a href="{{ route('absensi.qr.kartu') }}">&#128241; Kartu QR Saya</a></li>
            <li><a href="{{ url('/profil') }}">&#128100; Profil &amp; Akun</a></li>
            <li><a href="{{ route('fitur.more') }}" class="active">&#9776; More &amp; Pengaturan</a></li>
            <li style="margin-top:auto; border-top:1px solid #f1f5f9; padding-top:8px;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="color:#dc2626;">&#10162; Keluar Akun</button>
                </form>
            </li>
        </ul>
    </aside>

    <div class="apk-header android-only" style="padding-bottom:46px;">
        <div class="apk-topbar" style="margin-bottom:4px;">
            <button type="button" class="apk-hamburger-btn" onclick="bukaDrawer()" title="Menu">&#9776;</button>
            <div style="font-size:1rem; font-weight:800;" data-i18n="header_more">More</div>
            <div class="dots-menu-wrap">
                <button type="button" class="apk-hamburger-btn" onclick="toggleDotsMenu()" title="Menu Lainnya">&#8942;</button>
                <div class="dots-dropdown" id="dotsDropdownMore">
                    <a href="{{ route('absensi.qr.kartu') }}">&#128241; Kartu QR Saya</a>
                    <a href="{{ route('fitur.security') }}">&#128274; Security</a>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="app-layout">
    <aside class="desktop-sidebar no-print">
        <div class="sidebar-brand">
            <span>&#128737; Sekolah Absenku</span>
        </div>
        <ul class="sidebar-nav">
            <li><a href="{{ route('absensi.index') }}">&#127968; Absensi Harian</a></li>
            <li><a href="{{ route('absensi.izin') }}">&#128221; Izin &amp; Surat Dokter</a></li>
            <li><a href="{{ route('chat.index') }}">&#128172; Chat {{ $isAdmin ? 'Siswa' : 'Admin' }}</a></li>
            <li><a href="{{ route('absensi.qr.kartu') }}">&#128241; Kartu QR Code</a></li>
            @if(!$isAdmin)
                <li><a href="{{ url('/profil') }}">&#128100; Profil Saya</a></li>
            @endif
            <li><a href="{{ route('fitur.more') }}" class="active">&#9881; More &amp; Pengaturan</a></li>
            <li style="margin-top:auto;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="color:#fca5a5;">&#10162; Keluar Akun</button>
                </form>
            </li>
        </ul>
    </aside>

    <div class="main-area">
        <header class="app-header desktop-style-header">
            <div class="nav-top-row">
                <span class="nav-btn-pill" style="background:rgba(255,255,255,0.22); font-weight:700;">
                    {{ $isAdmin ? 'ADMIN' : 'NIS: ' . $user->nis }}
                </span>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-keluar-pill">Keluar</button>
                </form>
            </div>
            <div style="text-align:center;">
                <h1 style="font-size:1.35rem; font-weight:800;">More &amp; Pengaturan Aplikasi</h1>
                <p style="font-size:0.86rem; opacity:0.9;">Bahasa, Tema Tampilan, Keamanan, &amp; Informasi Aplikasi</p>
            </div>
        </header>

        <main class="container" style="max-width:580px; margin-top:-28px; position:relative; z-index:12;">
            <div id="statusSimpanMore" style="display:none; background:#dcfce7; color:#15803d; border:1px solid #86efac; padding:10px 14px; border-radius:14px; font-size:0.83rem; font-weight:700; margin-bottom:14px; text-align:center;">
                &#9989; Pengaturan berhasil diperbarui!
            </div>

            <div class="more-card">
                <div class="more-item">
                    <div class="more-left">
                        <div class="more-icon" style="background:#dbeafe; color:#1d4ed8;">&#127760;</div>
                        <div>
                            <span class="more-title" data-i18n="lbl_lang">Language / Bahasa</span>
                            <span class="more-sub" data-i18n="sub_lang">Pilih bahasa tampilan offline</span>
                        </div>
                    </div>
                    <select id="pilihBahasa" class="lang-select" onchange="ubahPreferensi()">
                        <option value="id" {{ ($user->bahasa ?? 'id') === 'id' ? 'selected' : '' }}>Indonesia</option>
                        <option value="en" {{ ($user->bahasa ?? 'id') === 'en' ? 'selected' : '' }}>English</option>
                    </select>
                </div>

                <div class="more-item">
                    <div class="more-left">
                        <div class="more-icon" style="background:#f1f5f9; color:#0f172a;">&#127769;</div>
                        <div>
                            <span class="more-title" data-i18n="lbl_dark">Dark Mode</span>
                            <span class="more-sub" data-i18n="sub_dark">Tampilan gelap nyaman di mata</span>
                        </div>
                    </div>
                    <label class="ios-switch">
                        <input type="checkbox" id="toggleDarkMode" {{ $user->dark_mode ? 'checked' : '' }} onchange="ubahPreferensi()">
                        <span class="ios-slider"></span>
                    </label>
                </div>

                <a href="{{ route('fitur.security') }}" class="more-item">
                    <div class="more-left">
                        <div class="more-icon" style="background:#dcfce7; color:#15803d;">&#128737;</div>
                        <div>
                            <span class="more-title" data-i18n="lbl_sec">Security</span>
                            <span class="more-sub" data-i18n="sub_sec">Kunci PIN 6-Digit &amp; Sidik Jari</span>
                        </div>
                    </div>
                    <span class="more-arrow">&rsaquo;</span>
                </a>

                <button type="button" class="more-item" onclick="bukaModalMore('modalTos')">
                    <div class="more-left">
                        <div class="more-icon" style="background:#fef3c7; color:#b45309;">&#128220;</div>
                        <div>
                            <span class="more-title" data-i18n="lbl_tos">Term of Service</span>
                            <span class="more-sub" data-i18n="sub_tos">Aturan &amp; ketentuan penggunaan</span>
                        </div>
                    </div>
                    <span class="more-arrow">&rsaquo;</span>
                </button>

                <button type="button" class="more-item" onclick="bukaModalMore('modalAboutApp')">
                    <div class="more-left">
                        <div class="more-icon" style="background:#ede9fe; color:#6d28d9;">&#8505;</div>
                        <div>
                            <span class="more-title" data-i18n="lbl_about">About App</span>
                            <span class="more-sub" data-i18n="sub_about">Tujuan absensi, tata tertib &amp; kegunaan</span>
                        </div>
                    </div>
                    <span class="more-arrow">&rsaquo;</span>
                </button>
            </div>
        </main>
    </div>
</div>

<nav class="bottom-nav no-print">
    <a href="{{ route('absensi.index') }}" class="bottom-nav-item">
        <span class="nav-icon-pill">&#127968;</span>
        <span data-i18n="nav_home">Beranda</span>
    </a>
    <a href="{{ route('absensi.izin') }}" class="bottom-nav-item">
        <span class="nav-icon-pill">&#128221;</span>
        <span data-i18n="nav_izin">Izin/Sakit</span>
    </a>
    <a href="{{ route('chat.index') }}" class="bottom-nav-item">
        <span class="nav-icon-pill">&#128172;</span>
        <span data-i18n="nav_chat">Chat</span>
    </a>
    @if(!$isAdmin)
        <a href="{{ url('/profil') }}" class="bottom-nav-item">
            <span class="nav-icon-pill">&#128100;</span>
            <span data-i18n="nav_prof">Profil</span>
        </a>
    @endif
    <a href="{{ route('fitur.more') }}" class="bottom-nav-item active">
        <span class="nav-icon-pill">&#9776;</span>
        <span>More</span>
    </a>
</nav>

<div class="modal-overlay" id="modalTos" onclick="if(event.target.id==='modalTos') tutupModalMore('modalTos')">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="font-size:1.08rem; font-weight:800;">&#128220; Term of Service (Ketentuan Layanan)</h3>
            <button type="button" onclick="tutupModalMore('modalTos')" style="background:none; border:none; font-size:1.5rem; color:#64748b; cursor:pointer;">&times;</button>
        </div>

        <div class="info-box-doc">
            <h4>1. Keaslian Data &amp; Bukti Kehadiran</h4>
            <p>Siswa wajib mengisi presensi menggunakan akun NIS masing-masing serta melampirkan foto kamera langsung atau surat keterangan dokter yang sah saat mengajukan izin/sakit.</p>
        </div>

        <div class="info-box-doc">
            <h4>2. Batas Waktu Edit &amp; Persetujuan Admin</h4>
            <p>Perubahan data absensi atau bukti foto/video hanya dapat dilakukan setelah mengajukan permintaan edit dan mendapatkan persetujuan waktu dari Admin sekolah.</p>
        </div>

        <div class="info-box-doc">
            <h4>3. Etika Percakapan (Private Chat)</h4>
            <p>Fitur obrolan langsung antara Siswa dan Admin digunakan khusus untuk keperluan koordinasi kehadiran, konfirmasi izin, dan kendala teknis absensi sekolah.</p>
        </div>

        <button type="button" class="btn btn-primary btn-block" style="border-radius:999px; padding:12px;" onclick="tutupModalMore('modalTos')">
            Saya Mengerti
        </button>
    </div>
</div>

<div class="modal-overlay" id="modalAboutApp" onclick="if(event.target.id==='modalAboutApp') tutupModalMore('modalAboutApp')">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="font-size:1.08rem; font-weight:800;">&#8505; About App &mdash; Sekolah Absenku</h3>
            <button type="button" onclick="tutupModalMore('modalAboutApp')" style="background:none; border:none; font-size:1.5rem; color:#64748b; cursor:pointer;">&times;</button>
        </div>

        <div class="info-box-doc">
            <h4>&#127919; Tujuan Dibuatnya Aplikasi Absensi</h4>
            <p><strong>Sekolah Absenku</strong> dirancang untuk menciptakan pencatatan kehadiran siswa yang transparan, cepat, akurat secara real-time, dan terhubung langsung dengan orang tua maupun pihak sekolah tanpa bergantung pada koneksi internet luar (100% jaringan lokal sekolah).</p>
        </div>

        <div class="info-box-doc">
            <h4>&#128203; Aturan &amp; Hal yang Wajib Diikuti Siswa</h4>
            <ul style="padding-left:18px; margin-top:4px;">
                <li>Melakukan presensi <strong>Masuk</strong> dan <strong>Pulang</strong> sesuai jam operasional yang ditetapkan sekolah.</li>
                <li>Mengambil foto bukti kehadiran atau foto profil menggunakan <strong>CameraLive</strong> secara jujur.</li>
                <li>Segera mengunggah surat dokter atau bukti pendukung apabila berhalangan hadir karena Sakit atau Izin.</li>
                <li>Menjaga kerahasiaan akun, PIN keamanan, dan Kartu QR pribadi.</li>
            </ul>
        </div>

        <div class="info-box-doc">
            <h4>&#9881; Kegunaan Setiap Fitur Utama</h4>
            <ul style="padding-left:18px; margin-top:4px;">
                <li><strong>Beranda Absensi:</strong> Merekam jam masuk/pulang harian beserta bukti foto &amp; video.</li>
                <li><strong>Izin &amp; Sakit:</strong> Mengirim surat keterangan tidak masuk secara digital ke Admin.</li>
                <li><strong>Private Chat:</strong> Komunikasi 1-on-1 dengan Admin (teks, voice note real-time, foto kamera, dan lokasi).</li>
                <li><strong>Kartu QR:</strong> Pemindaian cepat kehadiran di gerbang/kelas sekolah.</li>
                <li><strong>Security:</strong> Melindungi akses akun siswa dengan PIN 6-Digit dan Sidik Jari.</li>
            </ul>
        </div>

        <button type="button" class="btn btn-primary btn-block" style="border-radius:999px; padding:12px;" onclick="tutupModalMore('modalAboutApp')">
            Tutup Informasi
        </button>
    </div>
</div>

<script>
    const KAMUS_BAHASA = {
        id: {
            header_more: 'More',
            lbl_lang: 'Language / Bahasa',
            sub_lang: 'Pilih bahasa tampilan offline',
            lbl_dark: 'Dark Mode',
            sub_dark: 'Tampilan gelap nyaman di mata',
            lbl_sec: 'Security',
            sub_sec: 'Kunci PIN 6-Digit & Sidik Jari',
            lbl_tos: 'Term of Service',
            sub_tos: 'Aturan & ketentuan penggunaan',
            lbl_about: 'About App',
            sub_about: 'Tujuan absensi, tata tertib & kegunaan',
            nav_home: 'Beranda',
            nav_izin: 'Izin/Sakit',
            nav_chat: 'Chat',
            nav_prof: 'Profil'
        },
        en: {
            header_more: 'More',
            lbl_lang: 'Language',
            sub_lang: 'Choose offline display language',
            lbl_dark: 'Dark Mode',
            sub_dark: 'Comfortable dark appearance',
            lbl_sec: 'Security',
            sub_sec: '6-Digit PIN & Fingerprint Lock',
            lbl_tos: 'Term of Service',
            sub_tos: 'Rules & terms of application use',
            lbl_about: 'About App',
            sub_about: 'Attendance purpose, rules & features',
            nav_home: 'Home',
            nav_izin: 'Leave/Sick',
            nav_chat: 'Chat',
            nav_prof: 'Profile'
        }
    };

    function terapkanBahasa(kode) {
        const dict = KAMUS_BAHASA[kode] || KAMUS_BAHASA.id;
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            if (dict[key]) el.textContent = dict[key];
        });
    }

    function bukaDrawer() {
        document.getElementById('androidSideDrawer')?.classList.add('open');
        document.getElementById('drawerBackdrop')?.classList.add('show');
    }
    function tutupDrawer() {
        document.getElementById('androidSideDrawer')?.classList.remove('open');
        document.getElementById('drawerBackdrop')?.classList.remove('show');
    }
    function toggleDotsMenu() {
        document.getElementById('dotsDropdownMore')?.classList.toggle('show');
    }
    window.addEventListener('click', (e) => {
        if (!e.target.closest('.dots-menu-wrap')) {
            document.getElementById('dotsDropdownMore')?.classList.remove('show');
        }
    });

    function bukaModalMore(id) { document.getElementById(id)?.classList.add('show'); }
    function tutupModalMore(id) { document.getElementById(id)?.classList.remove('show'); }

    async function ubahPreferensi() {
        const bahasa = document.getElementById('pilihBahasa').value;
        const darkMode = document.getElementById('toggleDarkMode').checked;

        if (darkMode) {
            document.documentElement.classList.add('dark-theme');
        } else {
            document.documentElement.classList.remove('dark-theme');
        }
        terapkanBahasa(bahasa);

        try {
            const res = await fetch("{{ route('fitur.preferensi') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ bahasa: bahasa, dark_mode: darkMode })
            });
            if (res.ok) {
                const notif = document.getElementById('statusSimpanMore');
                notif.style.display = 'block';
                setTimeout(() => notif.style.display = 'none', 2500);
            }
        } catch (_) {}
    }

    window.addEventListener('DOMContentLoaded', () => {
        terapkanBahasa("{{ $user->bahasa ?? 'id' }}");
    });
</script>
</body>
</html>