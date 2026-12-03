<!DOCTYPE html>
<html lang="{{ $user->bahasa ?? 'id' }}" class="{{ $user->dark_mode ? 'dark-theme' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Security - Sekolah Absenku</title>
    <link rel="stylesheet" href="{{ asset('css/absensi.css') }}?v={{ time() }}">
    <style>
        html.dark-theme body { background-color: #0b1120; color: #f1f5f9; }
        html.dark-theme .sec-card,
        html.dark-theme .modal-box,
        html.dark-theme .dots-dropdown {
            background-color: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }
        html.dark-theme .sec-row { border-color: #334155 !important; }
        html.dark-theme .sec-sub { color: #94a3b8 !important; }
        html.dark-theme .form-control {
            background-color: #0f172a !important;
            color: #f8fafc !important;
            border-color: #475569 !important;
        }

        .sec-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: calc(16px + env(safe-area-inset-top, 0px)) 16px 14px;
            max-width: 560px;
            margin: 0 auto;
        }
        .circle-nav-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #0f172a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.05);
        }
        html.dark-theme .circle-nav-btn {
            background: #1e293b;
            border-color: #334155;
            color: #f8fafc;
        }

        .sec-container {
            max-width: 560px;
            margin: 6px auto 100px;
            padding: 0 16px;
        }
        .sec-card {
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            padding: 8px 18px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        }
        .sec-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 2px;
            border-bottom: 1px solid #f1f5f9;
        }
        .sec-row:last-child { border-bottom: none; }
        .sec-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }
        .sec-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: #eff6ff;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        .sec-title { font-size: 0.94rem; font-weight: 700; display: block; }
        .sec-sub { font-size: 0.75rem; color: #64748b; display: block; margin-top: 2px; }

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

        .btn-change-pin {
            width: 100%;
            margin-top: 22px;
            padding: 14px;
            border-radius: 16px;
            border: none;
            font-size: 0.94rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #bae6fd;
            color: #0369a1;
        }
        .btn-change-pin.aktif {
            background: #0ea5e9;
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(14, 165, 233, 0.32);
        }

        /* Pin Keypad */
        .pin-input-box {
            text-align: center;
            font-size: 1.5rem;
            letter-spacing: 10px;
            font-weight: 800;
        }

        .dots-menu-wrap { position: relative; }
        .dots-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 46px;
            width: 205px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.2);
            z-index: 2800;
            overflow: hidden;
        }
        .dots-dropdown.show { display: block; }
        .dots-dropdown button {
            width: 100%;
            text-align: left;
            padding: 13px 15px;
            background: transparent;
            border: none;
            font-size: 0.85rem;
            font-weight: 700;
            color: inherit;
            cursor: pointer;
        }
    </style>
</head>
<body>

@php
    $securityMaster = ($user->pin_aktif || $user->fingerprint_aktif);
@endphp

<div class="sec-topbar">
    <a href="{{ route('fitur.more') }}" class="circle-nav-btn" title="Kembali">&larr;</a>
    <h1 style="font-size:1.08rem; font-weight:800;">Security</h1>
    <div class="dots-menu-wrap">
        <button type="button" class="circle-nav-btn" onclick="document.getElementById('dotsSec').classList.toggle('show')">&#8943;</button>
        <div class="dots-dropdown" id="dotsSec">
            <button type="button" onclick="bukaUjiKunciLayar()">&#128272; Uji Layar Kunci Sekarang</button>
        </div>
    </div>
</div>

