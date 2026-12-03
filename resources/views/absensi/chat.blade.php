<!DOCTYPE html>
<html lang="{{ $user->bahasa ?? 'id' }}" class="{{ $user->dark_mode ? 'dark-theme' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Private Chat - Sekolah Absenku</title>
    <link rel="stylesheet" href="{{ asset('css/absensi.css') }}?v={{ time() }}">
    <style>
        html.dark-theme body { background-color: #0b1120; color: #f1f5f9; }
        html.dark-theme .chat-shell,
        html.dark-theme .chat-sidebar,
        html.dark-theme .chat-topbar,
        html.dark-theme .chat-composer,
        html.dark-theme .dots-dropdown,
        html.dark-theme .modal-box,
        html.dark-theme .attach-drawer,
        html.dark-theme .bottom-nav {
            background-color: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }
        html.dark-theme .contact-item { border-color: #334155 !important; color: #f1f5f9 !important; }
        html.dark-theme .contact-item:hover,
        html.dark-theme .contact-item.active { background-color: #0f172a !important; }
        html.dark-theme .bubble-other {
            background-color: #334155 !important;
            color: #f8fafc !important;
            border-color: #475569 !important;
        }
        html.dark-theme .composer-input-wrap,
        html.dark-theme .chat-search-box input,
        html.dark-theme .chat-search-box select {
            background-color: #0f172a !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }
        html.dark-theme .composer-input-wrap input { color: #f8fafc !important; }

        @media (min-width: 769px) {
            .desktop-sidebar.chat-fixed-sidebar {
                position: fixed !important;
                top: 0;
                left: 0;
                bottom: 0;
                width: 240px;
                height: 100vh;
                z-index: 100;
            }
            .chat-page-wrap {
                margin-left: 240px;
                width: calc(100% - 240px);
                height: 100vh;
            }
        }
        @media (max-width: 768px) {
            .desktop-sidebar.chat-fixed-sidebar {
                display: none !important;
            }
            .chat-page-wrap {
                margin-left: 0;
                width: 100%;
                height: 100dvh;
            }
        }

        .chat-page-wrap {
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-shell {
            display: flex;
            flex: 1;
            min-height: 0;
            background: #ffffff;
            position: relative;
        }

        .chat-sidebar {
            width: 330px;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            background: #ffffff;
            flex-shrink: 0;
        }
        .chat-sidebar-head {
            padding: 16px;
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: #ffffff;
        }
        .chat-search-box {
            padding: 10px 12px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .chat-search-box input {
            width: 100%;
            padding: 9px 13px;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            font-size: 0.84rem;
            outline: none;
        }
        .contact-list {
            flex: 1;
            overflow-y: auto;
            padding-bottom: 84px;
        }
        .contact-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px 15px;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            color: #0f172a;
            transition: background 0.15s;
        }
        .contact-item:hover, .contact-item.active { background: #eff6ff; }
        .contact-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            color: #ffffff;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }
        .badge-unread {
            background: #0ea5e9;
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 999px;
        }

        .chat-room {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 0;
            position: relative;
        }

        .empty-chat-title {
            font-weight: 800;
            color: #0f172a;
            font-size: 1.12rem;
        }
        html.dark-theme .empty-chat-title {
            color: #f8fafc;
        }

        @media (max-width: 768px) {
            .chat-sidebar { width: 100%; }
            .chat-sidebar.hide-mobile { display: none; }
            .chat-room.hide-mobile { display: none; }
        }

        .chat-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: calc(12px + env(safe-area-inset-top, 0px)) 14px 12px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            z-index: 20;
        }
        .chat-user-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            flex: 1;
        }
        .btn-icon-round {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #0f172a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 1.05rem;
            cursor: pointer;
            flex-shrink: 0;
        }
        html.dark-theme .btn-icon-round {
            background: #0f172a;
            border-color: #334155;
            color: #f8fafc;
        }

        .chat-messages-area {
            flex: 1;
            overflow-y: auto;
            padding: 16px 14px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            background-color: #eef2f6;
            background-size: cover;
            background-position: center;
        }
        html.dark-theme .chat-messages-area { background-color: #0f172a; }

        .wp-blue-sky { background: linear-gradient(160deg, #dbeafe 0%, #bfdbfe 50%, #93c5fd 100%) !important; }
        .wp-mint-breeze { background: linear-gradient(160deg, #dcfce7 0%, #a7f3d0 100%) !important; }
        .wp-sunset-warm { background: linear-gradient(160deg, #fef3c7 0%, #fed7aa 100%) !important; }
        .wp-dark-slate { background: linear-gradient(160deg, #0f172a 0%, #1e293b 100%) !important; }

        .msg-row {
            display: flex;
            flex-direction: column;
            max-width: 80%;
            position: relative;
        }
        .msg-row.mine { align-self: flex-end; align-items: flex-end; }
        .msg-row.other { align-self: flex-start; align-items: flex-start; }

        .bubble {
            padding: 10px 14px;
            border-radius: 18px;
            font-size: 0.9rem;
            line-height: 1.45;
            word-break: break-word;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
            position: relative;
        }
        .bubble-mine {
            background: #0ea5e9;
            color: #ffffff;
            border-bottom-right-radius: 4px;
        }
        .bubble-other {
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #e2e8f0;
            border-bottom-left-radius: 4px;
        }
        .bubble-meta {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            font-size: 0.68rem;
            margin-top: 4px;
            opacity: 0.85;
        }
        .msg-actions {
            display: flex;
            gap: 8px;
            margin-top: 3px;
            font-size: 0.72rem;
        }
        .msg-actions button {
            background: rgba(15, 23, 42, 0.08);
            border: none;
            border-radius: 8px;
            padding: 2px 8px;
            color: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .chat-composer {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 10px 12px calc(10px + env(safe-area-inset-bottom, 0px));
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 20;
        }
        .composer-input-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            padding: 6px 14px;
        }
        .composer-input-wrap input {
            flex: 1;
            border: none;
            background: transparent;
            font-size: 0.92rem;
            outline: none;
            padding: 5px 0;
        }
        .composer-icon-btn {
            background: none;
            border: none;
            font-size: 1.15rem;
            cursor: pointer;
            padding: 2px 4px;
            color: #475569;
        }
        .btn-send-circle {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: none;
            background: #0ea5e9;
            color: #ffffff;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.35);
        }

        .attach-drawer {
            display: none;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 14px 16px;
            gap: 24px;
            justify-content: center;
        }
        .attach-drawer.show { display: flex; }
        .attach-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 0.8rem;
            font-weight: 700;
            color: inherit;
        }
        .attach-circle {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            color: #ffffff;
        }

        .voice-rec-bar {
            display: none;
            flex: 1;
            align-items: center;
            justify-content: space-between;
            background: #0ea5e9;
            color: #ffffff;
            border-radius: 999px;
            padding: 8px 16px;
            font-weight: 700;
            font-size: 0.88rem;
        }
        .voice-rec-bar.show { display: flex; }

        .dots-menu-wrap { position: relative; }
        .dots-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 44px;
            width: 240px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.22);
            z-index: 2800;
            overflow: hidden;
        }
        .dots-dropdown.show { display: block; }
        .dots-dropdown button, .dots-dropdown a {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 13px 15px;
            font-size: 0.84rem;
            font-weight: 700;
            color: inherit;
            background: transparent;
            border: none;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            text-align: left;
            cursor: pointer;
        }

        .wp-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin: 12px 0;
        }
        .wp-choice {
            height: 64px;
            border-radius: 14px;
            border: 2px solid #cbd5e1;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 800;
        }
    </style>
</head>
<body>

<aside class="desktop-sidebar chat-fixed-sidebar no-print">
    <div class="sidebar-brand">
        <span>&#128737; Sekolah Absenku</span>
    </div>
    <ul class="sidebar-nav">
        <li><a href="{{ route('absensi.index') }}">&#127968; Absensi Harian</a></li>
        <li><a href="{{ route('absensi.izin') }}">&#128221; Izin &amp; Surat Dokter</a></li>
        <li><a href="{{ route('chat.index') }}" class="active">&#128172; Chat {{ $isAdmin ? 'Siswa' : 'Admin' }}</a></li>
        <li><a href="{{ route('absensi.qr.kartu') }}">&#128241; Kartu QR Code</a></li>
        @if(!$isAdmin)
            <li><a href="{{ url('/profil') }}">&#128100; Profil Saya</a></li>
        @endif
        <li><a href="{{ route('fitur.more') }}">&#9881; More &amp; Pengaturan</a></li>
        <li style="margin-top:auto;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="color:#fca5a5;">&#10162; Keluar Akun</button>
            </form>
        </li>
    </ul>
</aside>

<div class="chat-page-wrap">
    <div class="chat-shell">
        @if($isAdmin)
            <div class="chat-sidebar {{ $lawanAktif ? 'hide-mobile' : '' }}" id="panelDaftarKontak">
                <div class="chat-sidebar-head">
                    <div style="display:flex; align-items:center; justify-content:space-between;">
                        <h2 style="font-size:1.08rem; font-weight:800;">&#128172; Chat Siswa</h2>
                        <a href="{{ route('absensi.index') }}" style="color:#ffffff; font-size:0.82rem; font-weight:700; text-decoration:none;">&larr; Beranda</a>
                    </div>
                    <p style="font-size:0.75rem; opacity:0.88; margin-top:2px;">&#128274; Terenkripsi Privat 1-on-1</p>
                </div>

                <div class="chat-search-box">
                    <input type="text" id="cariKontakInput" placeholder="Cari nama atau NIS siswa..." onkeyup="filterKontakSiswa()">

                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        <button type="button" class="filter-chip-chat" onclick="setStatusFilterChat(this, 'all')"
                                style="padding:4px 10px; border-radius:999px; border:1px solid #cbd5e1; background:#2563eb; color:#fff; font-size:0.73rem; font-weight:700; cursor:pointer;">
                            Semua
                        </button>
                        <button type="button" class="filter-chip-chat" onclick="setStatusFilterChat(this, 'unread')"
                                style="padding:4px 10px; border-radius:999px; border:1px solid #cbd5e1; background:#f8fafc; color:#334155; font-size:0.73rem; font-weight:700; cursor:pointer;">
                            Belum Dibaca
                        </button>
                        <button type="button" class="filter-chip-chat" onclick="setStatusFilterChat(this, 'replied')"
                                style="padding:4px 10px; border-radius:999px; border:1px solid #cbd5e1; background:#f8fafc; color:#334155; font-size:0.73rem; font-weight:700; cursor:pointer;">
                            Sudah Dibalas
                        </button>
                    </div>

                    <select id="filterKelasSelect" onchange="filterKontakSiswa()"
                            style="width:100%; padding:6px 10px; border-radius:10px; border:1px solid #cbd5e1; font-size:0.78rem; font-weight:700;">
                        <option value="">Semua Kelas</option>
                        @foreach($daftarKelas ?? [] as $kls)
                            <option value="{{ strtolower($kls) }}">{{ $kls }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="contact-list" id="listKontakSiswa">
                    @forelse($daftarKontak as $kontak)
                        @php
                            $initK = collect(explode(' ', $kontak->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                        @endphp
                        <a href="{{ route('chat.index', ['user_id' => $kontak->id]) }}"
                           class="contact-item {{ ($lawanAktif && $lawanAktif->id === $kontak->id) ? 'active' : '' }}"
                           data-nama="{{ strtolower($kontak->name . ' ' . $kontak->nis . ' ' . $kontak->kelas) }}"
                           data-kelas="{{ strtolower($kontak->kelas) }}"
                           data-unread="{{ $kontak->unread_count > 0 ? '1' : '0' }}"
                           data-replied="{{ ($kontak->has_replied ?? false) ? '1' : '0' }}">
                            <div class="contact-avatar">{{ $initK ?: 'S' }}</div>
                            <div style="flex:1; min-width:0;">
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <strong style="font-size:0.9rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $kontak->name }}</strong>
                                    <span class="badge-unread" id="badgeUnread_{{ $kontak->id }}" style="{{ $kontak->unread_count > 0 ? '' : 'display:none;' }}">
                                        {{ $kontak->unread_count }}
                                    </span>
                                </div>
                                <div style="font-size:0.75rem; color:#94a3b8; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                    {{ $kontak->kelas }} &bull; {{ $kontak->preview_terakhir ?? 'Belum ada pesan' }}
                                </div>
                            </div>
                        </a>
                    @empty
                        <div style="padding:24px; text-align:center; color:#94a3b8; font-size:0.85rem;">Belum ada siswa terdaftar.</div>
                    @endforelse
                </div>
            </div>
        @endif

        <div class="chat-room {{ ($isAdmin && !$lawanAktif) ? 'hide-mobile' : '' }}">
            @if($lawanAktif)
                @php
                    $initLawan = collect(explode(' ', $lawanAktif->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                    $wpSaved = $user->chat_wallpaper ?? 'default';
                    $wpClass = in_array($wpSaved, ['blue-sky', 'mint-breeze', 'sunset-warm', 'dark-slate']) ? 'wp-' . $wpSaved : '';
                    $wpCustomStyle = str_starts_with($wpSaved, 'custom:')
                        ? "background-image: url('" . asset('storage/' . substr($wpSaved, 7)) . "');"
                        : '';
                @endphp

                <div class="chat-topbar">
                    <div class="chat-user-meta">
                        <a href="{{ $isAdmin ? route('chat.index') : route('absensi.index') }}" class="btn-icon-round" title="Kembali">&larr;</a>
                        <div class="contact-avatar" style="width:40px; height:40px; font-size:0.95rem;">{{ $initLawan ?: 'A' }}</div>
                        <div style="min-width:0;">
                            <div style="font-size:0.95rem; font-weight:800; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                {{ $lawanAktif->name }}
                            </div>
                            <div style="font-size:0.73rem; color:#16a34a; font-weight:700;">
                                &#128274; Terenkripsi Privat &bull; {{ $isAdmin ? ($lawanAktif->kelas . ' (' . $lawanAktif->nis . ')') : 'Admin Sekolah' }}
                            </div>
                        </div>
                    </div>

                    <div class="dots-menu-wrap">
                        <button type="button" class="btn-icon-round" onclick="document.getElementById('dotsChatMenu').classList.toggle('show')" title="Pengaturan Chat">&#8943;</button>
                        <div class="dots-dropdown" id="dotsChatMenu">
                            <button type="button" onclick="togglePesanSementara24Jam()">
                                <span>&#9203; Pesan Sementara 24 Jam</span>
                                <strong id="lblStatus24h" style="color:#0ea5e9;">{{ $user->chat_auto_delete_24h ? 'ON' : 'OFF' }}</strong>
                            </button>
                            <button type="button" onclick="bukaModalWallpaper()">
                                <span>&#127912; Wallpaper Chat Pribadi</span>
                                <span>&rsaquo;</span>
                            </button>
                            @if(!$isAdmin)
                                <a href="{{ route('absensi.qr.kartu') }}">
                                    <span>&#128241; Kartu QR Saya</span>
                                    <span>&rsaquo;</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div style="background:rgba(22,163,74,0.12); color:#16a34a; font-size:0.73rem; font-weight:700; text-align:center; padding:5px 12px;">
                    &#128737; Percakapan ini dilindungi enkripsi privat antara Anda dan {{ $isAdmin ? 'Siswa' : 'Admin Sekolah' }}.
                </div>

                <div id="banner24Jam" style="{{ $user->chat_auto_delete_24h ? '' : 'display:none;' }} background:rgba(14,165,233,0.14); color:#0ea5e9; font-size:0.74rem; font-weight:700; text-align:center; padding:5px 12px;">
                    &#9203; Pesan sementara aktif: Pesan baru otomatis hilang permanen setelah 24 jam.
                </div>

                <div class="chat-messages-area {{ $wpClass }}" id="chatMessagesBox" style="{{ $wpCustomStyle }}">
                    <div style="text-align:center; color:#94a3b8; font-size:0.82rem; margin:auto;">Memuat percakapan...</div>
                </div>

                <div class="attach-drawer" id="attachDrawer">
                    <button type="button" class="attach-item" onclick="bukaCameraLiveChat()">
                        <div class="attach-circle" style="background:#ef4444;">&#128247;</div>
                        <span>CameraLive</span>
                    </button>
                    <button type="button" class="attach-item" onclick="kirimLokasiMapsChat()">
                        <div class="attach-circle" style="background:#0ea5e9;">&#128205;</div>
                        <span>Maps / Lokasi</span>
                    </button>
                </div>

                <div class="chat-composer">
                    <div class="composer-input-wrap" id="textComposerWrap">
                        <input type="text" id="inputPesanTeks" placeholder="Ketik pesan..." onkeypress="if(event.key==='Enter') kirimPesanTeks()">
                        <button type="button" class="composer-icon-btn" onclick="bukaCameraLiveChat()" title="CameraLive">&#128247;</button>
                        <button type="button" class="composer-icon-btn" onclick="document.getElementById('attachDrawer').classList.toggle('show')" title="Lampiran">&#128206;</button>
                    </div>

                    <div class="voice-rec-bar" id="voiceRecBar">
                        <button type="button" onclick="batalRekamSuara()" style="background:none; border:none; color:#ffffff; font-size:1.1rem; cursor:pointer;" title="Batal">&#128465;</button>
                        <span>&#127908; Merekam... <span id="timerVoiceNote">0:00</span></span>
                        <button type="button" onclick="kirimRekamanSuara()" style="background:#ffffff; color:#0284c7; border:none; border-radius:999px; padding:4px 12px; font-weight:800; cursor:pointer;">Kirim</button>
                    </div>

                    <button type="button" class="btn-send-circle" id="btnMicOrSend" onclick="aksiUtamaComposer()" title="Kirim / Voice Note">
                        &#127908;
                    </button>
                </div>
            @else
                <div style="margin:auto; text-align:center; padding:24px; color:#94a3b8;">
                    <div style="font-size:2.4rem; margin-bottom:8px;">&#128172;</div>
                    <h3 class="empty-chat-title">Pilih Siswa untuk Mulai Chat</h3>
                    <p style="font-size:0.84rem; margin-top:4px;">Klik salah satu nama siswa di panel kiri untuk membuka obrolan privat terenkripsi.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@if(!$lawanAktif)
<nav class="bottom-nav no-print">
    <a href="{{ route('absensi.index') }}" class="bottom-nav-item">
        <span class="nav-icon-pill">&#127968;</span>
        <span>Beranda</span>
    </a>
    <a href="{{ route('absensi.izin') }}" class="bottom-nav-item">
        <span class="nav-icon-pill">&#128221;</span>
        <span>Izin/Sakit</span>
    </a>
    <a href="{{ route('chat.index') }}" class="bottom-nav-item active">
        <span class="nav-icon-pill">&#128172;</span>
        <span>Chat</span>
    </a>
    @if(!$isAdmin)
        <a href="{{ url('/profil') }}" class="bottom-nav-item">
            <span class="nav-icon-pill">&#128100;</span>
            <span>Profil</span>
        </a>
    @endif
    <a href="{{ route('fitur.more') }}" class="bottom-nav-item">
        <span class="nav-icon-pill">&#9776;</span>
        <span>More</span>
    </a>
</nav>
@endif

<div class="modal-overlay" id="modalCamChat" onclick="if(event.target.id==='modalCamChat') tutupCameraLiveChat()">
    <div class="modal-box" style="text-align:center;">
        <div class="modal-header">
            <h3 style="font-size:1.02rem; font-weight:800;">&#128247; CameraLive Chat</h3>
            <button type="button" onclick="tutupCameraLiveChat()" style="background:none; border:none; font-size:1.5rem; color:#64748b; cursor:pointer;">&times;</button>
        </div>

        <div style="width:100%; aspect-ratio:4/3; background:#0f172a; border-radius:16px; overflow:hidden; margin-bottom:12px;">
            <video id="videoChatLive" autoplay playsinline muted style="width:100%; height:100%; object-fit:cover;"></video>
            <canvas id="canvasChatLive" style="display:none; width:100%; height:100%; object-fit:cover;"></canvas>
        </div>

        <input type="text" id="captionFotoChat" class="form-control" placeholder="Tambahkan keterangan foto (opsional)..." style="margin-bottom:12px;">

        <div id="btnCamChatCapture">
            <button type="button" class="btn btn-primary btn-block" style="border-radius:999px; padding:12px;" onclick="jepretFotoChat()">
                &#128248; Ambil Foto
            </button>
        </div>
        <div id="btnCamChatSend" style="display:none; gap:10px;">
            <button type="button" class="btn btn-outline" style="flex:1; border-radius:999px;" onclick="ulangiCamChat()">Ulangi</button>
            <button type="button" class="btn btn-success" style="flex:1; border-radius:999px;" onclick="kirimFotoCamChat()">Kirim Foto</button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="modalWallpaperChat" onclick="if(event.target.id==='modalWallpaperChat') tutupModalWallpaper()">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="font-size:1.02rem; font-weight:800;">&#127912; Wallpaper Chat Pribadi</h3>
            <button type="button" onclick="tutupModalWallpaper()" style="background:none; border:none; font-size:1.5rem; color:#64748b; cursor:pointer;">&times;</button>
        </div>
        <p style="font-size:0.78rem; color:#94a3b8;">
            Wallpaper ini bersifat <strong>privat</strong> hanya di layar Anda sendiri ({{ $isAdmin ? 'Siswa tidak dapat melihatnya' : 'Admin tidak dapat melihatnya' }}).
        </p>

        <div class="wp-grid">
            <div class="wp-choice" style="background:#eef2f6; color:#0f172a;" onclick="pilihWallpaperPreset('default')">Default</div>
            <div class="wp-choice wp-blue-sky" style="color:#1e3a8a;" onclick="pilihWallpaperPreset('blue-sky')">Sky Blue</div>
            <div class="wp-choice wp-mint-breeze" style="color:#065f46;" onclick="pilihWallpaperPreset('mint-breeze')">Mint</div>
            <div class="wp-choice wp-sunset-warm" style="color:#9a3412;" onclick="pilihWallpaperPreset('sunset-warm')">Sunset</div>
            <div class="wp-choice wp-dark-slate" style="color:#f8fafc;" onclick="pilihWallpaperPreset('dark-slate')">Midnight</div>
            <label class="wp-choice" style="background:#f8fafc; color:#0284c7; flex-direction:column;">
                <span>&#128247; Foto</span>
                <input type="file" accept="image/*" style="display:none;" onchange="unggahWallpaperFoto(this)">
            </label>
        </div>
    </div>
</div>

<div class="modal-overlay" id="modalEditPesan" onclick="if(event.target.id==='modalEditPesan') tutupModalEditPesan()">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="font-size:1.02rem; font-weight:800;">&#9998; Edit Pesan</h3>
            <button type="button" onclick="tutupModalEditPesan()" style="background:none; border:none; font-size:1.5rem; color:#64748b; cursor:pointer;">&times;</button>
        </div>
        <input type="hidden" id="editPesanId">
        <div class="form-group">
            <input type="text" id="editPesanTeks" class="form-control" maxlength="3000">
        </div>
        <button type="button" class="btn btn-primary btn-block" style="border-radius:999px; padding:12px;" onclick="simpanEditPesan()">
            Simpan Perubahan
        </button>
    </div>
</div>

<script>
    const LAWAN_ID = {{ $lawanAktif ? $lawanAktif->id : 'null' }};
    const CSRF_TOKEN = '{{ csrf_token() }}';
    let jumlahPesanTerakhir = 0;
    let status24Jam = {{ $user->chat_auto_delete_24h ? 'true' : 'false' }};
    let statusFilterAktif = 'all';

    window.addEventListener('click', (e) => {
        if (!e.target.closest('.dots-menu-wrap')) {
            document.getElementById('dotsChatMenu')?.classList.remove('show');
        }
    });

    const inputTeks = document.getElementById('inputPesanTeks');
    const btnUtama = document.getElementById('btnMicOrSend');
    if (inputTeks && btnUtama) {
        inputTeks.addEventListener('input', () => {
            btnUtama.innerHTML = inputTeks.value.trim().length > 0 ? '&#10148;' : '&#127908;';
        });
    }

    function aksiUtamaComposer() {
        if (inputTeks && inputTeks.value.trim().length > 0) {
            kirimPesanTeks();
        } else {
            mulaiRekamSuara();
        }
    }

    function setStatusFilterChat(btn, status) {
        statusFilterAktif = status;
        document.querySelectorAll('.filter-chip-chat').forEach(el => {
            el.style.background = '#f8fafc';
            el.style.color = '#334155';
        });
        btn.style.background = '#2563eb';
        btn.style.color = '#ffffff';
        filterKontakSiswa();
    }

    function filterKontakSiswa() {
        const q = (document.getElementById('cariKontakInput')?.value || '').toLowerCase();
        const kelasPilihan = (document.getElementById('filterKelasSelect')?.value || '').toLowerCase();

        document.querySelectorAll('#listKontakSiswa .contact-item').forEach(el => {
            const cocokNama = el.getAttribute('data-nama').includes(q);
            const cocokKelas = !kelasPilihan || el.getAttribute('data-kelas') === kelasPilihan;
            const isUnread = el.getAttribute('data-unread') === '1';
            const isReplied = el.getAttribute('data-replied') === '1';

            let cocokStatus = true;
            if (statusFilterAktif === 'unread') cocokStatus = isUnread;
            if (statusFilterAktif === 'replied') cocokStatus = isReplied;

            el.style.display = (cocokNama && cocokKelas && cocokStatus) ? 'flex' : 'none';
        });
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str || '';
        return div.innerHTML;
    }

    async function muatPesanRealTime(scrollBawah = false) {
        if (!LAWAN_ID) return;
        try {
            const res = await fetch(`/chat/pesan/${LAWAN_ID}`, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            if (!res.ok || !data.sukses) return;

            if (data.unread_map) {
                document.querySelectorAll('[id^="badgeUnread_"]').forEach(badge => {
                    const uid = badge.id.replace('badgeUnread_', '');
                    const cnt = data.unread_map[uid] || 0;
                    badge.textContent = cnt;
                    badge.style.display = cnt > 0 ? '' : 'none';
                });
            }

            const box = document.getElementById('chatMessagesBox');
            const sedangDiBawah = (box.scrollHeight - box.scrollTop - box.clientHeight) < 90;

            if (data.pesan.length === 0) {
                box.innerHTML = '<div style="margin:auto; background:rgba(255,255,255,0.85); color:#475569; padding:10px 16px; border-radius:14px; font-size:0.82rem; font-weight:600;">Belum ada pesan. Mulai percakapan terenkripsi sekarang!</div>';
                jumlahPesanTerakhir = 0;
                return;
            }

            let html = '';
            data.pesan.forEach(m => {
                const clsRow = m.is_mine ? 'mine' : 'other';
                const clsBub = m.is_mine ? 'bubble-mine' : 'bubble-other';
                let konten = '';

                if (m.tipe === 'text') {
                    konten = `<div>${escapeHtml(m.isi_pesan)}</div>`;
                } else if (m.tipe === 'voice') {
                    konten = `
                        <div style="display:flex; align-items:center; gap:8px;">
                            <span>&#127908;</span>
                            <audio controls preload="none" src="${m.media_url}" style="height:32px; max-width:210px;"></audio>
                        </div>
                        <div style="font-size:0.72rem; margin-top:3px; opacity:0.85;">Voice Note (${escapeHtml(m.durasi_audio || '0:05')})</div>
                    `;
                } else if (m.tipe === 'image') {
                    konten = `
                        <img src="${m.media_url}" alt="CameraLive" style="max-width:220px; border-radius:12px; display:block; margin-bottom:${m.isi_pesan ? '6px' : '0'};">
                        ${m.isi_pesan ? `<div>${escapeHtml(m.isi_pesan)}</div>` : ''}
                    `;
                } else if (m.tipe === 'location') {
                    const coords = escapeHtml(m.isi_pesan);
                    konten = `
                        <div style="font-weight:800; margin-bottom:4px;">&#128205; Lokasi Terkini</div>
                        <div style="font-size:0.78rem; opacity:0.9;">Koordinat: ${coords}</div>
                        <a href="https://maps.google.com/?q=${coords}" target="_blank" style="display:inline-block; margin-top:6px; background:rgba(255,255,255,0.22); color:inherit; padding:4px 10px; border-radius:8px; font-size:0.75rem; font-weight:700; text-decoration:none;">
                            Buka Peta Koordinat &rarr;
                        </a>
                    `;
                }

                const editedTag = m.is_edited ? '<span>(Diedit)</span>' : '';
                const tempTag = m.sementara ? '<span title="Pesan Sementara 24 Jam">&#9203;</span>' : '';
                const checkTag = m.is_mine ? (m.dibaca ? '&#10003;&#10003;' : '&#10003;') : '';

                let tombolAksi = '';
                if (m.is_mine) {
                    const btnEdit = m.tipe === 'text'
                        ? `<button type="button" onclick="bukaModalEditPesan(${m.id}, '${encodeURIComponent(m.isi_pesan || '')}')">Edit</button>`
                        : '';
                    tombolAksi = `
                        <div class="msg-actions">
                            ${btnEdit}
                            <button type="button" onclick="hapusPesanChat(${m.id})">Hapus</button>
                        </div>
                    `;
                }

                html += `
                    <div class="msg-row ${clsRow}">
                        <div class="bubble ${clsBub}">
                            ${konten}
                            <div class="bubble-meta">
                                ${tempTag} ${editedTag} <span>${m.waktu}</span> <span>${checkTag}</span>
                            </div>
                        </div>
                        ${tombolAksi}
                    </div>
                `;
            });

            box.innerHTML = html;

            if (scrollBawah || sedangDiBawah || data.pesan.length > jumlahPesanTerakhir) {
                box.scrollTop = box.scrollHeight;
            }
            jumlahPesanTerakhir = data.pesan.length;
        } catch (_) {}
    }

    async function kirimPesanTeks() {
        const teks = inputTeks.value.trim();
        if (!teks || !LAWAN_ID) return;
        inputTeks.value = '';
        btnUtama.innerHTML = '&#127908;';

        await fetch("{{ route('chat.kirim') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({
                penerima_id: LAWAN_ID,
                tipe: 'text',
                isi_pesan: teks
            })
        });
        muatPesanRealTime(true);
    }

    let mediaRecorder = null;
    let audioChunks = [];
    let timerInterval = null;
    let detikRekam = 0;

    async function mulaiRekamSuara() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            alert('Mikrofon memerlukan akses HTTPS/localhost atau browser yang mendukung.');
            return;
        }
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            audioChunks = [];
            detikRekam = 0;
            mediaRecorder = new MediaRecorder(stream);

            mediaRecorder.ondataavailable = (e) => {
                if (e.data.size > 0) audioChunks.push(e.data);
            };

            mediaRecorder.start();
            document.getElementById('textComposerWrap').style.display = 'none';
            document.getElementById('btnMicOrSend').style.display = 'none';
            document.getElementById('voiceRecBar').classList.add('show');

            timerInterval = setInterval(() => {
                detikRekam++;
                const m = Math.floor(detikRekam / 60);
                const s = String(detikRekam % 60).padStart(2, '0');
                document.getElementById('timerVoiceNote').textContent = `${m}:${s}`;
            }, 1000);
        } catch (_) {
            alert('Izin mikrofon ditolak atau tidak tersedia.');
        }
    }

    function tutupBarVoice() {
        clearInterval(timerInterval);
        document.getElementById('voiceRecBar').classList.remove('show');
        document.getElementById('textComposerWrap').style.display = 'flex';
        document.getElementById('btnMicOrSend').style.display = 'flex';
        document.getElementById('timerVoiceNote').textContent = '0:00';
    }

    function batalRekamSuara() {
        if (mediaRecorder) {
            mediaRecorder.onstop = null;
            mediaRecorder.stream.getTracks().forEach(t => t.stop());
            mediaRecorder.stop();
        }
        tutupBarVoice();
    }

    function kirimRekamanSuara() {
        if (!mediaRecorder) return;
        const durasiStr = document.getElementById('timerVoiceNote').textContent;

        mediaRecorder.onstop = async () => {
            const blob = new Blob(audioChunks, { type: 'audio/webm' });
            const fd = new FormData();
            fd.append('penerima_id', LAWAN_ID);
            fd.append('tipe', 'voice');
            fd.append('durasi_audio', durasiStr);
            fd.append('file_audio', blob, 'voicenote.webm');

            await fetch("{{ route('chat.kirim') }}", {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
                body: fd
            });
            muatPesanRealTime(true);
        };

        mediaRecorder.stream.getTracks().forEach(t => t.stop());
        mediaRecorder.stop();
        tutupBarVoice();
    }

    let streamCamChat = null;
    let fotoChatBase64 = '';

    async function bukaCameraLiveChat() {
        document.getElementById('attachDrawer').classList.remove('show');
        document.getElementById('modalCamChat').classList.add('show');
        const video = document.getElementById('videoChatLive');
        const canvas = document.getElementById('canvasChatLive');
        video.style.display = 'block';
        canvas.style.display = 'none';
        document.getElementById('btnCamChatCapture').style.display = 'block';
        document.getElementById('btnCamChatSend').style.display = 'none';

        try {
            streamCamChat = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'environment' },
                audio: false
            });
            video.srcObject = streamCamChat;
        } catch (_) {
            alert('Kamera tidak dapat diakses. Pastikan memakai HTTPS/localhost.');
            tutupCameraLiveChat();
        }
    }

    function tutupCameraLiveChat() {
        if (streamCamChat) {
            streamCamChat.getTracks().forEach(t => t.stop());
            streamCamChat = null;
        }
        document.getElementById('modalCamChat').classList.remove('show');
    }

    function jepretFotoChat() {
        const video = document.getElementById('videoChatLive');
        const canvas = document.getElementById('canvasChatLive');
        if (!video.videoWidth) return;
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        fotoChatBase64 = canvas.toDataURL('image/jpeg', 0.82);

        video.style.display = 'none';
        canvas.style.display = 'block';
        document.getElementById('btnCamChatCapture').style.display = 'none';
        document.getElementById('btnCamChatSend').style.display = 'flex';
    }

    function ulangiCamChat() {
        document.getElementById('videoChatLive').style.display = 'block';
        document.getElementById('canvasChatLive').style.display = 'none';
        document.getElementById('btnCamChatCapture').style.display = 'block';
        document.getElementById('btnCamChatSend').style.display = 'none';
    }

    async function kirimFotoCamChat() {
        const caption = document.getElementById('captionFotoChat').value.trim();
        await fetch("{{ route('chat.kirim') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({
                penerima_id: LAWAN_ID,
                tipe: 'image',
                foto_base64: fotoChatBase64,
                caption: caption
            })
        });
        document.getElementById('captionFotoChat').value = '';
        tutupCameraLiveChat();
        muatPesanRealTime(true);
    }

    function kirimLokasiMapsChat() {
        document.getElementById('attachDrawer').classList.remove('show');
        if (!navigator.geolocation) {
            alert('GPS tidak didukung di perangkat ini.');
            return;
        }
        navigator.geolocation.getCurrentPosition(
            async (pos) => {
                await fetch("{{ route('chat.kirim') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        penerima_id: LAWAN_ID,
                        tipe: 'location',
                        latitude: pos.coords.latitude,
                        longitude: pos.coords.longitude
                    })
                });
                muatPesanRealTime(true);
            },
            () => alert('Gagal mendapatkan titik lokasi GPS.')
        );
    }

    function bukaModalEditPesan(id, encodedTeks) {
        document.getElementById('editPesanId').value = id;
        document.getElementById('editPesanTeks').value = decodeURIComponent(encodedTeks);
        document.getElementById('modalEditPesan').classList.add('show');
    }
    function tutupModalEditPesan() {
        document.getElementById('modalEditPesan').classList.remove('show');
    }

    async function simpanEditPesan() {
        const id = document.getElementById('editPesanId').value;
        const teks = document.getElementById('editPesanTeks').value.trim();
        if (!teks) return;

        await fetch(`/chat/edit/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({ isi_pesan: teks })
        });
        tutupModalEditPesan();
        muatPesanRealTime(false);
    }

    async function hapusPesanChat(id) {
        if (!confirm('Hapus pesan ini secara permanen?')) return;
        await fetch(`/chat/hapus/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }
        });
        muatPesanRealTime(false);
    }

    async function togglePesanSementara24Jam() {
        document.getElementById('dotsChatMenu').classList.remove('show');
        status24Jam = !status24Jam;

        const res = await fetch("{{ route('chat.pengaturan') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({ chat_auto_delete_24h: status24Jam })
        });
        if (res.ok) {
            document.getElementById('lblStatus24h').textContent = status24Jam ? 'ON' : 'OFF';
            document.getElementById('banner24Jam').style.display = status24Jam ? 'block' : 'none';
        }
    }

    function bukaModalWallpaper() {
        document.getElementById('dotsChatMenu').classList.remove('show');
        document.getElementById('modalWallpaperChat').classList.add('show');
    }
    function tutupModalWallpaper() {
        document.getElementById('modalWallpaperChat').classList.remove('show');
    }

    async function pilihWallpaperPreset(preset) {
        const res = await fetch("{{ route('chat.pengaturan') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({ wallpaper_preset: preset })
        });
        if (res.ok) {
            const box = document.getElementById('chatMessagesBox');
            box.style.backgroundImage = '';
            box.className = 'chat-messages-area' + (preset !== 'default' ? ' wp-' + preset : '');
            tutupModalWallpaper();
        }
    }

    async function unggahWallpaperFoto(input) {
        if (!input.files || !input.files[0]) return;
        const fd = new FormData();
        fd.append('wallpaper_file', input.files[0]);

        const res = await fetch("{{ route('chat.pengaturan') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
            body: fd
        });
        const data = await res.json();
        if (res.ok && data.wallpaper_url) {
            const box = document.getElementById('chatMessagesBox');
            box.className = 'chat-messages-area';
            box.style.backgroundImage = `url('${data.wallpaper_url}')`;
            tutupModalWallpaper();
        }
    }

    if (LAWAN_ID) {
        muatPesanRealTime(true);
        setInterval(() => muatPesanRealTime(false), 2500);
    }
</script>
</body>
</html>