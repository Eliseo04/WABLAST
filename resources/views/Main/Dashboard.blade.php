@extends('layout.Index')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<title>WAZAP | Dashboard</title>

<div class="container-fluid py-4">

    {{-- ============ HEADER ============ --}}
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 p-3 text-success">
                    <i class="bi bi-speedometer2 fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-1">Dashboard</h4>
                    <p class="text-muted mb-0">Ringkasan aktivitas broadcast WhatsApp Anda hari ini.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mt-3 mt-lg-0 text-lg-end">
            <span class="text-muted small">
                <i class="bi bi-calendar3 me-1"></i><span id="todayDate"></span>
            </span>
        </div>
    </div>

    {{-- ============ STATUS KONEKSI WHATSAPP ============ --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4" id="cardKoneksi">
        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle p-3 bg-opacity-10" id="koneksiIconWrap">
                    <i class="bi bi-whatsapp fs-4" id="koneksiIcon"></i>
                </div>
                <div>
                    <h6 class="mb-1 d-flex align-items-center gap-2">
                        Status Koneksi WhatsApp
                        <span class="badge rounded-pill" id="koneksiBadge">-</span>
                    </h6>
                    <p class="text-muted mb-1 small" id="koneksiDesc">Memeriksa status koneksi...</p>
                    <div class="small text-muted d-none" id="koneksiInfo">
                        <span class="me-3"><i class="bi bi-telephone-fill me-1"></i><span id="koneksiNomor">-</span></span>
                        <span><i class="bi bi-person-badge-fill me-1"></i><span id="koneksiNama">-</span></span>
                    </div>
                </div>
            </div>
            <a href="{{ url('/pengaturan') }}" class="btn btn-success rounded-pill px-4 d-none" id="btnKoneksiAction">
                <i class="bi bi-qr-code-scan me-2"></i>Scan QR Sekarang
            </a>
        </div>
    </div>

    {{-- ============ INFORMASI PERANGKAT (hanya tampil jika Connected) ============ --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 d-none" id="cardInfoPerangkat">
        <div class="card-body p-4">
            <h6 class="mb-3"><i class="bi bi-phone-fill me-2 text-success"></i>Informasi Perangkat</h6>
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <p class="text-muted small mb-1">Nama Device</p>
                    <p class="fw-semibold mb-0" id="devNama">-</p>
                </div>
                <div class="col-6 col-md-3">
                    <p class="text-muted small mb-1">Nomor WhatsApp</p>
                    <p class="fw-semibold mb-0" id="devNomor">-</p>
                </div>
                <div class="col-6 col-md-3">
                    <p class="text-muted small mb-1">Status Device</p>
                    <p class="mb-0"><span class="badge rounded-pill bg-success bg-opacity-10 text-success" id="devStatus">-</span></p>
                </div>
                <div class="col-6 col-md-3">
                    <p class="text-muted small mb-1">Last Connected</p>
                    <p class="fw-semibold mb-0" id="devLastConnected">-</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ STAT CARDS ============ --}}
<style>
    .stat-card {
        border-radius: 16px;
        padding: 1.25rem;
        border: 1px solid #EEF1F0;
        background-color: #fff;
        height: 100%;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(17, 24, 21, 0.08);
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 1.2rem;
        margin-bottom: .9rem;
    }

    .stat-icon i {
        color: inherit !important;
    }

    .stat-value {
        font-size: 1.6rem;
        font-weight: 700;
        color: #212529;
        line-height: 1.2;
    }

    .stat-label {
        font-size: .82rem;
        color: #6C757D;
    }

    .wa-stat-icon--green {
        background-color: #E9FBEF !important;
        color: #1DA851 !important;
    }

    .wa-stat-icon--blue {
        background-color: #E7F1FF !important;
        color: #2C6FE0 !important;
    }

    .wa-stat-icon--teal {
        background-color: #E3F7F4 !important;
        color: #075E54 !important;
    }

    .wa-stat-icon--red {
        background-color: #FDEEEF !important;
        color: #E23744 !important;
    }

    @media (max-width: 575.98px) {
        .stat-value { font-size: 1.35rem; }
    }
</style>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon wa-stat-icon--blue"><i class="bi bi-people"></i></div>
            <div class="stat-value" id="statTotalKontak">3.240</div>
            <div class="stat-label">Total Kontak</div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon wa-stat-icon--green"><i class="bi bi-megaphone-fill"></i></div>
            <div class="stat-value" id="statTotalBroadcast">128</div>
            <div class="stat-label">Total Broadcast</div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon wa-stat-icon--teal"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-value" id="statBerhasilHariIni">86</div>
            <div class="stat-label">Pesan Berhasil Hari Ini</div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon wa-stat-icon--red"><i class="bi bi-x-circle-fill"></i></div>
            <div class="stat-value" id="statGagalHariIni">4</div>
            <div class="stat-label">Pesan Gagal Hari Ini</div>
        </div>
    </div>
</div>

    {{-- ============ QUICK ACTION ============ --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <a href="{{ url('/broadcast') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 quick-action-card">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-success text-white p-3">
                            <i class="bi bi-send-plus-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 text-dark">Buat Broadcast</h6>
                            <span class="text-muted small">Kirim pesan massal baru</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ url('/kontak') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 quick-action-card">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-primary text-white p-3">
                            <i class="bi bi-person-plus-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 text-dark">Tambah Kontak</h6>
                            <span class="text-muted small">Lengkapi daftar penerima</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ url('/pengaturan') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 quick-action-card">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-dark text-white p-3">
                            <i class="bi bi-qr-code-scan fs-5"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 text-dark">Scan QR WhatsApp</h6>
                            <span class="text-muted small">Hubungkan perangkat</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- ============ AKTIVITAS BROADCAST TERAKHIR ============ --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="mb-0">Aktivitas Broadcast Terakhir</h6>
                        <a href="{{ url('/riwayat') }}" class="small text-success text-decoration-none fw-semibold">
                            Lihat semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div id="listAktivitas" class="d-flex flex-column gap-2"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ RINGKASAN PENGIRIMAN ============ --}}
    <div class="row g-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="mb-3">Ringkasan Pengiriman <span class="text-muted small fw-normal">Hari Ini</span></h6>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted"><i class="bi bi-check-circle-fill text-success me-1"></i>Berhasil</span>
                                <span class="fw-semibold" id="labelBerhasil">0%</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px;">
                                <div class="progress-bar bg-success rounded-pill" id="barBerhasil" style="width: 0%"></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted"><i class="bi bi-hourglass-split text-warning me-1"></i>Pending</span>
                                <span class="fw-semibold" id="labelPending">0%</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px;">
                                <div class="progress-bar bg-warning rounded-pill" id="barPending" style="width: 0%"></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted"><i class="bi bi-x-circle-fill text-danger me-1"></i>Gagal</span>
                                <span class="fw-semibold" id="labelGagal">0%</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px;">
                                <div class="progress-bar bg-danger rounded-pill" id="barGagal" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    .quick-action-card {
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .quick-action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.08) !important;
    }
</style>

<script>
    // ==============================
    // DUMMY DATA (ganti dengan data dari controller / API)
    // ==============================
    const isConnected = true; // ganti sesuai status koneksi Evolution API

    // Informasi akun WhatsApp yang sedang login (dari Evolution API)
    const waAccount = {
        nomor: '+62 812-3456-789',
        nama: 'Toko Maju Jaya'
    };

    // Informasi perangkat yang terhubung (dari Evolution API)
    const deviceInfo = {
        namaDevice: 'Toko Maju Jaya - Device 1',
        nomor: '+62 812-3456-789',
        status: 'Online',
        lastConnected: 'Hari ini, 07:45 WIB'
    };

    const stats = {
        totalKontak: 1284,
        totalBroadcast: 47,
        berhasilHariIni: 298,
        gagalHariIni: 14
    };

    const recentActivity = [
        { nama: 'Promo Akhir Bulan', penerima: 450, status: 'Selesai', waktu: 'Hari ini, 09:12' },
        { nama: 'Reminder Pembayaran', penerima: 120, status: 'Selesai', waktu: 'Hari ini, 08:00' },
        { nama: 'Info Maintenance Sistem', penerima: 980, status: 'Sebagian Gagal', waktu: 'Kemarin, 20:45' },
        { nama: 'Broadcast Testimoni', penerima: 75, status: 'Selesai', waktu: 'Kemarin, 14:30' },
        { nama: 'Promo Flash Sale', penerima: 640, status: 'Diproses', waktu: '15 Jul 2026, 10:05' }
    ];

    const deliverySummary = { berhasil: 82, pending: 10, gagal: 8 };

    // ==============================
    // RENDER: Tanggal Hari Ini
    // ==============================
    document.getElementById('todayDate').textContent = new Date().toLocaleDateString('id-ID', {
        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
    });

    // ==============================
    // RENDER: Status Koneksi
    // ==============================
    const koneksiIconWrap = document.getElementById('koneksiIconWrap');
    const koneksiIcon = document.getElementById('koneksiIcon');
    const koneksiBadge = document.getElementById('koneksiBadge');
    const koneksiDesc = document.getElementById('koneksiDesc');
    const koneksiInfo = document.getElementById('koneksiInfo');
    const koneksiNomor = document.getElementById('koneksiNomor');
    const koneksiNama = document.getElementById('koneksiNama');
    const btnKoneksiAction = document.getElementById('btnKoneksiAction');
    const cardInfoPerangkat = document.getElementById('cardInfoPerangkat');

    if (isConnected) {
        koneksiIconWrap.classList.add('bg-success');
        koneksiIcon.classList.add('text-success');
        koneksiBadge.classList.add('bg-success', 'bg-opacity-10', 'text-success');
        koneksiBadge.textContent = 'Connected';
        koneksiDesc.textContent = 'Perangkat WhatsApp Business aktif dan siap mengirim pesan.';

        // Tampilkan nomor & nama profil WhatsApp yang sedang login
        koneksiNomor.textContent = waAccount.nomor;
        koneksiNama.textContent = waAccount.nama;
        koneksiInfo.classList.remove('d-none');

        // Tampilkan card Informasi Perangkat
        document.getElementById('devNama').textContent = deviceInfo.namaDevice;
        document.getElementById('devNomor').textContent = deviceInfo.nomor;
        document.getElementById('devStatus').textContent = deviceInfo.status;
        document.getElementById('devLastConnected').textContent = deviceInfo.lastConnected;
        cardInfoPerangkat.classList.remove('d-none');
    } else {
        koneksiIconWrap.classList.add('bg-danger');
        koneksiIcon.classList.add('text-danger');
        koneksiBadge.classList.add('bg-danger', 'bg-opacity-10', 'text-danger');
        koneksiBadge.textContent = 'Disconnected';
        koneksiDesc.textContent = 'Perangkat belum terhubung. Scan QR untuk mulai mengirim pesan.';
        btnKoneksiAction.classList.remove('d-none');
        // Nomor, nama, dan info perangkat tidak ditampilkan karena belum Connected
    }

    // ==============================
    // RENDER: Stat Cards
    // ==============================
    document.getElementById('statTotalKontak').textContent = stats.totalKontak.toLocaleString('id-ID');
    document.getElementById('statTotalBroadcast').textContent = stats.totalBroadcast.toLocaleString('id-ID');
    document.getElementById('statBerhasilHariIni').textContent = stats.berhasilHariIni.toLocaleString('id-ID');
    document.getElementById('statGagalHariIni').textContent = stats.gagalHariIni.toLocaleString('id-ID');

    // ==============================
    // RENDER: Aktivitas Terakhir
    // ==============================
    function statusBadge(status) {
        const map = {
            'Selesai': 'bg-success bg-opacity-10 text-success',
            'Diproses': 'bg-warning bg-opacity-10 text-warning',
            'Sebagian Gagal': 'bg-danger bg-opacity-10 text-danger'
        };
        return map[status] || 'bg-secondary bg-opacity-10 text-secondary';
    }

    const listAktivitas = document.getElementById('listAktivitas');
    if (recentActivity.length === 0) {
        listAktivitas.innerHTML = `
            <div class="text-center text-muted py-4">
                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                Belum ada aktivitas broadcast.
            </div>`;
    } else {
        listAktivitas.innerHTML = recentActivity.slice(0, 5).map(item => `
            <div class="d-flex align-items-center justify-content-between p-3 rounded-3" style="background:#f8f9fa;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success p-2">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">${item.nama}</div>
                        <div class="text-muted small"><i class="bi bi-people me-1"></i>${item.penerima} penerima &middot; ${item.waktu}</div>
                    </div>
                </div>
                <span class="badge rounded-pill ${statusBadge(item.status)} px-3 py-2">${item.status}</span>
            </div>
        `).join('');
    }

    // ==============================
    // RENDER: Ringkasan Pengiriman
    // ==============================
    document.getElementById('barBerhasil').style.width = deliverySummary.berhasil + '%';
    document.getElementById('barPending').style.width = deliverySummary.pending + '%';
    document.getElementById('barGagal').style.width = deliverySummary.gagal + '%';
    document.getElementById('labelBerhasil').textContent = deliverySummary.berhasil + '%';
    document.getElementById('labelPending').textContent = deliverySummary.pending + '%';
    document.getElementById('labelGagal').textContent = deliverySummary.gagal + '%';
</script>

@endsection