<div class="sec-container">
    <div id="alertSecurity" style="display:none; padding:11px 14px; border-radius:14px; font-size:0.83rem; font-weight:700; margin-bottom:14px;"></div>

    <div class="sec-card">
        <div class="sec-row">
            <div class="sec-left">
                <div class="sec-icon">&#128737;</div>
                <div>
                    <span class="sec-title">Security</span>
                    <span class="sec-sub">Aktifkan proteksi keamanan akun</span>
                </div>
            </div>
            <label class="ios-switch">
                <input type="checkbox" id="swMasterSecurity" {{ $securityMaster ? 'checked' : '' }} onchange="toggleMasterSecurity(this.checked)">
                <span class="ios-slider"></span>
            </label>
        </div>

        <div class="sec-row">
            <div class="sec-left">
                <div class="sec-icon" style="background:#ede9fe; color:#6d28d9;">&#128290;</div>
                <div>
                    <span class="sec-title">PIN Security</span>
                    <span class="sec-sub">Kunci 6-digit angka pribadi</span>
                </div>
            </div>
            <label class="ios-switch">
                <input type="checkbox" id="swPinSecurity" {{ $user->pin_aktif ? 'checked' : '' }} onchange="togglePinSecurity(this.checked)">
                <span class="ios-slider"></span>
            </label>
        </div>

        <div class="sec-row">
            <div class="sec-left">
                <div class="sec-icon" style="background:#dcfce7; color:#15803d;">&#128400;</div>
                <div>
                    <span class="sec-title">Fingerprint Security</span>
                    <span class="sec-sub" id="subFingerprint">Sidik jari sensor Android / iOS</span>
                </div>
            </div>
            <label class="ios-switch">
                <input type="checkbox" id="swFingerprint" {{ $user->fingerprint_aktif ? 'checked' : '' }} onchange="toggleFingerprintSecurity(this.checked)">
                <span class="ios-slider"></span>
            </label>
        </div>
    </div>

    <button type="button" id="btnChangePin" class="btn-change-pin {{ $user->pin_aktif ? 'aktif' : '' }}" onclick="bukaModalAturPin()">
        &#9998; Change PIN
    </button>

    <div style="margin-top:14px; text-align:center; font-size:0.76rem; color:#64748b; line-height:1.5;">
        Catatan: Sensor Sidik Jari memerlukan koneksi aman (HTTPS/localhost). Jika membuka lewat IP Wi-Fi biasa, gunakan <strong>PIN Security</strong> yang selalu aktif.
    </div>
</div>

<div class="modal-overlay" id="modalAturPin" onclick="if(event.target.id==='modalAturPin') tutupModalAturPin()">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="font-size:1.05rem; font-weight:800;">Atur PIN Keamanan (6 Digit)</h3>
            <button type="button" onclick="tutupModalAturPin()" style="background:none; border:none; font-size:1.5rem; color:#64748b; cursor:pointer;">&times;</button>
        </div>

        <div id="errModalPin" style="display:none; background:#fee2e2; color:#dc2626; padding:10px 12px; border-radius:12px; font-size:0.82rem; font-weight:700; margin-bottom:12px;"></div>

        <form onsubmit="simpanPinBaru(event)">
            <div class="form-group">
                <label>Masukkan PIN Baru (6 Angka)</label>
                <input type="password" id="inputPinBaru" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" class="form-control pin-input-box" placeholder="••••••" required>
            </div>
            <div class="form-group">
                <label>Ulangi PIN Baru</label>
                <input type="password" id="inputPinKonfirmasi" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" class="form-control pin-input-box" placeholder="••••••" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block" style="border-radius:999px; padding:13px; background:#0ea5e9;">
                Simpan PIN Keamanan
            </button>
        </form>
    </div>
</div>

