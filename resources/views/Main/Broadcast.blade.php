@extends('layout.Index')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<title>WAZAP | Broadcast</title>

<style>
    :root {
        --wa-green: #25D366;
        --wa-dark: #128C7E;
        --wa-light: #dcf8c6;
    }

    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }

    .contact-item { cursor: pointer; transition: all .2s ease; border: 1px solid transparent; }
    .contact-item:hover { background-color: #f8f9fa; border-color: #e9ecef; }
    .contact-item.selected { background-color: #f0fdf4; border-color: var(--wa-green) !important; }

    .avatar-circle {
        width: 40px; height: 40px; border-radius: 50%; background: var(--wa-light); color: var(--wa-dark);
        display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px; flex-shrink: 0;
    }

    .mini-progress { height: 6px; border-radius: 10px; background: #e9ecef; overflow: hidden; }
    .mini-progress-fill { height: 100%; background: var(--wa-green); transition: width .4s ease; }

    @keyframes fadeInRow { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
    .broadcast-row { animation: fadeInRow 0.3s ease-out forwards; }
    .broadcast-row.active-row { background-color: #f0fdf4; }

    .pulse-dot {
        width: 8px; height: 8px; border-radius: 50%; background: #f59e0b; display: inline-block;
        animation: pulse 1.2s infinite;
    }
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.5); }
        70% { box-shadow: 0 0 0 6px rgba(245, 158, 11, 0); }
        100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }

    .char-counter { font-size: 12px; color: #6c757d; text-align: right; font-weight: 500; }
    .empty-state { text-align: center; padding: 48px 24px; color: #a1a1aa; }
    .empty-state i { font-size: 3rem; opacity: .3; display: block; margin-bottom: 16px; }

    .btn-wa { background-color: var(--wa-green); color: white; border: none; }
    .btn-wa:hover, .btn-wa:focus { background-color: var(--wa-dark); color: white; }
    .btn-outline-wa { border-color: var(--wa-green); color: var(--wa-dark); }
    .btn-outline-wa:hover { background-color: var(--wa-green); color: white; }
    .btn-wa:disabled { background-color: #a8dcb8; border-color: #a8dcb8; }

    /* Tombol aksi ikon minimalis (Tambah Kontak, Ubah, Hapus) */
    .btn-icon-mini {
        width: 32px; height: 32px; padding: 0; display: inline-flex;
        align-items: center; justify-content: center; font-size: 14px;
    }

    .modal-broadcast-summary {
        background: #f8fafc;
        border: 1px solid #e9ecef;
        border-radius: 18px;
        padding: 16px 18px;
        margin-bottom: 18px;
    }
    .modal-broadcast-summary .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
    }
    .modal-broadcast-summary .summary-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #6c757d;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .modal-broadcast-summary .summary-title {
        font-size: 1rem;
        font-weight: 700;
        color: #212529;
        margin-bottom: 8px;
    }
    .modal-broadcast-summary .summary-message {
        font-size: .94rem;
        color: #495057;
        line-height: 1.5;
        white-space: pre-wrap;
        word-break: break-word;
    }

    #filterTabs {
        background: #f1f0f5;
        padding: 4px;
        border-radius: 50px;
    }
    #filterTabs button {
        transition: all .2s ease;
        background: transparent;
        color: #6c757d;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
    }
    #filterTabs button:focus, #filterTabs button:focus-visible { outline: none !important; box-shadow: none !important; }
    #filterTabs button:hover:not(.tab-active) { background: rgba(37, 211, 102, 0.12); color: #25d366; }
    #filterTabs button.tab-active {
        background: linear-gradient(135deg, #25d366, #128c7e) !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(37, 211, 102, 0.25);
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(37, 211, 102, 0.25);
        box-shadow: 0 10px 30px rgba(37, 211, 102, 0.08);
        background: #ffffff;
    }
    .stat-icon-bg { position: absolute; right: -10px; bottom: -15px; font-size: 5rem; opacity: 0.05; transform: rotate(-15deg); }

    /* ==== Modal & Toast custom, tidak bergantung Bootstrap JS ==== */
    .app-modal {
        display: none; position: fixed; inset: 0; z-index: 1055;
        align-items: center; justify-content: center; padding: 16px;
    }
    .app-modal.show { display: flex; }
    .app-modal-backdrop {
        position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1050;
        display: none;
    }
    .app-modal-backdrop.show { display: block; }
    .app-modal-dialog {
        position: relative; z-index: 1056; width: 100%; max-width: 520px;
        max-height: 90vh; display: flex; flex-direction: column;
    }
    .app-modal-dialog.modal-lg { max-width: 680px; }
    .app-modal-body-scroll { overflow-y: auto; }

    /* ==== FIX: Modal Pilih Kontak — batasi tinggi & pisahkan header/konten/footer
       supaya tombol Batal & Mulai Kirim SELALU terlihat, tidak peduli seberapa
       panjang daftar kontaknya atau berapa persen zoom browser. Hanya diterapkan
       ke #contactPickModal, modal lain (Buat Broadcast, Stop, Hapus) tidak
       disentuh karena kontennya sudah pendek dan tidak bermasalah. ==== */
    #contactPickModal .card {
        width: 100%;
        max-height: 90vh;
    }
    #contactPickModal .card-body {
        display: flex;
        flex-direction: column;
        max-height: 90vh;
        overflow: hidden; /* card-body sendiri tidak scroll, hanya bagian tengah */
    }
    #contactPickModal .pick-modal-scrollable {
        flex: 1 1 auto;
        min-height: 0; /* WAJIB agar flex-child bisa mengecil & memicu scroll internal */
        overflow-y: auto;
    }
    #contactPickModal .pick-modal-header,
    #contactPickModal .pick-modal-footer {
        flex-shrink: 0;
    }

    #toastStack {
        position: fixed; bottom: 24px; right: 24px; z-index: 1080;
        display: flex; flex-direction: column; gap: 10px; max-width: 360px;
    }
    .app-toast {
        padding: 14px 18px; border-radius: 12px; color: #fff; font-weight: 500;
        box-shadow: 0 8px 24px rgba(0,0,0,0.2); animation: toastIn .25s ease;
    }
    @keyframes toastIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="container-fluid py-4">
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background-color: var(--wa-light); color: var(--wa-dark); width: 56px; height: 56px;">
                    <i class="bi bi-megaphone-fill fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-1 fw-bold">Broadcast Pesan</h4>
                    <p class="text-muted mb-0">Buat broadcast, lalu pilih kontak tujuan untuk mulai mengirim.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mt-3 mt-lg-0 text-lg-end">
            <button class="btn btn-wa btn-lg shadow-sm rounded-pill px-4" onclick="openCreateModal()">
                <i class="bi bi-plus-lg me-2"></i>Buat Broadcast Baru
            </button>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card shadow-sm border-0 rounded-4 p-3 bg-white">
                <i class="bi bi-broadcast stat-icon-bg text-primary"></i>
                <small class="text-uppercase text-muted fw-bold">Total Broadcast</small>
                <h3 class="mb-0 fw-bold mt-1" id="statTotalBroadcast">0</h3>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card shadow-sm border-0 rounded-4 p-3 bg-white">
                <i class="bi bi-check-all stat-icon-bg text-success"></i>
                <small class="text-uppercase text-muted fw-bold">Pesan Terkirim</small>
                <h3 class="mb-0 fw-bold text-success mt-1" id="statSuccess">0</h3>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card shadow-sm border-0 rounded-4 p-3 bg-white">
                <i class="bi bi-exclamation-octagon stat-icon-bg text-danger"></i>
                <small class="text-uppercase text-muted fw-bold">Pesan Gagal</small>
                <h3 class="mb-0 fw-bold text-danger mt-1" id="statFailed">0</h3>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card shadow-sm border-0 rounded-4 p-3 bg-white">
                <i class="bi bi-hourglass-split stat-icon-bg text-warning"></i>
                <small class="text-uppercase text-muted fw-bold">Masih Antre</small>
                <h3 class="mb-0 fw-bold text-warning mt-1" id="statPending">0</h3>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold mb-1">Riwayat & Status Broadcast</h5>
                    <p class="text-muted small mb-0">Broadcast baru berstatus <b>Draft</b> — pilih kontak dulu untuk mulai mengirim.</p>
                </div>
                <div class="btn-group btn-group-sm rounded-pill" role="group" id="filterTabs">
                    <button type="button" class="btn border-0 rounded-pill fw-medium tab-active" data-filter="all">Semua</button>
                    <button type="button" class="btn border-0 rounded-pill fw-medium" data-filter="Draft">Draft</button>
                    <button type="button" class="btn border-0 rounded-pill fw-medium" data-filter="Running">Berjalan</button>
                    <button type="button" class="btn border-0 rounded-pill fw-medium" data-filter="Selesai">Selesai</button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead class="table-light text-muted">
                        <tr>
                            <th class="fw-semibold">Nama Broadcast</th>
                            <th class="fw-semibold text-center">Kontak</th>
                            <th class="fw-semibold text-center">Delay</th>
                            <th class="fw-semibold" style="width: 180px;">Progress</th>
                            <th class="fw-semibold text-center">Status</th>
                            <th class="fw-semibold text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="broadcastTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4" id="detailCard">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0"><i class="bi bi-layout-text-sidebar-reverse text-muted me-2"></i>Detail Pengiriman</h5>
            <span id="detailBroadcastName" class="badge bg-light text-dark border">Belum ada yang dipilih</span>
        </div>
        <div class="card-body p-4">
            <div id="activeBroadcastDetails">
                <div class="empty-state">
                    <i class="bi bi-cursor"></i>
                    <h6 class="fw-bold">Pilih Riwayat Broadcast</h6>
                    <p class="mb-0">Klik tombol "Detail" pada tabel di atas untuk memantau status per kontak.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Backdrop tunggal untuk semua modal -->
