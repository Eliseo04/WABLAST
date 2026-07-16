@extends('layout.Index')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<title>WABLAST | Kontak</title>

<div class="container-fluid py-4">
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 p-3 text-success">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-1">Kontak</h4>
                    <p class="text-muted mb-0">Kelola daftar kontak untuk kebutuhan broadcast WhatsApp dengan cepat.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mt-3 mt-lg-0">
            <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                <button class="btn btn-primary btn-lg shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-person-plus-fill me-2"></i>Tambah kontak
                </button>
                <button class="btn btn-outline-secondary btn-lg shadow-sm rounded-pill">
                    <i class="bi bi-file-earmark-spreadsheet me-2"></i>Import Excel / CSV
                </button>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center mb-3">
                <div class="col-md-6">
                    <div class="input-group shadow-sm rounded-pill overflow-hidden">
                        <span class="input-group-text border-0 bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchKontak" class="form-control border-0" placeholder="Cari nama atau nomor WhatsApp">
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                        <i class="bi bi-person-lines-fill me-2"></i>Total kontak: <strong id="totalKontak">0</strong>
                    </span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Nomor WhatsApp</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyKontak"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <div>
                    <h5 class="modal-title" id="modalTambahLabel">Tambah Kontak</h5>
                    <p class="text-muted small mb-0">Isi data kontak dengan lengkap.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formKontak">
                <div class="modal-body">
                    <input type="hidden" id="kontakId">
                    <div class="mb-3">
                        <label for="namaKontak" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="namaKontak" required>
                    </div>
                    <div class="mb-3">
                        <label for="waKontak" class="form-label">Nomor WhatsApp</label>
                        <input type="text" class="form-control" id="waKontak" placeholder="Contoh: +62 812 3456 7890" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title">Hapus Kontak</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Yakin ingin menghapus kontak ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Hapus</button>
            </div>
        </div>
    </div>
</div>

<script>
    const initialContacts = [
        { id: 1, name: 'Budi Santoso', wa: '+62 812 3456 7890' },
        { id: 2, name: 'Dewi Lestari', wa: '+62 813 9876 5432' },
        { id: 3, name: 'Arif Rahman', wa: '+62 814 1122 3344' }
    ];

    let contacts = [...initialContacts];
    let deleteId = null;

    const tbody = document.getElementById('tbodyKontak');
    const totalKontak = document.getElementById('totalKontak');
    const searchInput = document.getElementById('searchKontak');
    const form = document.getElementById('formKontak');
    const modalTambah = new bootstrap.Modal(document.getElementById('modalTambah'));
    const modalHapus = new bootstrap.Modal(document.getElementById('modalHapus'));

    function renderContacts() {
        const keyword = searchInput.value.toLowerCase();
        const filtered = contacts.filter(item => {
            return item.name.toLowerCase().includes(keyword) || item.wa.toLowerCase().includes(keyword);
        });

        totalKontak.textContent = filtered.length;

        if (filtered.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-4">Tidak ada kontak yang cocok.</td></tr>';
            return;
        }

        tbody.innerHTML = filtered.map(item => `
            <tr class="align-middle">
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-success bg-opacity-10 text-success p-2">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <span class="fw-semibold">${item.name}</span>
                    </div>
                </td>
                <td>
                    <span class="text-muted">${item.wa}</span>
                </td>
                <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary me-2 rounded-pill" onclick="editContact(${item.id})"><i class="bi bi-pencil-square"></i></button>
                    <button class="btn btn-sm btn-outline-danger rounded-pill" onclick="deleteContact(${item.id})"><i class="bi bi-trash"></i></button>
                </td>
            </tr>
        `).join('');
    }

    function editContact(id) {
        const item = contacts.find(c => c.id === id);
        if (!item) return;

        document.getElementById('kontakId').value = item.id;
        document.getElementById('namaKontak').value = item.name;
        document.getElementById('waKontak').value = item.wa;
        document.getElementById('modalTambahLabel').textContent = 'Edit Kontak';
        modalTambah.show();
    }

    function deleteContact(id) {
        deleteId = id;
        modalHapus.show();
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const id = Number(document.getElementById('kontakId').value);
        const name = document.getElementById('namaKontak').value.trim();
        const wa = document.getElementById('waKontak').value.trim();

        if (!name || !wa) return;

        if (id) {
            contacts = contacts.map(item => item.id === id ? { ...item, name, wa } : item);
        } else {
            contacts.push({ id: Date.now(), name, wa });
        }

        form.reset();
        document.getElementById('kontakId').value = '';
        document.getElementById('modalTambahLabel').textContent = 'Tambah Kontak';
        modalTambah.hide();
        renderContacts();
    });

    document.getElementById('confirmDelete').addEventListener('click', function () {
        if (deleteId !== null) {
            contacts = contacts.filter(item => item.id !== deleteId);
            deleteId = null;
            modalHapus.hide();
            renderContacts();
        }
    });

    searchInput.addEventListener('input', renderContacts);
    renderContacts();
</script>

@endsection
