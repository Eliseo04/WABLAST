@extends('layout.Index')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<title>WAZAP | Manajemen Kontak</title>

<style>
    /* Variabel Warna Tema WhatsApp */
    :root {
        --wa-green: #25D366;
        --wa-dark: #128C7E;
        --wa-light: #dcf8c6;
        --bg-gray: #f8fafc;
    }

    /* Custom Scrollbar */
    .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    /* Tombol Tema WA */
    .btn-wa { background-color: var(--wa-green); color: white; border: none; font-weight: 600; }
    .btn-wa:hover, .btn-wa:focus { background-color: var(--wa-dark); color: white; }
    .btn-outline-wa { border-color: var(--wa-green); color: var(--wa-dark); }
    .btn-outline-wa:hover { background-color: var(--wa-green); color: white; }

    /* Avatar Inisial */
    .avatar-circle {
        width: 38px; height: 38px; border-radius: 50%; background: var(--wa-light); color: var(--wa-dark);
        display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; flex-shrink: 0;
    }

    /* Tabel & Baris Animasi */
    .table-hover tbody tr:hover { background-color: #f0fdf4 !important; transition: all 0.2s ease; }
    @keyframes fadeInRow { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
    .animate-row { animation: fadeInRow 0.3s ease-out forwards; }

    /* Empty State */
    .empty-state { text-align: center; padding: 40px 20px; color: #94a3b8; }
    .empty-state i { font-size: 3.5rem; opacity: 0.5; display: block; margin-bottom: 12px; }

    /* Sticky Table Header */
    .table-sticky-header th { position: sticky; top: 0; background-color: #f8fafc; z-index: 1; border-bottom: 2px solid #e2e8f0; }

    /* Bulk Action Toolbar */
    #bulkToolbar {
        background-color: #f0fdf4;
        border: 1px solid #bbf7d0 !important;
        animation: fadeInRow 0.2s ease-out;
    }
</style>

<div class="container-fluid py-4">
    <div class="row align-items-center justify-content-between mb-4 gap-3 gap-lg-0">
        <div class="col-lg-7">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle p-3 d-flex align-items-center justify-content-center shadow-sm" style="background-color: var(--wa-light); color: var(--wa-dark); width: 54px; height: 54px;">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-1 fw-bold text-dark">Manajemen Kontak</h4>
                    <p class="text-muted mb-0 small">Kelola, tambah, dan kelompokkan daftar kontak tujuan broadcast Anda.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-5 text-lg-end">
            <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                <button class="btn btn-outline-wa shadow-sm rounded-pill px-3 fw-medium">
                    <i class="bi bi-cloud-arrow-up-fill me-2 text-success"></i>Import Excel
                </button>
                <button class="btn btn-wa shadow-sm rounded-pill px-4" onclick="openAddModal()">
                    <i class="bi bi-person-plus-fill me-2"></i>Tambah Kontak
                </button>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden bg-white">
        <div class="card-body p-4">

            <div class="row g-3 align-items-center mb-3">
                <div class="col-md-6 col-lg-4">
                    <div class="input-group shadow-sm rounded-pill overflow-hidden border">
                        <span class="input-group-text border-0 bg-white pe-1"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchKontak" class="form-control border-0 shadow-none" placeholder="Cari nama atau nomor...">
                    </div>
                </div>
                <div class="col-md-6 col-lg-8 text-md-end">
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill shadow-sm">
                        Total: <strong id="totalKontak" class="text-success ms-1">0</strong> Kontak
                    </span>
                </div>
            </div>

            {{-- ======= BULK ACTION TOOLBAR (muncul otomatis saat ada kontak dipilih) ======= --}}
            <div id="bulkToolbar" class="d-none alert d-flex align-items-center justify-content-between rounded-3 py-2 px-3 mb-3">
                <span class="fw-semibold text-dark small">
                    <i class="bi bi-check2-square me-1 text-success"></i>
                    <span id="bulkCount">0</span> kontak dipilih
                </span>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" id="btnBatalPilih">
                        Batal
                    </button>
                    <button type="button" class="btn btn-sm btn-danger rounded-pill px-3" id="btnHapusTerpilih">
                        <i class="bi bi-trash-fill me-1"></i>Hapus Terpilih
                    </button>
                </div>
            </div>

            <div class="table-responsive custom-scrollbar border rounded-3" style="max-height: 500px; overflow-y: auto;">
                <table class="table table-hover align-middle mb-0 table-borderless">
                    <thead class="table-sticky-header text-muted small text-uppercase">
                        <tr>
                            <th style="width: 50px;" class="text-center">
                                <input class="form-check-input" type="checkbox" id="checkAll">
                            </th>
                            <th>Info Kontak</th>
                            <th>Nomor WhatsApp</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyKontak">
                        </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="modalKontak" tabindex="-1" aria-labelledby="modalKontakLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <div>
                    <h5 class="modal-title fw-bold" id="modalKontakLabel">Tambah Kontak Baru</h5>
                    <p class="text-muted small mb-0">Pastikan nomor WhatsApp aktif dan valid.</p>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formKontak">
                <div class="modal-body px-4 py-4">
                    <input type="hidden" id="kontakId">
                    <div class="mb-3">
                        <label for="namaKontak" class="form-label fw-semibold small">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                            <input type="text" class="form-control border-start-0" id="namaKontak" placeholder="Masukkan nama kontak" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="waKontak" class="form-label fw-semibold small">Nomor WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-whatsapp text-muted"></i></span>
                            <input type="text" class="form-control border-start-0" id="waKontak" placeholder="Contoh: 081234567890" required>
                        </div>
                        <div class="form-text small">Gunakan format 08xxx atau +628xxx</div>
                    </div>

                </div>
                <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-wa rounded-pill px-4 fw-semibold" id="btnSimpan"><i class="bi bi-floppy-fill me-2"></i>Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal konfirmasi hapus, dipakai untuk hapus 1 kontak MAUPUN hapus banyak sekaligus --}}
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4 text-center p-4">
            <div class="text-danger mb-3">
                <i class="bi bi-exclamation-circle-fill" style="font-size: 3.5rem;"></i>
            </div>
            <h5 class="fw-bold mb-2" id="hapusTitle">Hapus Kontak?</h5>
            <p class="text-muted small mb-4" id="hapusDesc">Kontak yang dihapus tidak dapat dikembalikan. Lanjutkan?</p>
            <div class="d-flex justify-content-center gap-2">
                <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger rounded-pill px-4 fw-medium" id="confirmDelete">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-4" style="z-index: 1100;">
    <div id="liveToast" class="toast align-items-center text-bg-success border-0 shadow-lg rounded-4" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fw-medium" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let contacts = [];
    let deleteId = null;          // dipakai untuk mode hapus SATU kontak
    let deleteMode = 'single';    // 'single' atau 'bulk'
    let selectedIds = new Set();  // menyimpan id kontak yang dicentang

    const tbody = document.getElementById('tbodyKontak');
    const totalKontak = document.getElementById('totalKontak');
    const searchInput = document.getElementById('searchKontak');
    const form = document.getElementById('formKontak');
    const checkAllBox = document.getElementById('checkAll');
    const bulkToolbar = document.getElementById('bulkToolbar');
    const bulkCountEl = document.getElementById('bulkCount');
    const hapusTitleEl = document.getElementById('hapusTitle');
    const hapusDescEl = document.getElementById('hapusDesc');

    const hasBootstrap = typeof bootstrap !== 'undefined';
    const modalKontak = hasBootstrap ? new bootstrap.Modal(document.getElementById('modalKontak')) : null;
    const modalHapus = hasBootstrap ? new bootstrap.Modal(document.getElementById('modalHapus')) : null;
    const toastEl = document.getElementById('liveToast');
    const toast = hasBootstrap ? new bootstrap.Toast(toastEl, { delay: 3000 }) : null;

    function showBootstrapModal(modalInstance, elementId) {
    if (modalInstance) {
        modalInstance.show();
        } else {
            const modal = document.getElementById(elementId);
            modal.classList.add('show');
            modal.style.display = 'block';
            document.body.classList.add('modal-open');
        }
    }

    function hideBootstrapModal(modalInstance, elementId) {
        if (modalInstance) {
            modalInstance.hide();
        } else {
            const modal = document.getElementById(elementId);
            document.activeElement.blur();
            modal.classList.remove('show');
            modal.style.display = 'none';
            document.body.classList.remove('modal-open');
        }
    }

    function showToast(message, type = 'success') {
        const toastBody = document.getElementById('toastMessage');
        toastBody.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i> ${message}`;
        toastEl.className = `toast align-items-center border-0 shadow-lg rounded-4 text-bg-${type}`;
        if (toast) toast.show();
    }

    // Ambil data dari database
    async function fetchContacts() {
        const res = await fetch("{{ route('kontak.data') ?? url('Kontak/data') }}");
        contacts = await res.json();
        renderContacts();
    }

    function getFilteredContacts() {
        const keyword = searchInput.value.toLowerCase();
        return contacts.filter(item =>
            item.name.toLowerCase().includes(keyword) ||
            item.phone_number.toLowerCase().includes(keyword)
        );
    }

    function renderContacts() {
        const filtered = getFilteredContacts();
        totalKontak.textContent = filtered.length;

        if (filtered.length === 0) {
            tbody.innerHTML = `
                <tr><td colspan="4">
                    <div class="empty-state animate-row">
                        <i class="bi bi-search"></i>
                        <h6 class="fw-bold text-dark">Kontak tidak ditemukan</h6>
                        <p class="small mb-0">Coba gunakan kata kunci pencarian yang lain.</p>
                    </div>
                </td></tr>`;
            updateBulkToolbar();
            return;
        }

        // Mode seleksi aktif jika ada minimal 1 kontak yang dicentang.
        // Selama mode ini aktif, tombol Edit & Hapus per-baris disembunyikan
        // karena tidak relevan untuk edit/hapus massal.
        const isSelecting = selectedIds.size > 0;

        tbody.innerHTML = filtered.map((item, index) => {
            const initials = item.name.split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase();
            const isChecked = selectedIds.has(item.id) ? 'checked' : '';

            return `
            <tr class="animate-row border-bottom" style="animation-delay: ${index * 0.03}s;">
                <td class="text-center">
                    <input class="form-check-input row-check" type="checkbox" value="${item.id}" ${isChecked}>
                </td>
                <td>
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle">${initials}</div>
                        <div><div class="fw-bold text-dark" style="font-size: 14px;">${item.name}</div></div>
                    </div>
                </td>
                <td>
                    <span class="text-muted" style="font-family: monospace; letter-spacing: 0.5px;">
                        <i class="bi bi-whatsapp me-1 text-success opacity-75"></i>${item.phone_number}
                    </span>
                </td>
                <td class="text-end pe-4">
                    ${isSelecting ? '' : `
                    <button class="btn btn-sm btn-light text-primary rounded-circle shadow-sm me-1" onclick="editContact(${item.id})"><i class="bi bi-pencil-fill"></i></button>
                    <button class="btn btn-sm btn-light text-danger rounded-circle shadow-sm" onclick="askDelete(${item.id})"><i class="bi bi-trash-fill"></i></button>
                    `}
                </td>
            </tr>`;
        }).join('');

        updateBulkToolbar();
    }

    // Menampilkan/menyembunyikan toolbar bulk action + sinkronisasi checkbox "Check All"
    function updateBulkToolbar() {
        if (selectedIds.size > 0) {
            bulkToolbar.classList.remove('d-none');
            bulkCountEl.textContent = selectedIds.size;
        } else {
            bulkToolbar.classList.add('d-none');
        }

        const rowChecks = tbody.querySelectorAll('.row-check');
        const checkedCount = tbody.querySelectorAll('.row-check:checked').length;

        checkAllBox.checked = rowChecks.length > 0 && checkedCount === rowChecks.length;
        checkAllBox.indeterminate = checkedCount > 0 && checkedCount < rowChecks.length;
    }

    function attachFallbackDismiss(elementId) {
    if (hasBootstrap) return; // Bootstrap JS sudah handle sendiri, tidak perlu fallback
        const modal = document.getElementById(elementId);
        modal.querySelectorAll('[data-bs-dismiss="modal"]').forEach(btn => {
            btn.addEventListener('click', () => hideBootstrapModal(null, elementId));
        });
    }

    attachFallbackDismiss('modalKontak');
    attachFallbackDismiss('modalHapus');

    function openAddModal() {
        form.reset();
        document.getElementById('kontakId').value = '';
        document.getElementById('modalKontakLabel').textContent = 'Tambah Kontak Baru';
        document.getElementById('btnSimpan').innerHTML = '<i class="bi bi-floppy-fill me-2"></i>Simpan Data';
        showBootstrapModal(modalKontak, 'modalKontak');
    }

    function editContact(id) {
        const item = contacts.find(c => c.id === id);
        if (!item) return;
        document.getElementById('kontakId').value = item.id;
        document.getElementById('namaKontak').value = item.name;
        document.getElementById('waKontak').value = item.phone_number;
        document.getElementById('modalKontakLabel').textContent = 'Edit Data Kontak';
        document.getElementById('btnSimpan').innerHTML = '<i class="bi bi-pencil-square me-2"></i>Update Data';
        showBootstrapModal(modalKontak, 'modalKontak');
    }

    // Hapus SATU kontak (tombol icon di baris)
    function askDelete(id) {
        deleteMode = 'single';
        deleteId = id;
        hapusTitleEl.textContent = 'Hapus Kontak?';
        hapusDescEl.textContent = 'Kontak yang dihapus tidak dapat dikembalikan. Lanjutkan?';
        showBootstrapModal(modalHapus, 'modalHapus');
    }

    // Hapus BANYAK kontak sekaligus (tombol "Hapus Terpilih")
    function askBulkDelete() {
        if (selectedIds.size === 0) return;
        deleteMode = 'bulk';
        hapusTitleEl.textContent = 'Hapus Kontak Terpilih?';
        hapusDescEl.textContent = `${selectedIds.size} kontak yang dipilih akan dihapus permanen. Lanjutkan?`;
        showBootstrapModal(modalHapus, 'modalHapus');
    }

    // Submit Tambah / Edit -> kirim ke server
    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const id = document.getElementById('kontakId').value;
        const name = document.getElementById('namaKontak').value.trim();
        const phone_number = document.getElementById('waKontak').value.trim();

        if (!name || !phone_number) return;

        const url = id ? `Kontak/${id}` : 'Kontak';
        const method = id ? 'PUT' : 'POST';

        const res = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ name, phone_number }),
        });

        if (!res.ok) {
            showToast('Gagal menyimpan data, cek kembali isian.', 'danger');
            return;
        }

        showToast(id ? `Kontak <b>${name}</b> berhasil diperbarui!` : `Kontak <b>${name}</b> berhasil ditambahkan!`);
        hideBootstrapModal(modalKontak, 'modalKontak');
        fetchContacts();
    });

    // Konfirmasi hapus -> menangani mode SINGLE maupun BULK
    document.getElementById('confirmDelete').addEventListener('click', async function () {
        if (deleteMode === 'bulk') {
            if (selectedIds.size === 0) return;
            const ids = Array.from(selectedIds);

            const res = await fetch("{{ route('kontak.bulk-destroy') ?? url('Kontak/bulk-destroy') }}", {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ ids }),
            });

            if (!res.ok) {
                showToast('Gagal menghapus kontak terpilih.', 'danger');
                return;
            }

            hideBootstrapModal(modalHapus, 'modalHapus');
            showToast(`${ids.length} kontak berhasil dihapus.`, 'danger');
            selectedIds.clear();
            fetchContacts();
            return;
        }

        // Mode single (hapus 1 kontak)
        if (deleteId === null) return;
        const itemToDelete = contacts.find(c => c.id === deleteId);

        await fetch(`Kontak/${deleteId}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken },
        });

        hideBootstrapModal(modalHapus, 'modalHapus');
        showToast(`Kontak <b>${itemToDelete.name}</b> telah dihapus.`, 'danger');
        deleteId = null;
        fetchContacts();
    });

    // Klik "Hapus Terpilih" di toolbar
    document.getElementById('btnHapusTerpilih').addEventListener('click', askBulkDelete);

    // Klik "Batal" di toolbar -> keluar dari mode seleksi
    document.getElementById('btnBatalPilih').addEventListener('click', function () {
        selectedIds.clear();
        renderContacts();
    });

    searchInput.addEventListener('input', renderContacts);

    // Centang/uncentang SATU checkbox baris (delegasi karena tbody di-render ulang)
    tbody.addEventListener('change', function (e) {
        if (!e.target.classList.contains('row-check')) return;
        const id = parseInt(e.target.value, 10);
        if (e.target.checked) {
            selectedIds.add(id);
        } else {
            selectedIds.delete(id);
        }
        renderContacts();
    });

    // Centang/uncentang SEMUA (hanya untuk kontak yang sedang tampil/terfilter)
    checkAllBox.addEventListener('change', function (e) {
        const filteredIds = getFilteredContacts().map(c => c.id);
        if (e.target.checked) {
            filteredIds.forEach(id => selectedIds.add(id));
        } else {
            filteredIds.forEach(id => selectedIds.delete(id));
        }
        renderContacts();
    });

    // Ambil data pertama kali halaman dibuka
    fetchContacts();
</script>
@endsection