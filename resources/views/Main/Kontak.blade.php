@extends('layout.Index')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<title>WABLAST | Manajemen Kontak</title>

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
                <button class="btn btn-outline-secondary shadow-sm rounded-pill px-3 fw-medium">
                    <i class="bi bi-cloud-arrow-up-fill me-2 text-primary"></i>Import Excel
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

            <div class="table-responsive custom-scrollbar border rounded-3" style="max-height: 500px; overflow-y: auto;">
                <table class="table table-hover align-middle mb-0 table-borderless">
                    <thead class="table-sticky-header text-muted small text-uppercase">
                        <tr>
                            <th style="width: 50px;" class="text-center">
                                <input class="form-check-input" type="checkbox" id="checkAll">
                            </th>
                            <th>Info Kontak</th>
                            <th>Nomor WhatsApp</th>
                            <th>Label/Tag</th>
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
                    <div class="mb-1">
                        <label for="labelKontak" class="form-label fw-semibold small">Label (Opsional)</label>
                        <select class="form-select" id="labelKontak">
                            <option value="Umum">Umum</option>
                            <option value="VIP">VIP</option>
                            <option value="Pelanggan Baru">Pelanggan Baru</option>
                            <option value="Keluarga">Keluarga</option>
                        </select>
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

<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4 text-center p-4">
            <div class="text-danger mb-3">
                <i class="bi bi-exclamation-circle-fill" style="font-size: 3.5rem;"></i>
            </div>
            <h5 class="fw-bold mb-2">Hapus Kontak?</h5>
            <p class="text-muted small mb-4">Kontak yang dihapus tidak dapat dikembalikan. Lanjutkan?</p>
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
    // DATA DUMMY LEBIH BANYAK & BERVARIASI
    const initialContacts = [
        { id: 1, name: 'Budi Santoso', wa: '+62 812 3456 7890', label: 'Pelanggan Baru' },
        { id: 2, name: 'Dewi Lestari', wa: '+62 813 9876 5432', label: 'VIP' },
        { id: 3, name: 'Arif Rahman', wa: '0814 1122 3344', label: 'Umum' },
        { id: 4, name: 'Siti Aisyah', wa: '+62 815 2233 4455', label: 'VIP' },
        { id: 5, name: 'Tono Pratama', wa: '0816 6677 8899', label: 'Umum' },
        { id: 6, name: 'Rina Wulandari', wa: '+62 817 9999 0000', label: 'Keluarga' },
        { id: 7, name: 'Ahmad Fauzi', wa: '0818 1234 5678', label: 'Umum' },
        { id: 8, name: 'Cynthia Monica', wa: '+62 819 8765 4321', label: 'Pelanggan Baru' },
        { id: 9, name: 'Deni Irawan', wa: '0821 1111 2222', label: 'Umum' },
        { id: 10, name: 'Eka Saputra', wa: '+62 822 3333 4444', label: 'VIP' },
        { id: 11, name: 'Fina Melati', wa: '0823 5555 6666', label: 'Pelanggan Baru' },
        { id: 12, name: 'Gilang Ramadhan', wa: '+62 852 7777 8888', label: 'Umum' },
    ];

    let contacts = [...initialContacts];
    let deleteId = null;

    // Elements
    const tbody = document.getElementById('tbodyKontak');
    const totalKontak = document.getElementById('totalKontak');
    const searchInput = document.getElementById('searchKontak');
    const form = document.getElementById('formKontak');
    
    // Modals & Toast
    const hasBootstrap = typeof bootstrap !== 'undefined';
    const modalKontak = hasBootstrap ? new bootstrap.Modal(document.getElementById('modalKontak')) : null;
    const modalHapus = hasBootstrap ? new bootstrap.Modal(document.getElementById('modalHapus')) : null;
    const toastEl = document.getElementById('liveToast');
    const toast = hasBootstrap ? new bootstrap.Toast(toastEl, { delay: 3000 }) : null;

    function showBootstrapModal(modalInstance, elementId) {
        if (modalInstance) {
            modalInstance.show();
        } else {
            document.getElementById(elementId).classList.add('show');
            document.getElementById(elementId).style.display = 'block';
            document.body.classList.add('modal-open');
        }
    }

    function hideBootstrapModal(modalInstance, elementId) {
        if (modalInstance) {
            modalInstance.hide();
        } else {
            const modal = document.getElementById(elementId);
            modal.classList.remove('show');
            modal.style.display = 'none';
            document.body.classList.remove('modal-open');
        }
    }

    function attachFallbackModalClose(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        modal.querySelectorAll('[data-bs-dismiss="modal"]').forEach(button => {
            button.addEventListener('click', () => hideBootstrapModal(null, modalId));
        });
    }

    if (!hasBootstrap) {
        attachFallbackModalClose('modalKontak');
        attachFallbackModalClose('modalHapus');
    }

    function showToast(message, type = 'success') {
        const toastBody = document.getElementById('toastMessage');
        toastBody.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i> ${message}`;
        toastEl.className = `toast align-items-center border-0 shadow-lg rounded-4 text-bg-${type}`;
        if (toast) {
            toast.show();
        } else {
            toastEl.style.display = 'block';
            setTimeout(() => toastEl.style.display = 'none', 3000);
        }
    }

    // Fungsi Render Data
    function renderContacts() {
        const keyword = searchInput.value.toLowerCase();
        const filtered = contacts.filter(item => 
            item.name.toLowerCase().includes(keyword) || 
            item.wa.toLowerCase().includes(keyword) ||
            item.label.toLowerCase().includes(keyword)
        );

        totalKontak.textContent = filtered.length;

        if (filtered.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5">
                        <div class="empty-state animate-row">
                            <i class="bi bi-search"></i>
                            <h6 class="fw-bold text-dark">Kontak tidak ditemukan</h6>
                            <p class="small mb-0">Coba gunakan kata kunci pencarian yang lain.</p>
                        </div>
                    </td>
                </tr>`;
            return;
        }

        tbody.innerHTML = filtered.map((item, index) => {
            // Membuat Inisial Nama (Misal: "Budi Santoso" -> "BS")
            const initials = item.name.split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase();
            
            // Penentuan Warna Badge Label
            let badgeBg = 'bg-secondary';
            if(item.label === 'VIP') badgeBg = 'bg-warning text-dark';
            else if(item.label === 'Pelanggan Baru') badgeBg = 'bg-primary';
            else if(item.label === 'Keluarga') badgeBg = 'bg-info text-dark';

            return `
            <tr class="animate-row border-bottom" style="animation-delay: ${index * 0.03}s;">
                <td class="text-center">
                    <input class="form-check-input" type="checkbox" value="${item.id}">
                </td>
                <td>
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle">${initials}</div>
                        <div>
                            <div class="fw-bold text-dark" style="font-size: 14px;">${item.name}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="text-muted" style="font-family: monospace; letter-spacing: 0.5px;">
                        <i class="bi bi-whatsapp me-1 text-success opacity-75"></i>${item.wa}
                    </span>
                </td>
                <td>
                    <span class="badge ${badgeBg} bg-opacity-10 border border-opacity-25 rounded-pill px-3 py-1" style="color: inherit;">
                        ${item.label}
                    </span>
                </td>
                <td class="text-end pe-4">
                    <button class="btn btn-sm btn-light text-primary rounded-circle shadow-sm me-1" onclick="editContact(${item.id})" title="Edit Kontak">
                        <i class="bi bi-pencil-fill"></i>
                    </button>
                    <button class="btn btn-sm btn-light text-danger rounded-circle shadow-sm" onclick="askDelete(${item.id})" title="Hapus Kontak">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </td>
            </tr>
        `}).join('');
    }

    // Menampilkan Toast Notifikasi
    function showToast(message, type = 'success') {
        const toastBody = document.getElementById('toastMessage');
        toastBody.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i> ${message}`;
        
        toastEl.className = `toast align-items-center border-0 shadow-lg rounded-4 text-bg-${type}`;
        if(type === 'danger') {
            toastBody.innerHTML = `<i class="bi bi-trash-fill me-2"></i> ${message}`;
        }
        
        toast.show();
    }

    // Buka Modal Tambah
    function openAddModal() {
        form.reset();
        document.getElementById('kontakId').value = '';
        document.getElementById('modalKontakLabel').textContent = 'Tambah Kontak Baru';
        document.getElementById('btnSimpan').innerHTML = '<i class="bi bi-floppy-fill me-2"></i>Simpan Data';
        showBootstrapModal(modalKontak, 'modalKontak');
    }

    // Buka Modal Edit
    function editContact(id) {
        const item = contacts.find(c => c.id === id);
        if (!item) return;

        document.getElementById('kontakId').value = item.id;
        document.getElementById('namaKontak').value = item.name;
        document.getElementById('waKontak').value = item.wa;
        
        // Set dropdown label
        const labelSelect = document.getElementById('labelKontak');
        for(let i=0; i < labelSelect.options.length; i++) {
            if(labelSelect.options[i].value === item.label) {
                labelSelect.selectedIndex = i;
                break;
            }
        }

        document.getElementById('modalKontakLabel').textContent = 'Edit Data Kontak';
        document.getElementById('btnSimpan').innerHTML = '<i class="bi bi-pencil-square me-2"></i>Update Data';
        modalKontak.show();
    }

    // Konfirmasi Hapus
    function askDelete(id) {
        deleteId = id;
        showBootstrapModal(modalHapus, 'modalHapus');
    }

    // Submit Form (Tambah / Edit)
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const id = Number(document.getElementById('kontakId').value);
        const name = document.getElementById('namaKontak').value.trim();
        const wa = document.getElementById('waKontak').value.trim();
        const label = document.getElementById('labelKontak').value;

        if (!name || !wa) return;

        if (id) {
            // Mode Edit
            contacts = contacts.map(item => item.id === id ? { ...item, name, wa, label } : item);
            showToast(`Kontak <b>${name}</b> berhasil diperbarui!`, 'success');
        } else {
            // Mode Tambah
            contacts.unshift({ id: Date.now(), name, wa, label }); // Unshift agar masuk di urutan teratas tabel
            showToast(`Kontak <b>${name}</b> berhasil ditambahkan!`, 'success');
        }

        hideBootstrapModal(modalKontak, 'modalKontak');
        renderContacts();
    });

    // Proses Hapus
    document.getElementById('confirmDelete').addEventListener('click', function () {
        if (deleteId !== null) {
            const itemToDelete = contacts.find(c => c.id === deleteId);
            contacts = contacts.filter(item => item.id !== deleteId);
            
            hideBootstrapModal(modalHapus, 'modalHapus');
            renderContacts();
            showToast(`Kontak <b>${itemToDelete.name}</b> telah dihapus.`, 'danger');
            deleteId = null;
        }
    });

    // Fitur Search
    searchInput.addEventListener('input', renderContacts);
    
    // Fitur Check All (Hanya UI)
    document.getElementById('checkAll').addEventListener('change', function(e) {
        const checkboxes = tbody.querySelectorAll('.form-check-input');
        checkboxes.forEach(cb => cb.checked = e.target.checked);
    });

    // Inisialisasi awal
    renderContacts();
</script>
@endsection