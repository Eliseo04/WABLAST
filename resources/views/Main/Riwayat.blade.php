@extends('layout.Index')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<title>WABLAST | Riwayat</title>

<style>
    .riwayat-shell { padding: 24px 0 40px; }

    .riwayat-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
    .riwayat-title h2 { margin: 0; font-size: 1.6rem; font-weight: 700; color: #14213d; }
    .riwayat-title p { margin: 4px 0 0; color: #64748b; }

    .riwayat-card {
        border: 0; border-radius: 20px;
        box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
        background: linear-gradient(145deg, #ffffff, #f8fbff);
    }

    .riwayat-stat {
        border-radius: 18px; padding: 18px; min-height: 110px;
        background: linear-gradient(135deg, #f8fbff, #eef4ff);
        border: 1px solid rgba(37, 99, 235, 0.08);
        position: relative; overflow: hidden;
    }
    .riwayat-stat .icon-bg { position: absolute; right: -8px; bottom: -12px; font-size: 3.5rem; opacity: .06; }
    .riwayat-stat .label { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.06em; color: #64748b; font-weight: 600; }
    .riwayat-stat .value { font-size: 1.5rem; font-weight: 700; color: #14213d; margin-top: 6px; }

    .filter-bar {
        display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 20px;
    }
    .search-box {
        border: 1px solid #e2e8f0; border-radius: 999px; overflow: hidden;
        display: flex; align-items: center; background: #fff; flex: 1; min-width: 220px;
    }
    .search-box i { padding: 0 10px; color: #94a3b8; }
    .search-box input { border: none; outline: none; padding: 8px 8px 8px 0; width: 100%; font-size: 0.88rem; }

    .status-tabs { background: #eef1f6; padding: 4px; border-radius: 999px; display: inline-flex; gap: 2px; }
    .status-tabs button {
        border: none; background: transparent; padding: 7px 14px; border-radius: 999px;
        font-size: 0.82rem; font-weight: 600; color: #64748b; transition: all .2s ease;
    }
    .status-tabs button:hover:not(.active) { background: rgba(37, 211, 102, 0.12); color: #15803d; }
    .status-tabs button.active { background: linear-gradient(135deg, #25d366, #128c7e); color: #fff; box-shadow: 0 4px 12px rgba(37, 211, 102, .25); }

    .date-range input { border: 1px solid #e2e8f0; border-radius: 10px; padding: 7px 10px; font-size: 0.85rem; }

    .table thead th {
        border-bottom: 1px solid #e2e8f0; color: #64748b; font-size: 0.78rem;
        text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap;
    }
    .table tbody td { padding-top: 14px; padding-bottom: 14px; color: #334155; vertical-align: top; }

    .badge-status { padding: 6px 10px; border-radius: 999px; font-weight: 600; font-size: 0.78rem; white-space: nowrap; }
    .badge-selesai { background: #dcfce7; color: #15803d; }
    .badge-berhenti { background: #f1f5f9; color: #475569; }
    .badge-berjalan { background: #dbeafe; color: #1d4ed8; }

    .broadcast-name { font-weight: 700; color: #14213d; }
    .broadcast-preview {
        font-size: 0.8rem; color: #94a3b8; margin-top: 2px; max-width: 260px;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .time-block { font-size: 0.82rem; }
    .time-block .label { color: #94a3b8; }
    .success-rate-bar { width: 90px; height: 6px; border-radius: 6px; background: #e2e8f0; overflow: hidden; margin-top: 4px; }
    .success-rate-fill { height: 100%; background: #22c55e; }

    .btn-icon-mini {
        width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center;
        justify-content: center; font-size: 13px; border-radius: 999px;
        border: 1px solid #e2e8f0; background: #fff; color: #475569;
    }
    .btn-icon-mini:hover { background: #f1f5f9; }

    .detail-panel {
        background: #f8fbff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px;
        display: none;
    }
    .detail-panel.show { display: block; }

    .detail-filter-tabs { display: inline-flex; gap: 4px; background: #eef1f6; padding: 3px; border-radius: 999px; margin-bottom: 14px; }
    .detail-filter-tabs button {
        border: none; background: transparent; padding: 5px 12px; border-radius: 999px;
        font-size: 0.76rem; font-weight: 600; color: #64748b;
    }
    .detail-filter-tabs button.active { background: #fff; color: #14213d; box-shadow: 0 1px 4px rgba(0,0,0,.1); }

    .detail-item {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 14px; border-radius: 12px; background: #fff; margin-bottom: 8px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
    }
    .detail-item .dname { font-weight: 600; color: #14213d; font-size: 0.86rem; }
    .detail-item .dnumber { font-family: monospace; color: #64748b; font-size: 0.8rem; }
    .detail-item .dtime { color: #94a3b8; font-size: 0.75rem; }
    .detail-item .derror { color: #dc2626; font-size: 0.75rem; margin-top: 2px; }

    .empty-state { text-align: center; padding: 48px 24px; color: #94a3b8; }
    .empty-state i { font-size: 3rem; opacity: .3; display: block; margin-bottom: 12px; }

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

<div class="container-fluid riwayat-shell">
    <div class="riwayat-header">
        <div class="riwayat-title">
            <h2>Riwayat Broadcast</h2>
            <p>Daftar lengkap semua pengiriman broadcast beserta detail statusnya.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="riwayat-stat">
                <i class="bi bi-megaphone-fill icon-bg"></i>
                <div class="label">Total Broadcast</div>
                <div class="value" id="statTotalBroadcast">0</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="riwayat-stat">
                <i class="bi bi-check-circle-fill icon-bg"></i>
                <div class="label">Total Berhasil</div>
                <div class="value" id="statTotalSuccess">0</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="riwayat-stat">
                <i class="bi bi-x-circle-fill icon-bg"></i>
                <div class="label">Total Gagal</div>
                <div class="value" id="statTotalFailed">0</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="riwayat-stat">
                <i class="bi bi-graph-up icon-bg"></i>
                <div class="label">Success Rate Rata-rata</div>
                <div class="value" id="statAvgSuccessRate">0%</div>
            </div>
        </div>
    </div>

    <div class="card riwayat-card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 class="mb-0">Daftar Riwayat</h5>
                <span class="text-muted small">Klik "Detail" untuk melihat status per nomor</span>
            </div>

            <div class="filter-bar">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari nama broadcast...">
                </div>
                <div class="status-tabs" id="statusTabs">
                    <button type="button" class="active" data-status="all">Semua</button>
                    <button type="button" data-status="Selesai">Selesai</button>
                    <button type="button" data-status="Berjalan">Berjalan</button>
                    <button type="button" data-status="Berhenti">Berhenti</button>
                </div>
                <div class="date-range d-flex align-items-center gap-2">
                    <input type="date" id="dateFrom">
                    <span class="text-muted small">s/d</span>
                    <input type="date" id="dateTo">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Broadcast</th>
                            <th>Waktu</th>
                            <th class="text-center">Delay</th>
                            <th class="text-center">Kontak</th>
                            <th class="text-center">Berhasil</th>
                            <th class="text-center">Gagal</th>
                            <th>Success Rate</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="riwayatTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="toastStack"></div>

<script>
    // ================= Data Dummy (nanti diganti data asli dari controller) =================
    const history = [
        {
            id: 1,
            name: 'Promo Akhir Bulan',
            message: 'Diskon spesial akhir bulan, buruan checkout sebelum kehabisan stok ya kak!',
            delay: 30,
            status: 'Selesai',
            startedAt: '2026-07-17 09:30:00',
            finishedAt: '2026-07-17 09:52:10',
            total: 132,
            success: 128,
            failed: 4,
            details: [
                { name: 'Budi Santoso', wa: '0812 3456 7890', status: 'Berhasil', sentAt: '09:30:12', error: null },
                { name: 'Dewi Lestari', wa: '0813 1112 1314', status: 'Berhasil', sentAt: '09:30:42', error: null },
                { name: 'Rahmat Hidayat', wa: '0857 0000 1111', status: 'Gagal', sentAt: '09:31:12', error: 'Nomor tidak terdaftar di WhatsApp' },
                { name: 'Siti Aisyah', wa: '0812 5555 4444', status: 'Gagal', sentAt: '09:31:42', error: 'Koneksi terputus saat pengiriman' },
            ]
        },
        {
            id: 2,
            name: 'Reminder Pembayaran',
            message: 'Halo kak, jangan lupa untuk menyelesaikan pembayaran sebelum tanggal jatuh tempo.',
            delay: 60,
            status: 'Selesai',
            startedAt: '2026-07-16 18:15:00',
            finishedAt: '2026-07-16 19:03:20',
            total: 94,
            success: 92,
            failed: 2,
            details: [
                { name: 'Ahmad Fauzi', wa: '0819 7777 8888', status: 'Berhasil', sentAt: '18:15:30', error: null },
                { name: 'Rina Wulandari', wa: '0822 4444 5555', status: 'Gagal', sentAt: '18:16:30', error: 'Nomor tidak terdaftar di WhatsApp' },
            ]
        },
        {
            id: 3,
            name: 'Info Maintenance Sistem',
            message: 'Sistem akan mengalami maintenance pada pukul 22.00 - 24.00 WIB. Mohon maaf atas ketidaknyamanannya.',
            delay: 30,
            status: 'Berhenti',
            startedAt: '2026-07-15 20:45:00',
            finishedAt: null,
            total: 980,
            success: 640,
            failed: 15,
            details: [
                { name: 'Tono Pratama', wa: '0896 1234 5678', status: 'Berhasil', sentAt: '20:45:30', error: null },
                { name: 'Arif Rahman', wa: '0899 1111 2222', status: 'Gagal', sentAt: '20:46:00', error: 'Koneksi terputus saat pengiriman' },
            ]
        },
        {
            id: 4,
            name: 'Broadcast Testimoni',
            message: 'Yuk share pengalaman kamu setelah pakai produk kami, testimoni terbaik dapat hadiah menarik!',
            delay: 30,
            status: 'Berjalan',
            startedAt: '2026-07-19 10:05:00',
            finishedAt: null,
            total: 75,
            success: 40,
            failed: 1,
            details: [
                { name: 'Wulan Sari', wa: '0813 9999 8888', status: 'Berhasil', sentAt: '10:05:30', error: null },
                { name: 'Fajar Nugroho', wa: '0812 1111 3333', status: 'Gagal', sentAt: '10:06:00', error: 'Nomor tidak terdaftar di WhatsApp' },
            ]
        },
    ];

    let searchTerm = '';
    let statusFilter = 'all';
    let dateFrom = '';
    let dateTo = '';
    let openDetailId = null;
    let detailFilter = {}; // { [broadcastId]: 'all' | 'Berhasil' | 'Gagal' }

    const tbody = document.getElementById('riwayatTableBody');

    // ================= Toast =================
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
        }, 3500);
    }

    // ================= Helper =================
    function formatDateTime(dt) {
        if (!dt) return '-';
        const d = new Date(dt.replace(' ', 'T'));
        return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) +
            ', ' + d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    }

    function timeOnly(dt) {
        if (!dt) return '-';
        const d = new Date(dt.replace(' ', 'T'));
        return d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    }

    function statusBadgeClass(status) {
        return status === 'Selesai' ? 'badge-selesai' : status === 'Berhenti' ? 'badge-berhenti' : 'badge-berjalan';
    }

    function successRate(item) {
        return item.total ? Math.round((item.success / item.total) * 100) : 0;
    }

    // ================= Render Stats =================
    function renderStats() {
        const totalBroadcast = history.length;
        const totalSuccess = history.reduce((s, h) => s + h.success, 0);
        const totalFailed = history.reduce((s, h) => s + h.failed, 0);
        const avgRate = history.length
            ? Math.round(history.reduce((s, h) => s + successRate(h), 0) / history.length)
            : 0;

        document.getElementById('statTotalBroadcast').textContent = totalBroadcast;
        document.getElementById('statTotalSuccess').textContent = totalSuccess.toLocaleString('id-ID');
        document.getElementById('statTotalFailed').textContent = totalFailed.toLocaleString('id-ID');
        document.getElementById('statAvgSuccessRate').textContent = avgRate + '%';
    }

    // ================= Filter =================
    function getFilteredHistory() {
        return history.filter(item => {
            const matchSearch = item.name.toLowerCase().includes(searchTerm.toLowerCase());
            const matchStatus = statusFilter === 'all' || item.status === statusFilter;

            let matchDate = true;
            if (dateFrom) matchDate = matchDate && item.startedAt >= dateFrom;
            if (dateTo) matchDate = matchDate && item.startedAt <= dateTo + ' 23:59:59';

            return matchSearch && matchStatus && matchDate;
        });
    }

    // ================= Render Tabel =================
    function renderTable() {
        renderStats();
        const filtered = getFilteredHistory();

        if (!filtered.length) {
            tbody.innerHTML = `
                <tr><td colspan="9">
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <h6 class="fw-bold text-dark">Tidak ada riwayat ditemukan</h6>
                        <p class="small mb-0">Coba ubah kata kunci pencarian atau filter yang digunakan.</p>
                    </div>
                </td></tr>`;
            return;
        }

        tbody.innerHTML = filtered.map(item => {
            const rate = successRate(item);
            const isOpen = openDetailId === item.id;

            return `
                <tr>
                    <td>
                        <div class="broadcast-name">${item.name}</div>
                        <div class="broadcast-preview" title="${item.message}">${item.message}</div>
                    </td>
                    <td>
                        <div class="time-block"><span class="label">Mulai:</span> ${formatDateTime(item.startedAt)}</div>
                        <div class="time-block"><span class="label">Selesai:</span> ${item.finishedAt ? formatDateTime(item.finishedAt) : '-'}</div>
                    </td>
                    <td class="text-center">${item.delay}s</td>
                    <td class="text-center fw-semibold">${item.total}</td>
                    <td class="text-center"><span class="badge-status bg-success-subtle text-success">${item.success}</span></td>
                    <td class="text-center"><span class="badge-status bg-danger-subtle text-danger">${item.failed}</span></td>
                    <td>
                        <div class="fw-semibold">${rate}%</div>
                        <div class="success-rate-bar"><div class="success-rate-fill" style="width:${rate}%"></div></div>
                    </td>
                    <td class="text-center">
                        <span class="badge-status ${statusBadgeClass(item.status)}">${item.status}</span>
                    </td>
                    <td class="text-end">
                        <button class="btn-icon-mini me-1" onclick="toggleDetail(${item.id})" title="Lihat Detail">
                            <i class="bi bi-${isOpen ? 'chevron-up' : 'chevron-down'}"></i>
                        </button>
                        <button class="btn-icon-mini me-1" onclick="exportCsv(${item.id})" title="Export CSV">
                            <i class="bi bi-file-earmark-arrow-down"></i>
                        </button>
                        <button class="btn-icon-mini" onclick="duplicateBroadcast(${item.id})" title="Duplikat Broadcast">
                            <i class="bi bi-copy"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td colspan="9" style="padding: 0 0 ${isOpen ? '16' : '0'}px 0; border: none;">
                        <div class="detail-panel ${isOpen ? 'show' : ''}" id="detailPanel-${item.id}">
                            ${isOpen ? renderDetailContent(item) : ''}
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // ================= Detail per Broadcast =================
    function renderDetailContent(item) {
        const currentFilter = detailFilter[item.id] || 'all';
        const filteredDetails = currentFilter === 'all'
            ? item.details
            : item.details.filter(d => d.status === currentFilter);

        const rows = filteredDetails.length
            ? filteredDetails.map(d => `
                <div class="detail-item">
                    <div>
                        <div class="dname"><i class="bi bi-whatsapp text-success me-1"></i>${d.name}</div>
                        <div class="dnumber">${d.wa}</div>
                        ${d.error ? `<div class="derror"><i class="bi bi-exclamation-triangle me-1"></i>${d.error}</div>` : ''}
                    </div>
                    <div class="text-end">
                        <span class="badge-status ${d.status === 'Berhasil' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'}">${d.status}</span>
                        <div class="dtime mt-1"><i class="bi bi-clock me-1"></i>${d.sentAt}</div>
                        ${d.status === 'Gagal' ? `<button class="btn btn-sm btn-outline-primary rounded-pill mt-2 py-0 px-2" style="font-size:0.72rem;" onclick="retryMessage(${item.id}, '${d.wa}')"><i class="bi bi-arrow-clockwise me-1"></i>Retry</button>` : ''}
                    </div>
                </div>
            `).join('')
            : `<div class="text-muted small text-center py-3">Tidak ada nomor dengan status ini.</div>`;

        return `
            <div class="fw-semibold mb-2">Daftar Nomor &amp; Status</div>
            <div class="detail-filter-tabs">
                <button type="button" class="${currentFilter === 'all' ? 'active' : ''}" onclick="setDetailFilter(${item.id}, 'all')">Semua (${item.details.length})</button>
                <button type="button" class="${currentFilter === 'Berhasil' ? 'active' : ''}" onclick="setDetailFilter(${item.id}, 'Berhasil')">Berhasil (${item.details.filter(d => d.status === 'Berhasil').length})</button>
                <button type="button" class="${currentFilter === 'Gagal' ? 'active' : ''}" onclick="setDetailFilter(${item.id}, 'Gagal')">Gagal (${item.details.filter(d => d.status === 'Gagal').length})</button>
            </div>
            <div class="row g-2">
                ${rows}
            </div>
        `;
    }

    function toggleDetail(id) {
        openDetailId = openDetailId === id ? null : id;
        renderTable();
    }

    function setDetailFilter(id, filter) {
        detailFilter[id] = filter;
        renderTable();
    }

    // ================= Aksi: Retry, Export, Duplikat =================
    function retryMessage(broadcastId, number) {
        showToast(`<i class="bi bi-arrow-clockwise me-2"></i>Mengirim ulang pesan ke <b>${number}</b>...`, 'success');
        // TODO: panggil endpoint retry pesan gagal ke backend, lalu update status di sini
    }

    function exportCsv(id) {
        const item = history.find(h => h.id === id);
        if (!item) return;

        let csv = 'Nama,Nomor WhatsApp,Status,Waktu Terkirim,Keterangan\n';
        item.details.forEach(d => {
            csv += `"${d.name}","${d.wa}","${d.status}","${d.sentAt}","${d.error || '-'}"\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `riwayat-${item.name.replace(/\s+/g, '_').toLowerCase()}.csv`;
        link.click();
        URL.revokeObjectURL(url);

        showToast(`<i class="bi bi-file-earmark-arrow-down me-2"></i>Export CSV untuk <b>${item.name}</b> berhasil diunduh.`, 'success');
    }

    function duplicateBroadcast(id) {
        const item = history.find(h => h.id === id);
        if (!item) return;
        showToast(`<i class="bi bi-copy me-2"></i>Membuat broadcast baru berdasarkan <b>${item.name}</b>...`, 'success');
        // TODO: redirect ke halaman Broadcast dengan pesan & delay sudah terisi otomatis
        // window.location.href = `/broadcast?duplicate_from=${id}`;
    }

    // ================= Filter Listener =================
    document.getElementById('searchInput').addEventListener('input', e => {
        searchTerm = e.target.value;
        renderTable();
    });

    document.querySelectorAll('#statusTabs button').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#statusTabs button').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            statusFilter = btn.dataset.status;
            renderTable();
        });
    });

    document.getElementById('dateFrom').addEventListener('change', e => {
        dateFrom = e.target.value;
        renderTable();
    });
    document.getElementById('dateTo').addEventListener('change', e => {
        dateTo = e.target.value;
        renderTable();
    });

    // Init
    renderTable();
</script>
@endsection