<div class="app-modal-backdrop" id="appModalBackdrop" onclick="closeAllModals()"></div>

<!-- Modal 1: Buat / Ubah Broadcast (Nama, Pesan, Delay) -->
<div class="app-modal" id="broadcastModal">
    <div class="app-modal-dialog modal-lg">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-0">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div>
                        <h5 class="fw-bold mb-1" id="broadcastModalTitle">Buat Broadcast Baru</h5>
                        <p class="text-muted small mb-0" id="broadcastModalSubtitle">Isi nama, pesan, dan delay. Kontak tujuan dipilih di langkah berikutnya.</p>
                    </div>
                    <button type="button" class="btn-close" onclick="closeModal('broadcastModal')" aria-label="Tutup"></button>
                </div>
                <form id="broadcastForm" novalidate>
                    <input type="hidden" id="editingBroadcastId" value="">
                    <div class="mb-3">
                        <label for="broadcastName" class="form-label fw-semibold">Nama Broadcast</label>
                        <input type="text" id="broadcastName" class="form-control" placeholder="Contoh: Promo Diskon Agustus" required>
                        <div class="invalid-feedback">Nama broadcast wajib diisi.</div>
                    </div>
                    <div class="mb-1">
                        <label for="broadcastMessage" class="form-label fw-semibold">Isi Pesan</label>
                        <textarea id="broadcastMessage" class="form-control" rows="5" maxlength="1000" placeholder="Ketik pesan WhatsApp Anda di sini..." required></textarea>
                        <div class="invalid-feedback">Isi pesan tidak boleh kosong.</div>
                    </div>
                    <div class="char-counter mb-3"><span id="charCount">0</span>/1000 karakter</div>

                    <div class="mb-3">
                        <label class="form-label d-block fw-semibold">Delay Antar Pesan</label>
                        <div class="btn-group w-100" role="group" aria-label="Delay">
                            <input type="radio" class="btn-check" name="delayOption" id="delay30" value="30" checked>
                            <label class="btn btn-outline-secondary" for="delay30">30 dtk</label>
                            <input type="radio" class="btn-check" name="delayOption" id="delay60" value="60">
                            <label class="btn btn-outline-secondary" for="delay60">60 dtk</label>
                            <input type="radio" class="btn-check" name="delayOption" id="delayCustom" value="custom">
                            <label class="btn btn-outline-secondary" for="delayCustom">Custom</label>
                        </div>
                        <input type="number" id="customDelay" class="form-control mt-2" placeholder="Masukkan detik (minimal 30)" min="30" disabled>
                        <div class="form-text text-muted small mt-2">
                            <i class="bi bi-shield-check text-success me-1"></i>Delay aman meminimalisir blokir WhatsApp.
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-2">
                        <button type="button" class="btn btn-light rounded-pill px-4" onclick="closeModal('broadcastModal')">Batal</button>
                        <button type="submit" class="btn btn-wa rounded-pill px-4" id="broadcastSubmitBtn">
                            <i class="bi bi-save2 me-1"></i>Simpan Broadcast
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal 2: Pilih / Tambah Kontak untuk broadcast tertentu -->
<div class="app-modal" id="contactPickModal">
    <div class="app-modal-dialog modal-lg">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-0">
            <div class="card-body p-4">

                {{-- ======= HEADER (FIXED, tidak ikut scroll) ======= --}}
                <div class="pick-modal-header d-flex align-items-start justify-content-between mb-1">
                    <div>
                        <h5 class="fw-bold mb-1" id="pickModalTitle">Pilih Kontak Tujuan</h5>
                        <p class="text-muted small mb-0">Broadcast: <b id="pickBroadcastName">-</b></p>
                    </div>
                    <button type="button" class="btn-close" onclick="closeModal('contactPickModal')" aria-label="Tutup"></button>
                </div>

                {{-- ======= KONTEN TENGAH (SCROLLABLE, ini yang menyesuaikan sisa ruang layar) ======= --}}
                <div class="pick-modal-scrollable pe-1">
                    <div class="modal-broadcast-summary">
                        <div class="summary-row">
                            <div>
                                <div class="summary-label">Nama Broadcast</div>
                                <div class="summary-title" id="pickBroadcastNameTitle">-</div>
                            </div>
                            <span class="badge bg-success-subtle text-success">Informasi</span>
                        </div>
                        <div>
                            <div class="summary-label">Pesan yang akan dikirim</div>
                            <div class="summary-message" id="pickBroadcastMessage">-</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-2 mt-3">
                        <h6 class="mb-0 fw-bold">Daftar Kontak</h6>
                        <button class="btn btn-sm btn-outline-wa rounded-pill" type="button" id="modalSelectAllBtn">Pilih Semua</button>
                    </div>

                    <div class="input-group input-group-sm mb-3 shadow-sm rounded-pill overflow-hidden border">
                        <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" id="modalContactSearch" class="form-control border-0 shadow-none" placeholder="Cari nama atau nomor...">
                    </div>

                    <div class="list-group custom-scrollbar app-modal-body-scroll" id="modalContactSelection"></div>
                </div>

                {{-- ======= FOOTER (FIXED, SELALU TERLIHAT — inilah fix utamanya) ======= --}}
                <div class="pick-modal-footer">
                    <div class="mt-3 p-3 bg-light rounded-4 d-flex align-items-center justify-content-between">
                        <span class="text-muted small fw-semibold">
                            Terpilih: <span id="modalSelectedCount" class="text-dark">0</span> dari <span id="modalTotalContacts">0</span> kontak
                        </span>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3">
                        <button type="button" class="btn btn-light rounded-pill px-4" onclick="closeModal('contactPickModal')">Batal</button>
                        <button type="button" class="btn btn-wa rounded-pill px-4" id="confirmSendBtn">
                            <i class="bi bi-send-fill me-1"></i>Mulai Kirim
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal 3: Konfirmasi Stop -->
<div class="app-modal" id="stopModal">
    <div class="app-modal-dialog" style="max-width: 420px;">
        <div class="card border-0 shadow-lg rounded-4 mb-0">
            <div class="card-body p-4 text-center">
                <div class="rounded-circle bg-danger bg-opacity-10 text-danger mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-stop-circle-fill fs-1"></i>
                </div>
                <h4 class="fw-bold">Hentikan Broadcast?</h4>
                <p class="text-muted mb-4">Pesan yang sedang dalam antrean tidak akan dikirim. Pesan yang sudah terkirim tidak dapat dibatalkan.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold" onclick="closeModal('stopModal')">Batalkan</button>
                    <button type="button" class="btn btn-danger rounded-pill px-4 fw-semibold" id="confirmStopBtn">Ya, Hentikan</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 4: Konfirmasi Hapus Broadcast -->