<div class="modal-overlay" id="modalUjiKunci" style="z-index:4500; align-items:center; padding:18px;">
    <div class="modal-box" style="max-width:380px; border-radius:26px; text-align:center; padding:26px 20px;">
        <div style="width:60px; height:60px; border-radius:50%; background:#eff6ff; color:#1d4ed8; display:inline-flex; align-items:center; justify-content:center; font-size:1.7rem; margin-bottom:10px;">
            &#128274;
        </div>
        <h3 style="font-size:1.15rem; font-weight:800;">Akun Terkunci</h3>
        <p style="font-size:0.82rem; color:#64748b; margin:4px 0 14px;">Masukkan PIN 6-Digit atau gunakan Sidik Jari untuk membuka</p>

        <div id="msgUjiKunci" style="display:none; font-size:0.8rem; font-weight:700; margin-bottom:10px;"></div>

        <input type="password" id="pinVerifikasiInput" inputmode="numeric" maxlength="6" class="form-control pin-input-box" placeholder="••••••" style="margin-bottom:12px;">

        <button type="button" class="btn btn-primary btn-block" style="border-radius:999px; padding:12px; margin-bottom:8px;" onclick="verifikasiPinKunci()">
            Buka dengan PIN
        </button>

        <button type="button" class="btn btn-outline btn-block" style="border-radius:999px; padding:11px;" onclick="verifikasiSidikJariPerangkat()">
            &#128400; Pindai Sidik Jari
        </button>

        <button type="button" onclick="document.getElementById('modalUjiKunci').classList.remove('show')" style="background:none; border:none; color:#94a3b8; font-size:0.78rem; margin-top:12px; cursor:pointer;">
            Tutup Pratinjau Kunci
        </button>
    </div>
</div>

