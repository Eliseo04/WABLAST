@extends('layout.Index')

@section('content')
<title>WABLAST | Pengaturan</title>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
    :root {
        --wa-green: #25D366;
        --wa-green-dark: #128C7E;
        --wa-green-light: #E9FBF0;
    }

    .settings-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    }

    .settings-card .card-header {
        background-color: #fff;
        border-bottom: 1px solid #f0f0f0;
        border-radius: 16px 16px 0 0 !important;
        padding: 1.1rem 1.5rem;
    }

    .settings-card .card-body {
        padding: 1.5rem;
    }

    .icon-box {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--wa-green-light);
        color: var(--wa-green-dark);
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .wa-status-connected {
        background-color: #E9FBF0;
        color: #128C7E;
        font-weight: 600;
        font-size: 0.8rem;
        padding: 0.35rem 0.75rem;
        border-radius: 30px;
        white-space: nowrap;
    }

    .wa-status-connected .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #25D366;
        display: inline-block;
        margin-right: 6px;
        animation: pulse 1.5s infinite;
    }

    .wa-status-disconnected {
        background-color: #FDECEC;
        color: #D9534F;
        font-weight: 600;
        font-size: 0.8rem;
        padding: 0.35rem 0.75rem;
        border-radius: 30px;
        white-space: nowrap;
    }

    .wa-status-disconnected .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #D9534F;
        display: inline-block;
        margin-right: 6px;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.5); }
        70% { box-shadow: 0 0 0 6px rgba(37, 211, 102, 0); }
        100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.65rem 0;
        border-bottom: 1px dashed #eee;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #8a8a8a;
        font-size: 0.85rem;
    }

    .info-value {
        font-weight: 600;
        color: #333;
        font-size: 0.9rem;
        text-align: right;
    }

    .btn-wa {
        background-color: var(--wa-green);
        border-color: var(--wa-green);
        color: #fff;
        font-weight: 600;
        border-radius: 10px;
    }

    .btn-wa:hover {
        background-color: var(--wa-green-dark);
        border-color: var(--wa-green-dark);
        color: #fff;
    }

    .qr-box {
        border: 2px dashed #d8d8d8;
        border-radius: 16px;
        padding: 2rem 1.5rem;
        text-align: center;
        background-color: #fafafa;
    }

    .qr-box img {
        border-radius: 10px;
        background: #fff;
        padding: 10px;
        border: 1px solid #eee;
    }

    .success-box {
        text-align: center;
        padding: 2rem 1.5rem;
    }

    .success-circle {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background-color: var(--wa-green-light);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem auto;
    }

    .success-circle i {
        font-size: 2.75rem;
        color: var(--wa-green);
    }

    .icon-action-btn {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        border: 1px solid #eee;
        background-color: #fff;
        color: #555;
        font-size: 1.05rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .icon-action-btn:hover {
        border-color: var(--wa-green);
        background-color: var(--wa-green-light);
        color: var(--wa-green-dark);
    }

    .icon-action-btn.danger:hover {
        border-color: #D9534F;
        background-color: #FDECEC;
        color: #D9534F;
    }
</style>

<div class="container-fluid py-3">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Pengaturan</h4>
        <p class="text-muted mb-0" style="font-size:0.9rem;">Kelola koneksi WhatsApp Business Anda di sini.</p>
    </div>

    {{-- Dummy variable, ganti dengan status asli dari controller --}}
    @php $whatsappConnected = true; @endphp

    {{-- ================= SECTION 1: STATUS KONEKSI WHATSAPP ================= --}}
    <div class="card settings-card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-box">
                    <i class="bi bi-whatsapp"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold">Status Koneksi WhatsApp</h6>
                    <small class="text-muted">Informasi perangkat WhatsApp yang terhubung</small>
                </div>
            </div>

            @if ($whatsappConnected)
                <span class="wa-status-connected"><span class="dot"></span>Connected</span>
            @else
                <span class="wa-status-disconnected"><span class="dot"></span>Disconnected</span>
            @endif
        </div>

        <div class="card-body">
            @if ($whatsappConnected)
                {{-- ======= STATE: CONNECTED ======= --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label"><i class="bi bi-telephone me-1"></i> Nomor WhatsApp</span>
                            <span class="info-value">{{ $waNumber ?? '+62 812-3456-7890' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label"><i class="bi bi-shop me-1"></i> Nama WhatsApp Business</span>
                            <span class="info-value">{{ $waBusinessName ?? 'Toko Maju Jaya' }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label"><i class="bi bi-phone me-1"></i> Device Name</span>
                            <span class="info-value">{{ $waDeviceName ?? 'Samsung Galaxy A54' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label"><i class="bi bi-clock-history me-1"></i> Last Connected</span>
                            <span class="info-value">{{ $waLastConnected ?? '18 Juli 2026, 09:42 WIB' }}</span>
                        </div>
                    </div>
                </div>
            @else
                {{-- ======= STATE: DISCONNECTED ======= --}}
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-box" style="background-color:#FDECEC; color:#D9534F;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div>
                        <p class="mb-0 fw-semibold" style="font-size:0.9rem;">Perangkat belum terhubung.</p>
                        <p class="mb-0 text-muted" style="font-size:0.82rem;">Silakan scan QR pada bagian di bawah untuk menghubungkan WhatsApp.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- ================= SECTION 2: SCAN QR & MANAJEMEN DEVICE ================= --}}
    <div class="card settings-card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-box">
                    <i class="bi bi-qr-code-scan"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold">Scan QR WhatsApp</h6>
                    <small class="text-muted">Hubungkan perangkat menggunakan WhatsApp Business</small>
                </div>
            </div>

            {{-- ======= MANAJEMEN DEVICE: ICON ACTIONS ======= --}}
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="icon-action-btn" id="btnScanUlang"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Scan Ulang QR">
                    <i class="bi bi-qr-code-scan"></i>
                </button>
                <button type="button" class="icon-action-btn" id="btnRefreshStatus"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh Status">
                    <i class="bi bi-arrow-repeat"></i>
                </button>
                <button type="button" class="icon-action-btn danger" id="btnDisconnectDevice"
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Disconnect Device">
                    <i class="bi bi-power"></i>
                </button>
            </div>
        </div>

        <div class="card-body">
            @if (!$whatsappConnected)
                {{-- ======= STATE: DISCONNECTED -> TAMPILKAN QR ======= --}}
                <div class="qr-box">
                    {{-- Dummy QR, ganti dengan QR base64 dari backend --}}
                    <img id="qrImage"
                         src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=dummy-qr-wablast"
                         alt="QR WhatsApp" width="220" height="220">

                    <p class="text-muted mt-3 mb-3" style="font-size:0.85rem;">
                        Silakan scan QR menggunakan WhatsApp Business agar perangkat terhubung.
                    </p>

                    <button type="button" class="btn btn-wa px-4" id="btnRefreshQr">
                        <i class="bi bi-arrow-clockwise me-2"></i> Refresh QR
                    </button>
                </div>
            @else
                {{-- ======= STATE: CONNECTED -> SEMBUNYIKAN QR, TAMPILKAN ILUSTRASI SUKSES ======= --}}
                <div class="success-box">
                    <div class="success-circle">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Perangkat berhasil terhubung.</h6>
                    <p class="text-muted mb-0" style="font-size:0.85rem;">
                        WhatsApp Business Anda sudah aktif dan siap digunakan untuk mengirim broadcast.
                    </p>
                </div>
            @endif
        </div>
    </div>

</div>

<script>
    // Aktifkan tooltip Bootstrap untuk icon action button
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        new bootstrap.Tooltip(el);
    });

    // Dummy handler: Refresh QR
    document.getElementById('btnRefreshQr')?.addEventListener('click', function () {
        // TODO: panggil endpoint generate QR baru dari backend, lalu update src #qrImage
        console.log('Refreshing QR code...');
    });

    // Dummy handler: Scan Ulang QR
    document.getElementById('btnScanUlang')?.addEventListener('click', function () {
        // TODO: panggil endpoint untuk memutus device lama lalu generate QR baru
        console.log('Memulai scan ulang QR...');
    });

    // Dummy handler: Refresh Status
    document.getElementById('btnRefreshStatus')?.addEventListener('click', function () {
        // TODO: panggil endpoint cek status koneksi WhatsApp via AJAX
        console.log('Refreshing connection status...');
    });

    // Dummy handler: Disconnect Device
    document.getElementById('btnDisconnectDevice')?.addEventListener('click', function () {
        if (confirm('Apakah Anda yakin ingin memutuskan koneksi perangkat WhatsApp ini?')) {
            // TODO: panggil endpoint logout/disconnect device
            console.log('Disconnecting device...');
        }
    });
</script>

@endsection