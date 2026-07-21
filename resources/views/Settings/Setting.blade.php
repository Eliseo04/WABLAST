@extends('layout.Index')

@section('content')
<title>WAZAP | Pengaturan</title>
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

    .btn-wa:disabled {
        opacity: 0.65;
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

    .icon-action-btn:disabled {
        opacity: 0.5;
        pointer-events: none;
    }
</style>

<div class="container-fluid py-3">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Pengaturan</h4>
        <p class="text-muted mb-0" style="font-size:0.9rem;">Kelola koneksi WhatsApp Business Anda di sini.</p>
    </div>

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

            <span id="statusBadgeConnected" class="wa-status-connected {{ $whatsappConnected ? '' : 'd-none' }}">
                <span class="dot"></span>Connected
            </span>
            <span id="statusBadgeDisconnected" class="wa-status-disconnected {{ $whatsappConnected ? 'd-none' : '' }}">
                <span class="dot"></span>Disconnected
            </span>
        </div>

        <div class="card-body">
            {{-- ======= STATE: CONNECTED ======= --}}
            <div id="connectedInfoBlock" class="row {{ $whatsappConnected ? '' : 'd-none' }}">
                <div class="col-md-6">
                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-telephone me-1"></i> Nomor WhatsApp</span>
                        <span class="info-value" id="infoWaNumber">{{ $waNumber ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-shop me-1"></i> Nama WhatsApp Business</span>
                        <span class="info-value" id="infoWaBusinessName">{{ $waBusinessName ?? '-' }}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-phone me-1"></i> Device Name</span>
                        <span class="info-value" id="infoWaDeviceName">{{ $waDeviceName ?? '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-clock-history me-1"></i> Last Connected</span>
                        <span class="info-value" id="infoWaLastConnected">{{ $waLastConnected ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- ======= STATE: DISCONNECTED ======= --}}
            <div id="disconnectedInfoBlock" class="d-flex align-items-center gap-3 {{ $whatsappConnected ? 'd-none' : '' }}">
                <div class="icon-box" style="background-color:#FDECEC; color:#D9534F;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <p class="mb-0 fw-semibold" style="font-size:0.9rem;">Perangkat belum terhubung.</p>
                    <p class="mb-0 text-muted" style="font-size:0.82rem;">Silakan scan QR pada bagian di bawah untuk menghubungkan WhatsApp.</p>
                </div>
            </div>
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
            {{-- ======= STATE: DISCONNECTED -> TAMPILKAN QR ======= --}}
            <div id="qrBlock" class="qr-box {{ $whatsappConnected ? 'd-none' : '' }}">
                <img id="qrImage"
     src=""
     alt="QR WhatsApp" width="220" height="220" class="d-none">

                <p id="qrEmptyText" class="text-muted mb-0" style="font-size:0.85rem;">
                    Klik tombol di bawah untuk menampilkan QR.
                </p>

                <p class="text-muted mt-3 mb-3" style="font-size:0.85rem;">
                    Silakan scan QR menggunakan WhatsApp Business agar perangkat terhubung.
                </p>

                <button type="button" class="btn btn-wa px-4" id="btnRefreshQr">
                    <i class="bi bi-arrow-clockwise me-2"></i> <span id="btnRefreshQrText">Tampilkan / Refresh QR</span>
                </button>
            </div>

            {{-- ======= STATE: CONNECTED -> SEMBUNYIKAN QR, TAMPILKAN ILUSTRASI SUKSES ======= --}}
            <div id="successBlock" class="success-box {{ $whatsappConnected ? '' : 'd-none' }}">
                <div class="success-circle">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h6 class="fw-bold mb-1">Perangkat berhasil terhubung.</h6>
                <p class="text-muted mb-0" style="font-size:0.85rem;">
                    WhatsApp Business Anda sudah aktif dan siap digunakan untuk mengirim broadcast.
                </p>
            </div>

            {{-- ======= ERROR BOX (tersembunyi default) ======= --}}
            <div id="fonnteErrorBox" class="alert alert-danger mt-3 d-none" role="alert"></div>
        </div>
    </div>

</div>

<script>
(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const QR_POLLING_TIMEOUT_MS = {{ $qrPollingTimeout ?? 120 }} * 1000;
    const POLL_INTERVAL_MS = 5000;

    let pollTimer = null;
    let pollDeadline = null;

    const els = {
        badgeConnected: document.getElementById('statusBadgeConnected'),
        badgeDisconnected: document.getElementById('statusBadgeDisconnected'),
        connectedInfoBlock: document.getElementById('connectedInfoBlock'),
        disconnectedInfoBlock: document.getElementById('disconnectedInfoBlock'),
        qrBlock: document.getElementById('qrBlock'),
        qrImage: document.getElementById('qrImage'),
        qrEmptyText: document.getElementById('qrEmptyText'),
        successBlock: document.getElementById('successBlock'),
        errorBox: document.getElementById('fonnteErrorBox'),
        infoWaNumber: document.getElementById('infoWaNumber'),
        infoWaBusinessName: document.getElementById('infoWaBusinessName'),
        infoWaDeviceName: document.getElementById('infoWaDeviceName'),
        infoWaLastConnected: document.getElementById('infoWaLastConnected'),
        btnScanUlang: document.getElementById('btnScanUlang'),
        btnRefreshStatus: document.getElementById('btnRefreshStatus'),
        btnDisconnectDevice: document.getElementById('btnDisconnectDevice'),
        btnRefreshQr: document.getElementById('btnRefreshQr'),
    };

    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        new bootstrap.Tooltip(el);
    });
}

    function showError(message) {
        els.errorBox.textContent = message;
        els.errorBox.classList.remove('d-none');
    }

    function clearError() {
        els.errorBox.classList.add('d-none');
        els.errorBox.textContent = '';
    }

    function setButtonsDisabled(disabled) {
        [els.btnScanUlang, els.btnRefreshStatus, els.btnDisconnectDevice, els.btnRefreshQr].forEach(function (btn) {
            if (btn) btn.disabled = disabled;
        });
    }

    function renderDisconnected() {
        els.badgeConnected.classList.add('d-none');
        els.badgeDisconnected.classList.remove('d-none');
        els.connectedInfoBlock.classList.add('d-none');
        els.disconnectedInfoBlock.classList.remove('d-none');
        els.qrBlock.classList.remove('d-none');
        els.successBlock.classList.add('d-none');
    }

    function renderConnected(data) {
        els.badgeConnected.classList.remove('d-none');
        els.badgeDisconnected.classList.add('d-none');
        els.connectedInfoBlock.classList.remove('d-none');
        els.disconnectedInfoBlock.classList.add('d-none');
        els.qrBlock.classList.add('d-none');
        els.successBlock.classList.remove('d-none');

        if (data) {
            els.infoWaNumber.textContent = data.waNumber || '-';
            els.infoWaBusinessName.textContent = data.waBusinessName || '-';
            els.infoWaDeviceName.textContent = data.waDeviceName || '-';
            els.infoWaLastConnected.textContent = data.waLastConnected || '-';
        }
    }

    function stopPolling() {
        if (pollTimer) {
            clearInterval(pollTimer);
            pollTimer = null;
        }
    }

    function startPolling() {
        stopPolling();
        pollDeadline = Date.now() + QR_POLLING_TIMEOUT_MS;

        pollTimer = setInterval(function () {
            if (Date.now() > pollDeadline) {
                stopPolling();
                els.qrEmptyText.textContent = 'QR kedaluwarsa. Klik "Tampilkan / Refresh QR" untuk mencoba lagi.';
                els.qrEmptyText.classList.remove('d-none');
                els.qrImage.classList.add('d-none');
                return;
            }
            checkStatus(true);
        }, POLL_INTERVAL_MS);
    }

    async function checkStatus(isPolling) {
        try {
            const res = await fetch('{{ route('settings.check-status') }}', {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
            });
            const data = await res.json();

            if (!data.success) {
                if (!isPolling) showError(data.message || 'Gagal memeriksa status device.');
                return;
            }

            clearError();

            if (data.connected) {
                stopPolling();
                renderConnected(data);
            } else if (!isPolling) {
                renderDisconnected();
            }
        } catch (err) {
            if (!isPolling) showError('Tidak dapat terhubung ke server. Periksa koneksi Anda.');
        }
    }

    async function generateQr(buttonEl) {
        clearError();
        setButtonsDisabled(true);
        const originalHtml = buttonEl ? buttonEl.innerHTML : null;
        if (buttonEl) buttonEl.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        try {
            const res = await fetch('{{ route('settings.generate-qr') }}', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });
            const data = await res.json();

            if (!data.success) {
                showError(data.message || 'Gagal membuat QR baru.');
                return;
            }

            if (data.connected) {
                renderConnected();
                checkStatus(false);
                return;
            }

            renderDisconnected();

            if (data.qr) {
                els.qrImage.src = data.qr;
                els.qrImage.classList.remove('d-none');
                els.qrEmptyText.classList.add('d-none');
            } else {
                els.qrEmptyText.textContent = 'QR tidak tersedia, silakan coba lagi.';
                els.qrEmptyText.classList.remove('d-none');
            }

            startPolling();
        } catch (err) {
            showError('Tidak dapat terhubung ke server. Periksa koneksi Anda.');
        } finally {
            setButtonsDisabled(false);
            if (buttonEl && originalHtml) buttonEl.innerHTML = originalHtml;
        }
    }

    els.btnRefreshQr?.addEventListener('click', function () {
        generateQr(els.btnRefreshQr);
    });

    els.btnScanUlang?.addEventListener('click', function () {
        generateQr(els.btnScanUlang);
    });

    els.btnRefreshStatus?.addEventListener('click', function () {
        setButtonsDisabled(true);
        checkStatus(false).finally(function () {
            setButtonsDisabled(false);
        });
    });

    els.btnDisconnectDevice?.addEventListener('click', function () {
        if (!confirm('Apakah Anda yakin ingin memutuskan koneksi perangkat WhatsApp ini?')) return;

        clearError();
        setButtonsDisabled(true);

        fetch('{{ route('settings.disconnect') }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
        })
        .then(async function (res) {
            const data = await res.json();
            if (!data.success) {
                showError(data.message || 'Gagal memutuskan koneksi device.');
                return;
            }
            stopPolling();
            renderDisconnected();
            els.qrImage.src = '';
            els.qrImage.classList.add('d-none');
            els.qrEmptyText.textContent = 'Klik tombol di bawah untuk menampilkan QR.';
            els.qrEmptyText.classList.remove('d-none');
        })
        .catch(function () {
            showError('Tidak dapat terhubung ke server. Periksa koneksi Anda.');
        })
        .finally(function () {
            setButtonsDisabled(false);
        });
    });

    // Jika halaman dimuat dalam kondisi waiting_scan (mis. user reload saat
    // QR masih ditampilkan), lanjutkan auto-polling secara otomatis.
    @if (($connectionStatus ?? null) === 'waiting_scan')
        startPolling();
    @endif
})();
</script>

@endsection