<script>
    function tampilAlertSec(pesan, sukses = true) {
        const box = document.getElementById('alertSecurity');
        box.style.display = 'block';
        box.style.background = sukses ? '#dcfce7' : '#fee2e2';
        box.style.color = sukses ? '#15803d' : '#dc2626';
        box.textContent = pesan;
        setTimeout(() => box.style.display = 'none', 4000);
    }

    function perbaruiStatusMaster() {
        const pinOn = document.getElementById('swPinSecurity').checked;
        const fpOn = document.getElementById('swFingerprint').checked;
        document.getElementById('swMasterSecurity').checked = (pinOn || fpOn);
        const btnPin = document.getElementById('btnChangePin');
        if (pinOn) btnPin.classList.add('aktif');
        else btnPin.classList.remove('aktif');
    }

    function bukaModalAturPin() {
        document.getElementById('errModalPin').style.display = 'none';
        document.getElementById('inputPinBaru').value = '';
        document.getElementById('inputPinKonfirmasi').value = '';
        document.getElementById('modalAturPin').classList.add('show');
    }
    function tutupModalAturPin() {
        document.getElementById('modalAturPin').classList.remove('show');
    }

    async function toggleMasterSecurity(aktif) {
        if (aktif) {
            if (!document.getElementById('swPinSecurity').checked && !document.getElementById('swFingerprint').checked) {
                document.getElementById('swMasterSecurity').checked = false;
                bukaModalAturPin();
            }
        } else {
            await togglePinSecurity(false);
            await toggleFingerprintSecurity(false);
            document.getElementById('swPinSecurity').checked = false;
            document.getElementById('swFingerprint').checked = false;
            perbaruiStatusMaster();
        }
    }

    async function togglePinSecurity(aktif) {
        try {
            const res = await fetch("{{ route('fitur.security.pin') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ aksi: 'toggle', pin_aktif: aktif })
            });
            const data = await res.json();
            if (!res.ok && data.butuh_setup) {
                document.getElementById('swPinSecurity').checked = false;
                bukaModalAturPin();
                return;
            }
            perbaruiStatusMaster();
            tampilAlertSec(data.pesan || 'Status PIN diperbarui.', true);
        } catch (_) {
            tampilAlertSec('Gagal menghubungi server.', false);
        }
    }

    async function simpanPinBaru(e) {
        e.preventDefault();
        const pin1 = document.getElementById('inputPinBaru').value;
        const pin2 = document.getElementById('inputPinKonfirmasi').value;
        const errBox = document.getElementById('errModalPin');

        if (pin1 !== pin2 || pin1.length !== 6) {
            errBox.style.display = 'block';
            errBox.textContent = 'PIN harus 6 digit angka dan konfirmasi harus sama.';
            return;
        }

        try {
            const res = await fetch("{{ route('fitur.security.pin') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ pin_baru: pin1, pin_baru_confirmation: pin2 })
            });
            const data = await res.json();
            if (res.ok && data.sukses) {
                document.getElementById('swPinSecurity').checked = true;
                perbaruiStatusMaster();
                tutupModalAturPin();
                tampilAlertSec(data.pesan, true);
            } else {
                errBox.style.display = 'block';
                errBox.textContent = data.message || 'Gagal menyimpan PIN.';
            }
        } catch (_) {
            errBox.style.display = 'block';
            errBox.textContent = 'Koneksi ke server gagal.';
        }
    }

    async function toggleFingerprintSecurity(aktif) {
        let credId = '';
        if (aktif) {
            if (!window.PublicKeyCredential || !window.isSecureContext) {
                document.getElementById('swFingerprint').checked = false;
                perbaruiStatusMaster();
                tampilAlertSec('Sidik jari memerlukan akses HTTPS/localhost. Gunakan PIN Security untuk Wi-Fi lokal HTTP.', false);
                return;
            }
            try {
                const challenge = new Uint8Array(32);
                window.crypto.getRandomValues(challenge);
                const userId = new TextEncoder().encode("siswa_{{ $user->id }}");

                const cred = await navigator.credentials.create({
                    publicKey: {
                        challenge: challenge,
                        rp: { name: "Sekolah Absenku" },
                        user: { id: userId, name: "{{ $user->email }}", displayName: "{{ $user->name }}" },
                        pubKeyCredParams: [{ type: "public-key", alg: -7 }],
                        authenticatorSelection: { authenticatorAttachment: "platform", userVerification: "required" },
                        timeout: 30000
                    }
                });
                credId = cred.id;
            } catch (err) {
                document.getElementById('swFingerprint').checked = false;
                perbaruiStatusMaster();
                tampilAlertSec('Pendaftaran sidik jari dibatalkan atau perangkat tidak mendukung.', false);
                return;
            }
        }

        try {
            const res = await fetch("{{ route('fitur.security.fingerprint') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ fingerprint_aktif: aktif, credential_id: credId })
            });
            const data = await res.json();
            perbaruiStatusMaster();
            tampilAlertSec(data.pesan, true);
        } catch (_) {}
    }

    function bukaUjiKunciLayar() {
        document.getElementById('dotsSec').classList.remove('show');
        document.getElementById('msgUjiKunci').style.display = 'none';
        document.getElementById('pinVerifikasiInput').value = '';
        document.getElementById('modalUjiKunci').classList.add('show');
    }

    async function verifikasiPinKunci() {
        const pin = document.getElementById('pinVerifikasiInput').value;
        const msg = document.getElementById('msgUjiKunci');
        try {
            const res = await fetch("{{ route('fitur.security.verifikasi') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ pin: pin })
            });
            const data = await res.json();
            msg.style.display = 'block';
            if (res.ok && data.sukses) {
                msg.style.color = '#15803d';
                msg.textContent = '✓ PIN Benar! Akses terbuka.';
                setTimeout(() => document.getElementById('modalUjiKunci').classList.remove('show'), 900);
            } else {
                msg.style.color = '#dc2626';
                msg.textContent = data.message || 'PIN salah.';
            }
        } catch (_) {}
    }

    async function verifikasiSidikJariPerangkat() {
        const msg = document.getElementById('msgUjiKunci');
        if (!window.PublicKeyCredential || !window.isSecureContext) {
            msg.style.display = 'block';
            msg.style.color = '#dc2626';
            msg.textContent = 'Sidik jari hanya aktif pada HTTPS/localhost.';
            return;
        }
        try {
            const challenge = new Uint8Array(32);
            window.crypto.getRandomValues(challenge);
            await navigator.credentials.get({
                publicKey: { challenge: challenge, userVerification: "required", timeout: 30000 }
            });
            msg.style.display = 'block';
            msg.style.color = '#15803d';
            msg.textContent = '✓ Sidik jari terverifikasi!';
            setTimeout(() => document.getElementById('modalUjiKunci').classList.remove('show'), 900);
        } catch (_) {
            msg.style.display = 'block';
            msg.style.color = '#dc2626';
            msg.textContent = 'Pemindaian sidik jari dibatalkan.';
        }
    }
</script>
</body>
</html>