<div class="app-modal" id="deleteBroadcastModal">
    <div class="app-modal-dialog" style="max-width: 420px;">
        <div class="card border-0 shadow-lg rounded-4 mb-0">
            <div class="card-body p-4 text-center">
                <div class="rounded-circle bg-danger bg-opacity-10 text-danger mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-trash3-fill fs-1"></i>
                </div>
                <h4 class="fw-bold">Hapus Broadcast?</h4>
                <p class="text-muted mb-4">Broadcast <b id="deleteBroadcastName">ini</b> beserta seluruh riwayat pengirimannya akan dihapus permanen.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold" onclick="closeModal('deleteBroadcastModal')">Batalkan</button>
                    <button type="button" class="btn btn-danger rounded-pill px-4 fw-semibold" id="confirmDeleteBtn">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="toastStack"></div>

<script>
    // ================= Modal & Toast custom (tidak bergantung Bootstrap JS) =================
    const backdrop = document.getElementById('appModalBackdrop');

    function openModal(id) {
        document.getElementById(id).classList.add('show');
        backdrop.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('show');
        const anyOpen = document.querySelector('.app-modal.show');
        if (!anyOpen) {
            backdrop.classList.remove('show');
            document.body.style.overflow = '';
        }
    }

    function closeAllModals() {
        document.querySelectorAll('.app-modal.show').forEach(m => m.classList.remove('show'));
        backdrop.classList.remove('show');
        document.body.style.overflow = '';
    }

    function showToast(message, type = 'success') {
        const bg = type === 'success' ? '#198754' : type === 'warning' ? '#ffc107' : '#212529';
        const color = type === 'warning' ? '#212529' : '#fff';
        const el = document.createElement('div');
        el.className = 'app-toast';
        el.style.background = bg;
        el.style.color = color;
        el.innerHTML = message;
        document.getElementById('toastStack').appendChild(el);
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transition = 'opacity .3s ease';
            setTimeout(() => el.remove(), 300);
        }, 4000);
    }

    // ================= Data =================
    const initialContacts = [
        { id: 1, name: 'Budi Santoso', wa: '+62 812 3456 7890' },
        { id: 2, name: 'Dewi Lestari', wa: '+62 813 9876 5432' },
        { id: 3, name: 'Arif Rahman', wa: '+62 814 1122 3344' },
    ];

    let contacts = [...initialContacts];
    let broadcasts = [];
    let nextBroadcastId = 1;
    let currentFilter = 'all';
    let activeBroadcastId = null;
    let pendingStopId = null;
    let pendingDeleteId = null;
    const activeSendLoops = new Set();

    // State khusus modal pilih kontak (per broadcast yang sedang dipilih)
    let pickingBroadcastId = null;
    let modalSelectedContacts = new Set();
    let modalSearchTerm = '';
    let modalFilteredContacts = [...contacts];

    // Elements
    const broadcastForm = document.getElementById('broadcastForm');
    const messageInput = document.getElementById('broadcastMessage');
    const charCount = document.getElementById('charCount');
    const customDelay = document.getElementById('customDelay');

    const broadcastTableBody = document.getElementById('broadcastTableBody');
    const activeBroadcastDetails = document.getElementById('activeBroadcastDetails');
    const detailBroadcastName = document.getElementById('detailBroadcastName');

    const modalContactSelection = document.getElementById('modalContactSelection');
    const modalSelectedCount = document.getElementById('modalSelectedCount');
    const modalTotalContacts = document.getElementById('modalTotalContacts');
    const modalSelectAllBtn = document.getElementById('modalSelectAllBtn');
    const modalContactSearch = document.getElementById('modalContactSearch');
    const pickBroadcastName = document.getElementById('pickBroadcastName');
    const pickBroadcastNameTitle = document.getElementById('pickBroadcastNameTitle');

    // API helpers
    const apiBase = '/broadcast';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    async function apiFetchJson(url, opts = {}) {
        opts.headers = Object.assign({ 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, opts.headers || {});
        if (csrfToken && !opts.headers['X-CSRF-TOKEN']) opts.headers['X-CSRF-TOKEN'] = csrfToken;
        const res = await fetch(url, opts);
        if (!res.ok) {
            const text = await res.text();
            throw new Error(`HTTP ${res.status}: ${text}`);
        }
        return res.json();
    }

    async function fetchContacts() {
        try {
            const data = await apiFetchJson(`${apiBase}/contacts`);
            contacts = data.contacts.map(c => ({ id: c.id, name: c.name, wa: c.phone_number }));
            modalTotalContacts.textContent = contacts.length;
        } catch (err) {
            console.error('fetchContacts', err);
            showToast('<i class="bi bi-exclamation-triangle-fill me-2"></i>Gagal memuat kontak.', 'warning');
        }
    }

    async function fetchBroadcasts() {
        try {
            const data = await apiFetchJson(`${apiBase}/list`);
            // API returns broadcasts in the shape produced by Broadcast::toSummaryArray
            broadcasts = data.broadcasts.map(b => ({
                id: b.id,
                name: b.name,
                message: b.message,
                delay: b.delay,
                total: b.total || 0,
                success: b.success || 0,
                failed: b.failed || 0,
                pending: b.pending || 0,
                status: b.status || 'Draft',
                details: []
            }));
            renderBroadcasts();
        } catch (err) {
            console.error('fetchBroadcasts', err);
            showToast('<i class="bi bi-exclamation-triangle-fill me-2"></i>Gagal memuat broadcast.', 'warning');
        }
    }

    async function createBroadcastAPI(payload) {
        return apiFetchJson(apiBase + '/', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
    }

    async function updateBroadcastAPI(id, payload) {
        return apiFetchJson(`${apiBase}/${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
    }

    // BARU: helper untuk menghapus broadcast lewat API (dulu tidak ada -> penyebab data tidak kehapus di DB)
    async function deleteBroadcastAPI(id) {
        return apiFetchJson(`${apiBase}/${id}`, { method: 'DELETE' });
    }

    async function attachContactsAPI(id, contactIds) {
        return apiFetchJson(`${apiBase}/${id}/contacts`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ contact_ids: contactIds }),
        });
    }

    async function sendNextAPI(id) {
        return apiFetchJson(`${apiBase}/${id}/send-next`, { method: 'POST' });
    }

    // ================= Form Buat / Ubah Broadcast =================
    messageInput.addEventListener('input', () => { charCount.textContent = messageInput.value.length; });

    document.querySelectorAll('input[name="delayOption"]').forEach(input => {
        input.addEventListener('change', () => {
            customDelay.disabled = input.value !== 'custom';
            if (!customDelay.disabled) customDelay.focus();
        });
    });

    function resetBroadcastForm() {
        broadcastForm.reset();
        document.getElementById('editingBroadcastId').value = '';
        document.getElementById('broadcastName').classList.remove('is-invalid');
        messageInput.classList.remove('is-invalid');
        charCount.textContent = '0';
        customDelay.disabled = true;
        document.querySelector('#delay30').checked = true;
    }

    function openCreateModal() {
        resetBroadcastForm();
        document.getElementById('broadcastModalTitle').textContent = 'Buat Broadcast Baru';
        document.getElementById('broadcastModalSubtitle').textContent = 'Isi nama, pesan, dan delay. Kontak tujuan dipilih di langkah berikutnya.';
        document.getElementById('broadcastSubmitBtn').innerHTML = '<i class="bi bi-save2 me-1"></i>Simpan Broadcast';
        openModal('broadcastModal');
    }

    // Ubah broadcast — isi form dengan data yang sudah ada
    function openEditModal(id) {
        const broadcast = broadcasts.find(b => b.id === id);
        if (!broadcast) return;

        resetBroadcastForm();
        document.getElementById('editingBroadcastId').value = id;
        document.getElementById('broadcastName').value = broadcast.name;
        messageInput.value = broadcast.message;
        charCount.textContent = broadcast.message.length;

        const delayRadios = document.querySelectorAll('input[name="delayOption"]');
        const matched = Array.from(delayRadios).find(r => Number(r.value) === broadcast.delay);
        if (matched) {
            matched.checked = true;
        } else {
            document.getElementById('delayCustom').checked = true;
            customDelay.disabled = false;
            customDelay.value = broadcast.delay;
        }

        document.getElementById('broadcastModalTitle').textContent = 'Ubah Broadcast';
        document.getElementById('broadcastModalSubtitle').textContent = 'Perbarui nama, pesan, atau delay broadcast ini.';
        document.getElementById('broadcastSubmitBtn').innerHTML = '<i class="bi bi-check2 me-1"></i>Simpan Perubahan';
        openModal('broadcastModal');
    }

    // DIPERBAIKI: tombol submit di-disable selama proses berlangsung, supaya klik dobel/dobel-klik
    // tidak mengirim request 2x (ini penyebab data broadcast tersimpan duplikat di database).
    broadcastForm.addEventListener('submit', event => {
        event.preventDefault();

        const submitBtn = document.getElementById('broadcastSubmitBtn');
        if (submitBtn.disabled) return; // sudah dalam proses, abaikan klik tambahan

        const nameInput = document.getElementById('broadcastName');
        const name = nameInput.value.trim();
        const message = messageInput.value.trim();
        const delayOption = document.querySelector('input[name="delayOption"]:checked').value;
        const delayValue = delayOption === 'custom' ? Number(customDelay.value) : Number(delayOption);
        const editingId = document.getElementById('editingBroadcastId').value;

        let hasError = false;
        nameInput.classList.toggle('is-invalid', !name);
        messageInput.classList.toggle('is-invalid', !message);
        if (!name || !message) hasError = true;
        if (hasError) return;

        if (delayValue < 30 || isNaN(delayValue)) {
            showToast('<i class="bi bi-exclamation-circle-fill me-2"></i>Demi keamanan nomor, Delay minimal 30 detik.', 'warning');
            return;
        }

        submitBtn.disabled = true;
        const originalBtnHtml = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Menyimpan...';

        (async () => {
            try {
                if (editingId) {
                    const res = await updateBroadcastAPI(Number(editingId), { name, message, delay: delayValue });
                    showToast(`<i class="bi bi-check-circle-fill me-2"></i>Broadcast <b>${res.broadcast.name}</b> berhasil diperbarui.`, 'success');
                } else {
                    const res = await createBroadcastAPI({ name, message, delay: delayValue });
                    showToast(`<i class="bi bi-check-circle-fill me-2"></i>Broadcast <b>${res.broadcast.name}</b> tersimpan. Silakan pilih kontak untuk mulai mengirim.`, 'success');
                    // open contact picker for the newly created broadcast
                    await fetchBroadcasts();
                    const created = res.broadcast;
                    openContactPickModal(created.id);
                }
                await fetchBroadcasts();
                closeModal('broadcastModal');
            } catch (err) {
                console.error('save broadcast', err);
                showToast('<i class="bi bi-exclamation-triangle-fill me-2"></i>Gagal menyimpan broadcast.', 'warning');
            } finally {
                // selalu kembalikan tombol ke kondisi semula, sukses maupun gagal
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
        })();
    });

    // ================= Modal Pilih / Tambah Kontak =================
    function openContactPickModal(broadcastId) {
        const broadcast = broadcasts.find(b => b.id === broadcastId);
        if (!broadcast) return;

        pickingBroadcastId = broadcastId;
        modalSelectedContacts = new Set();
        modalSearchTerm = '';
        modalContactSearch.value = '';
        pickBroadcastName.textContent = broadcast.name;
        pickBroadcastNameTitle.textContent = broadcast.name;
        pickBroadcastMessage.textContent = broadcast.message || '-';
        document.getElementById('pickModalTitle').textContent = 'Pilih Kontak Tujuan';

        renderModalContacts();
        openModal('contactPickModal');
    }

    // Tambah kontak ke broadcast yang sudah berjalan/selesai (tidak reset kontak yang sudah ada)
    function openAddContactModal(broadcastId) {
        const broadcast = broadcasts.find(b => b.id === broadcastId);
        if (!broadcast) return;

        pickingBroadcastId = broadcastId;
        // Kontak yang sudah ada di broadcast ini otomatis tercentang, biar kelihatan mana yang sudah ditambahkan
        modalSelectedContacts = new Set(broadcast.details.map(d => d.id));
        modalSearchTerm = '';
        modalContactSearch.value = '';
        pickBroadcastName.textContent = broadcast.name;
        pickBroadcastNameTitle.textContent = broadcast.name;
        pickBroadcastMessage.textContent = broadcast.message || '-';
        document.getElementById('pickModalTitle').textContent = 'Tambah Kontak Tujuan';

        renderModalContacts();
        openModal('contactPickModal');
    }

    function renderModalContacts() {
        modalFilteredContacts = contacts.filter(c =>
            c.name.toLowerCase().includes(modalSearchTerm.toLowerCase()) ||
            c.wa.includes(modalSearchTerm)
        );

        modalTotalContacts.textContent = contacts.length;

        const allFilteredSelected = modalFilteredContacts.length > 0 &&
            modalFilteredContacts.every(c => modalSelectedContacts.has(c.id));
        modalSelectAllBtn.textContent = allFilteredSelected ? 'Batal Pilih' : 'Pilih Semua';

        if (!modalFilteredContacts.length) {
            modalContactSelection.innerHTML = `<div class="text-muted small text-center py-4"><i class="bi bi-search fs-4 d-block mb-2"></i>Tidak ada kontak cocok.</div>`;
        } else {
            modalContactSelection.innerHTML = modalFilteredContacts.map(contact => {
                const isSelected = modalSelectedContacts.has(contact.id);
                const initials = contact.name.split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase();
                return `
                    <div class="list-group-item contact-item d-flex align-items-center gap-3 rounded-4 mb-2 ${isSelected ? 'selected shadow-sm' : ''}"
                         onclick="toggleModalContact(${contact.id})">
                        <div class="avatar-circle">${initials}</div>
                        <div class="flex-grow-1">
                            <div class="fw-bold text-dark">${contact.name}</div>
                            <div class="text-muted small" style="font-family: monospace;">${contact.wa}</div>
                        </div>
                        <div class="form-check m-0 pe-2">
                            <input class="form-check-input fs-5" type="checkbox" ${isSelected ? 'checked' : ''} onclick="event.stopPropagation(); toggleModalContact(${contact.id})">
                        </div>
                    </div>
                `;
            }).join('');
        }

        modalSelectedCount.textContent = modalSelectedContacts.size;
    }

    function toggleModalContact(id) {
        modalSelectedContacts.has(id) ? modalSelectedContacts.delete(id) : modalSelectedContacts.add(id);
        renderModalContacts();
    }

    modalContactSearch.addEventListener('input', e => {
        modalSearchTerm = e.target.value;
        renderModalContacts();
    });

    modalSelectAllBtn.addEventListener('click', () => {
        if (modalFilteredContacts.length === 0) return;
        const allFilteredSelected = modalFilteredContacts.every(c => modalSelectedContacts.has(c.id));
        if (allFilteredSelected) {
            modalFilteredContacts.forEach(c => modalSelectedContacts.delete(c.id));
        } else {
            modalFilteredContacts.forEach(c => modalSelectedContacts.add(c.id));
        }
        renderModalContacts();
    });

    document.getElementById('confirmSendBtn').addEventListener('click', () => {
        if (modalSelectedContacts.size === 0) {
            showToast('<i class="bi bi-exclamation-circle-fill me-2"></i>Pilih minimal 1 kontak tujuan!', 'warning');
            return;
        }
        (async () => {
            const broadcast = broadcasts.find(b => b.id === pickingBroadcastId);
            if (!broadcast) return;

            const contactsToSend = contacts.filter(c => modalSelectedContacts.has(c.id));
            const contactIds = contactsToSend.map(c => c.id);

            try {
                const res = await attachContactsAPI(broadcast.id, contactIds);
                // refresh list
                await fetchBroadcasts();
                closeModal('contactPickModal');
                showToast(`<i class="bi bi-person-plus-fill me-2"></i>${res.message}`, 'success');

                // if server started sending, begin client-side polling of send-next
                if (res.broadcast.status === 'Running' || res.broadcast.status === 'sending' || res.broadcast.status === 'Sending') {
                    activeBroadcastId = broadcast.id;
                    sendNextLoop(broadcast.id);
                }
            } catch (err) {
                console.error('attach contacts', err);
                showToast('<i class="bi bi-exclamation-triangle-fill me-2"></i>Gagal menambahkan kontak.', 'warning');
            }
        })();
    });

    // Polling loop that calls server to send next message until done
    async function sendNextLoop(broadcastId) {
        if (activeSendLoops.has(broadcastId)) return; // sudah jalan, jangan mulai lagi
        activeSendLoops.add(broadcastId);

        try {
            const b = broadcasts.find(x => x.id === broadcastId);
            if (!b) return;
            const delayMs = (b.delay || 30) * 100; // sped up for dev; change to 1000 for real

            while (true) {
                const res = await sendNextAPI(broadcastId);
                if (res.done) {
                    await fetchBroadcasts();
                    showToast(`<b>Selesai!</b> "${res.broadcast.name || ''}".`, 'success');
                    break;
                }
                // kalau broadcast sudah dihentikan/dihapus dari state lokal, stop loop
                const stillExists = broadcasts.find(x => x.id === broadcastId);
                if (!stillExists || stillExists.status === 'Berhenti') break;

                await fetchBroadcasts();
                await new Promise(r => setTimeout(r, delayMs));
            }
        } catch (err) {
            console.error('sendNextLoop', err);
            showToast('<i class="bi bi-exclamation-triangle-fill me-2"></i>Gagal mengirim pesan.', 'warning');
        } finally {
            activeSendLoops.delete(broadcastId); // BARU: lepas guard biar bisa di-resume lagi kalau perlu
        }
    }

    // ================= Filter Tabs =================
    document.querySelectorAll('#filterTabs button').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#filterTabs button').forEach(b => b.classList.remove('tab-active'));
            btn.classList.add('tab-active');
            currentFilter = btn.dataset.filter;
            renderBroadcasts();
        });
    });

    // ================= Render Tabel Broadcast =================
    function renderBroadcasts() {
        renderStats();
        const filtered = currentFilter === 'all' ? broadcasts : broadcasts.filter(b => b.status === currentFilter);

        if (!filtered.length) {
            broadcastTableBody.innerHTML = `
                <tr><td colspan="6">
                    <div class="empty-state py-5">
                        <i class="bi bi-inbox"></i>
                        <h6 class="text-muted fw-bold">${broadcasts.length ? 'Tidak ada data di tab ini.' : 'Belum ada Riwayat Broadcast'}</h6>
                        <p class="small text-muted mb-0">Klik "Buat Broadcast Baru" untuk memulai.</p>
                    </div>
                </td></tr>`;
            return;
        }

        broadcastTableBody.innerHTML = filtered.map(b => {
            const isDraft = b.status === 'Draft';
            const isDone = b.status === 'Selesai';
            const isStop = b.status === 'Berhenti';
            const isRun = b.status === 'Running';

            const badgeClass = isDraft ? 'bg-light text-muted border'
                : isDone ? 'bg-success-subtle text-success border border-success'
                : isStop ? 'bg-secondary-subtle text-secondary border border-secondary'
                : isRun ? 'bg-primary-subtle text-primary border border-primary'
                : 'bg-warning-subtle text-warning border border-warning';

            const pct = b.total ? Math.round(((b.success + b.failed) / b.total) * 100) : 0;
            const statusIcon = isRun ? '<span class="pulse-dot me-2"></span>' : '';
            const rowActive = b.id === activeBroadcastId ? 'active-row' : '';

            // Tombol fungsi utama (icon-only untuk draft)
            let mainButton = '';
            if (isDraft) {
                mainButton = `<button class="btn btn-sm btn-wa rounded-pill btn-icon-mini me-1" onclick="openContactPickModal(${b.id})" title="Pilih Kontak & Kirim">
                    <i class="bi bi-person-check"></i>
                </button>`;
            } else {
                mainButton = `
                    <button class="btn btn-sm btn-light border shadow-sm rounded-pill me-1" onclick="showBroadcastDetail(${b.id})" title="Lihat Detail">
                        <i class="bi bi-eye"></i>
                    </button>
                    ${isRun ? `<button class="btn btn-sm btn-outline-danger shadow-sm rounded-pill me-1" onclick="askStopBroadcast(${b.id})" title="Hentikan"><i class="bi bi-stop-fill"></i></button>` : ''}
                `;
            }

            // Tombol tambahan baru: Tambah Kontak, Ubah, Hapus — ikon minimalis
            const addContactBtn = !isDraft
                ? `<button class="btn btn-sm btn-light border shadow-sm rounded-pill btn-icon-mini me-1" onclick="openAddContactModal(${b.id})" title="Tambah Kontak">
                        <i class="bi bi-person-plus"></i>
                   </button>`
                : '';

            const editBtn = `<button class="btn btn-sm btn-light border shadow-sm rounded-pill btn-icon-mini me-1" onclick="openEditModal(${b.id})" title="Ubah Broadcast">
                        <i class="bi bi-pencil"></i>
                   </button>`;

            const deleteBtn = `<button class="btn btn-sm btn-light border shadow-sm rounded-pill btn-icon-mini text-danger" onclick="askDeleteBroadcast(${b.id})" title="Hapus Broadcast">
                        <i class="bi bi-trash"></i>
                   </button>`;

            return `
                <tr class="broadcast-row ${rowActive}">
                    <td class="fw-bold text-dark">${b.name}</td>
                    <td class="text-center fw-medium">${b.total} <i class="bi bi-person text-muted"></i></td>
                    <td class="text-center text-muted">${b.delay}s</td>
                    <td>
                        ${isDraft
                            ? '<span class="text-muted small">Belum ada kontak</span>'
                            : `<div class="d-flex align-items-center gap-2">
                                <div class="mini-progress flex-grow-1"><div class="mini-progress-fill ${isRun ? 'bg-primary' : 'bg-success'}" style="width:${pct}%"></div></div>
                                <small class="text-muted fw-bold" style="min-width:35px">${pct}%</small>
                            </div>`
                        }
                    </td>
                    <td class="text-center">
                        <span class="badge rounded-pill px-3 py-2 ${badgeClass}">${statusIcon}${b.status}</span>
                    </td>
                    <td class="text-end">${mainButton}${addContactBtn}${editBtn}${deleteBtn}</td>
                </tr>
            `;
        }).join('');
    }

    function renderStats() {
        document.getElementById('statTotalBroadcast').textContent = broadcasts.length;
        document.getElementById('statSuccess').textContent = broadcasts.reduce((s, b) => s + b.success, 0);
        document.getElementById('statFailed').textContent = broadcasts.reduce((s, b) => s + b.failed, 0);
        document.getElementById('statPending').textContent = broadcasts.reduce((s, b) => s + b.pending, 0);
    }

    // ================= Proses Kirim =================
    function startBroadcast(id) {
        const broadcast = broadcasts.find(b => b.id === id);
        if (!broadcast || broadcast.status !== 'Draft') return;
        broadcast.status = 'Running';
        continueBroadcastLoop(id);
    }

    // Loop pengiriman — dipakai baik untuk kirim awal maupun lanjutan setelah tambah kontak
    function continueBroadcastLoop(id) {
        const broadcast = broadcasts.find(b => b.id === id);
        if (!broadcast) return;
        if (broadcast._looping) return; // cegah loop dobel kalau sudah berjalan
        broadcast._looping = true;

        function sendNext() {
            if (broadcast.status !== 'Running') {
                broadcast._looping = false;
                renderBroadcasts();
                return;
            }

            const next = broadcast.details.find(d => d.status === 'Pending');
            if (!next) {
                broadcast._looping = false;
                broadcast.status = 'Selesai';
                renderBroadcasts();
                if (activeBroadcastId === id) showBroadcastDetail(id);
                showToast(`<b>Selesai!</b> "${broadcast.name}" berhasil dikirim (${broadcast.success} Sukses, ${broadcast.failed} Gagal).`, 'success');
                return;
            }

            setTimeout(() => {
                const isSuccess = Math.random() > 0.15;
                next.status = isSuccess ? 'Berhasil' : 'Gagal';
                next.error = isSuccess ? null : 'Nomor tidak terdaftar / Offline.';
                broadcast.success += isSuccess ? 1 : 0;
                broadcast.failed += isSuccess ? 0 : 1;
                broadcast.pending -= 1;

                renderBroadcasts();
                if (activeBroadcastId === id) showBroadcastDetail(id);
                sendNext();
            }, broadcast.delay * 100); // CATATAN: 100ms agar simulasi cepat. Ubah ke 1000 untuk real time.
        }

        renderBroadcasts();
        sendNext();
    }

    function askStopBroadcast(id) {
        pendingStopId = id;
        openModal('stopModal');
    }

    document.getElementById('confirmStopBtn').addEventListener('click', () => {
        const broadcast = broadcasts.find(b => b.id === pendingStopId);
        if (broadcast) {
            broadcast.status = 'Berhenti';
            renderBroadcasts();
            if (activeBroadcastId === pendingStopId) showBroadcastDetail(pendingStopId);
            showToast(`<i class="bi bi-info-circle-fill me-2"></i>Pengiriman "${broadcast.name}" telah dihentikan.`, 'dark');
        }
        closeModal('stopModal');
        pendingStopId = null;
    });

    // ================= Hapus Broadcast =================
    function askDeleteBroadcast(id) {
        const broadcast = broadcasts.find(b => b.id === id);
        if (!broadcast) return;
        pendingDeleteId = id;
        document.getElementById('deleteBroadcastName').textContent = broadcast.name;
        openModal('deleteBroadcastModal');
    }

    // DIPERBAIKI: sebelumnya cuma menghapus dari array JS lokal (broadcasts.filter(...)),
    // sehingga data terlihat hilang di tampilan tapi TIDAK PERNAH terhapus dari database.
    // Sekarang benar-benar memanggil endpoint DELETE /broadcast/{id} ke server, baru refresh
    // data dari server (fetchBroadcasts) supaya tampilan selalu sinkron dengan database.
    document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
        const deleteBtn = document.getElementById('confirmDeleteBtn');
        if (deleteBtn.disabled) return; // cegah klik dobel

        const broadcast = broadcasts.find(b => b.id === pendingDeleteId);
        if (!broadcast) {
            closeModal('deleteBroadcastModal');
            pendingDeleteId = null;
            return;
        }

        deleteBtn.disabled = true;
        const originalHtml = deleteBtn.innerHTML;
        deleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Menghapus...';

        (async () => {
            try {
                await deleteBroadcastAPI(pendingDeleteId);
                await fetchBroadcasts(); // ambil ulang data terbaru dari server (bukan filter manual di JS)

                if (activeBroadcastId === pendingDeleteId) {
                    activeBroadcastId = null;
                    detailBroadcastName.textContent = 'Belum ada yang dipilih';
                    detailBroadcastName.className = 'badge bg-light text-dark border';
                    activeBroadcastDetails.innerHTML = `
                        <div class="empty-state">
                            <i class="bi bi-cursor"></i>
                            <h6 class="fw-bold">Pilih Riwayat Broadcast</h6>
                            <p class="mb-0">Klik tombol "Detail" pada tabel di atas untuk memantau status per kontak.</p>
                        </div>`;
                }

                showToast(`<i class="bi bi-trash3-fill me-2"></i>Broadcast <b>${broadcast.name}</b> telah dihapus.`, 'dark');
            } catch (err) {
                console.error('delete broadcast', err);
                showToast('<i class="bi bi-exclamation-triangle-fill me-2"></i>Gagal menghapus broadcast dari server.', 'warning');
            } finally {
                deleteBtn.disabled = false;
                deleteBtn.innerHTML = originalHtml;
                closeModal('deleteBroadcastModal');
                pendingDeleteId = null;
            }
        })();
    });

    // ================= Detail Broadcast =================
    function showBroadcastDetail(id) {
        const broadcast = broadcasts.find(b => b.id === id);
        if (!broadcast) return;
        activeBroadcastId = id;

        detailBroadcastName.innerHTML = `Kampanye: <b>${broadcast.name}</b>`;
        detailBroadcastName.className = "badge bg-dark-subtle text-dark border px-3 py-2";

        renderBroadcasts();

        const rows = broadcast.details.map((d, index) => {
            const badgeClass = d.status === 'Berhasil' ? 'bg-success-subtle text-success'
                : d.status === 'Pending' ? 'bg-warning-subtle text-warning'
                : 'bg-danger-subtle text-danger';
            const icon = d.status === 'Berhasil' ? 'bi-check2-all'
                : d.status === 'Pending' ? 'bi-clock-history'
                : 'bi-x-octagon';
            const errorText = d.error ? `<div class="text-danger small mt-1"><i class="bi bi-exclamation-triangle me-1"></i>${d.error}</div>` : '';

            return `
                <tr class="${d.status === 'Berhasil' ? '' : d.status === 'Gagal' ? 'table-danger border-danger' : 'table-light text-muted'}">
                    <td class="text-center text-muted small">${index + 1}</td>
                    <td class="fw-medium">${d.name}</td>
                    <td style="font-family: monospace;">${d.wa}</td>
                    <td>
                        <span class="badge rounded-pill px-3 py-2 ${badgeClass} border"><i class="bi ${icon} fs-6 me-1"></i> ${d.status}</span>
                        ${errorText}
                    </td>
                </tr>
            `;
        }).join('');

        const pct = broadcast.total ? Math.round(((broadcast.success + broadcast.failed) / broadcast.total) * 100) : 0;
        const activeColor = broadcast.status === 'Running' ? 'bg-primary pulse-dot d-inline-block p-0 me-2' : '';

        activeBroadcastDetails.innerHTML = `
            <div class="card bg-light border-0 rounded-4 mb-4">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold text-muted"><span class="${activeColor}"></span> Progress Pengiriman</span>
                        <span class="fw-bold text-dark">${broadcast.success + broadcast.failed} / ${broadcast.total} (${pct}%)</span>
                    </div>
                    <div class="mini-progress bg-secondary bg-opacity-25" style="height: 10px;">
                        <div class="mini-progress-fill ${broadcast.status === 'Running' ? 'bg-primary' : 'bg-success'}" style="width:${pct}%"></div>
                    </div>
                </div>
            </div>

            <div class="table-responsive border rounded-4 custom-scrollbar" style="max-height: 400px; overflow-y: auto;">
                <table class="table table-borderless table-hover align-middle mb-0">
                    <thead class="table-light position-sticky top-0 shadow-sm" style="z-index: 1;">
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th>Nama Kontak</th>
                            <th>Nomor WhatsApp</th>
                            <th>Status Pengiriman</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>
        `;
    }

    // Init: load data from API then render
    (async function initApp() {
        await fetchContacts();
        await fetchBroadcasts();
        // ensure UI shows something
        renderBroadcasts();
         broadcasts
            .filter(b => b.status === 'Running')
            .forEach(b => sendNextLoop(b.id));
    })();
</script>
@endsection