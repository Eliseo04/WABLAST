@extends('layout.Index')

@section('content')
<title>WAZAP | Profile</title>
<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
{{-- ============================================================
     PROFILE PAGE
     Halaman ini menampilkan informasi akun Administrator tunggal.
     Semua data bertanda dummy siap diganti dengan data dari Controller,
     contoh: {{ $admin->name }}, {{ $admin->email }}, dsb.
============================================================ --}}

<style>
    :root {
        --wa-green: #25D366;
        --wa-green-dark: #1DA851;
        --wa-green-soft: #E9FBEF;
        --wa-teal: #075E54;
        --wa-text-muted: #6C757D;
        --wa-border: #EEF1F0;
        --wa-radius: 16px;
    }

    .profile-page .card {
        border: 1px solid var(--wa-border);
        border-radius: var(--wa-radius);
        box-shadow: 0 2px 10px rgba(17, 24, 21, 0.04);
        transition: box-shadow .2s ease, transform .2s ease;
    }

    .profile-page .card:hover {
        box-shadow: 0 8px 24px rgba(17, 24, 21, 0.08);
    }

    /* ---------- Section 1: Profile Header ---------- */
    .profile-hero {
        background: linear-gradient(135deg, var(--wa-green-soft) 0%, #FFFFFF 55%);
    }

    .profile-avatar-wrap {
        position: relative;
        width: 96px;
        height: 96px;
        flex-shrink: 0;
    }

    .profile-avatar-wrap img {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #ffffff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .status-dot {
        position: absolute;
        bottom: 4px;
        right: 4px;
        width: 16px;
        height: 16px;
        background-color: var(--wa-green);
        border: 3px solid #ffffff;
        border-radius: 50%;
    }

    .badge-admin {
        background-color: var(--wa-teal);
        color: #fff;
        font-weight: 500;
        padding: .4em .8em;
        border-radius: 50px;
        font-size: .78rem;
    }

    .badge-active {
        background-color: var(--wa-green-soft);
        color: var(--wa-green-dark);
        font-weight: 600;
        padding: .4em .8em;
        border-radius: 50px;
        font-size: .78rem;
    }

    .badge-active i {
        font-size: .5rem;
        vertical-align: middle;
        margin-right: 4px;
    }

    .btn-wa {
        background-color: var(--wa-green);
        border-color: var(--wa-green);
        color: #fff;
        font-weight: 500;
        border-radius: 10px;
        padding: .55rem 1.2rem;
        transition: all .2s ease;
    }

    .btn-wa:hover {
        background-color: var(--wa-green-dark);
        border-color: var(--wa-green-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-wa-outline {
        background-color: #fff;
        border: 1px solid var(--wa-border);
        color: #495057;
        font-weight: 500;
        border-radius: 10px;
        padding: .55rem 1.2rem;
        transition: all .2s ease;
    }

    .btn-wa-outline:hover {
        border-color: var(--wa-green);
        color: var(--wa-green-dark);
        background-color: var(--wa-green-soft);
    }

    /* ---------- Section 2: Informasi Akun ---------- */
    .info-item {
        display: flex;
        align-items: flex-start;
        gap: .9rem;
        padding: .85rem 0;
        border-bottom: 1px dashed var(--wa-border);
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 10px;
        background-color: var(--wa-green-soft);
        color: var(--wa-green-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
    }

    .info-label {
        font-size: .78rem;
        color: var(--wa-text-muted);
        margin-bottom: 2px;
    }

    .info-value {
        font-size: .95rem;
        font-weight: 600;
        color: #212529;
        word-break: break-word;
    }

    /* ---------- Section 3: Keamanan Akun ---------- */
    .security-icon-wrap {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background-color: #FFF4E5;
        color: #E8890C;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    .password-dots {
        letter-spacing: 3px;
        font-weight: 700;
        font-size: 1.1rem;
        color: #212529;
    }

    /* ---------- Section 4: Ringkasan Aktivitas ---------- */
    .stat-card {
        border-radius: var(--wa-radius);
        padding: 1.25rem;
        border: 1px solid var(--wa-border);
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
        color: var(--wa-text-muted);
    }

    .wa-stat-icon--green {
        background-color: var(--wa-green-soft) !important;
        color: var(--wa-green-dark) !important;
    }

    .wa-stat-icon--blue {
        background-color: #E7F1FF !important;
        color: #2C6FE0 !important;
    }

    .wa-stat-icon--teal {
        background-color: #E3F7F4 !important;
        color: var(--wa-teal) !important;
    }

    .wa-stat-icon--purple {
        background-color: #F1EAFB !important;
        color: #7C4FE0 !important;
    }

    /* ---------- Section 5: Aktivitas Terakhir ---------- */
    .timeline {
        position: relative;
        padding-left: 2.6rem;
    }

    .timeline::before {
        content: "";
        position: absolute;
        left: 19px;
        top: 6px;
        bottom: 6px;
        width: 2px;
        background-color: var(--wa-border);
    }

    .timeline-item {
        position: relative;
        padding-bottom: 1.5rem;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-icon {
        position: absolute;
        left: -2.6rem;
        top: 0;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background-color: var(--wa-green-soft);
        color: var(--wa-green-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        border: 3px solid #ffffff;
        box-shadow: 0 0 0 1px var(--wa-border);
    }

    .timeline-title {
        font-weight: 600;
        font-size: .92rem;
        color: #212529;
        margin-bottom: 2px;
    }

    .timeline-time {
        font-size: .78rem;
        color: var(--wa-text-muted);
    }

    @media (max-width: 575.98px) {
        .profile-avatar-wrap { width: 80px; height: 80px; }
        .profile-avatar-wrap img { width: 80px; height: 80px; }
        .profile-hero .btn-wa { width: 100%; }
        .stat-value { font-size: 1.35rem; }
        h6.ps-4 { padding-left: 1rem !important; }
    }
</style>

<div class="profile-page">

    {{-- ================= SECTION 1: PROFILE HEADER ================= --}}
    <div class="card profile-hero mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">

                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <div class="profile-avatar-wrap">
                        <img src="{{ $admin->avatar ?? 'https://ui-avatars.com/api/?name=Admin+Wazap&background=25D366&color=fff&size=128' }}"
                             alt="Foto Profil {{ $admin->name ?? 'Admin' }}">
                        <span class="status-dot"></span>
                    </div>

                    <div>
                        <h5 class="mb-1 fw-bold">{{ $admin->name ?? 'Admin Wazap' }}</h5>
                        <p class="mb-2 text-muted small">
                            <i class="bi bi-at"></i>{{ $admin->username ?? 'admin_wazap' }}
                            &nbsp;&middot;&nbsp;
                            {{ $admin->email ?? 'admin@wazap.id' }}
                        </p>
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="badge-admin"><i class="bi bi-shield-check me-1"></i>Administrator</span>
                            <span class="badge-active"><i class="bi bi-circle-fill"></i>Active</span>
                        </div>
                    </div>
                </div>

                <div class="text-sm-end">
                    <button type="button" class="btn btn-wa" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        <i class="bi bi-pencil-square me-1"></i> Edit Profile
                    </button>
                </div>

            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- ================= SECTION 2: INFORMASI AKUN ================= --}}
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-person-vcard me-2 text-success"></i>Informasi Akun</h6>

                    <div class="row row-cols-1 row-cols-md-2">
                        <div class="col">
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-person"></i></div>
                                <div>
                                    <div class="info-label">Nama Lengkap</div>
                                    <div class="info-value">{{ $admin->name ?? 'Admin Wazap' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-at"></i></div>
                                <div>
                                    <div class="info-label">Username</div>
                                    <div class="info-value">{{ $admin->username ?? 'admin_wazap' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-envelope"></i></div>
                                <div>
                                    <div class="info-label">Email</div>
                                    <div class="info-value">{{ $admin->email ?? 'admin@wazap.id' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-telephone"></i></div>
                                <div>
                                    <div class="info-label">Nomor Telepon</div>
                                    <div class="info-value">{{ $admin->phone ?? '+62 812-3456-7890' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-calendar-check"></i></div>
                                <div>
                                    <div class="info-label">Tanggal Akun Dibuat</div>
                                    <div class="info-value">{{ $admin->created_at ?? '12 Januari 2025' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="info-item">
                                <div class="info-icon"><i class="bi bi-clock-history"></i></div>
                                <div>
                                    <div class="info-label">Login Terakhir</div>
                                    <div class="info-value">{{ $admin->last_login ?? '18 Juli 2026, 09:42' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ================= SECTION 3: KEAMANAN AKUN ================= --}}
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body p-4 d-flex flex-column">
                    <h6 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2 text-success"></i>Keamanan Akun</h6>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="security-icon-wrap">
                            <i class="bi bi-key"></i>
                        </div>
                        <div>
                            <div class="info-label mb-1">Password</div>
                            <div class="password-dots">************</div>
                        </div>
                    </div>

                    <p class="text-muted small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Demi keamanan akun, ubahlah password secara berkala.
                    </p>

                    <button type="button" class="btn btn-wa-outline mt-auto" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                        <i class="bi bi-arrow-repeat me-1"></i> Ubah Password
                    </button>
                </div>
            </div>
        </div>

        {{-- ================= SECTION 4: RINGKASAN AKTIVITAS ================= --}}
        <div class="col-12">
            <h6 class="fw-bold mb-3 mt-2 ps-4"><i class="bi bi-bar-chart-line me-2 text-success"></i>Ringkasan Aktivitas</h6>
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon wa-stat-icon--green"><i class="bi bi-send"></i></div>
                        <div class="stat-value">{{ $stats['total_broadcast'] ?? '128' }}</div>
                        <div class="stat-label">Total Broadcast</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon wa-stat-icon--blue"><i class="bi bi-people"></i></div>
                        <div class="stat-value">{{ $stats['total_kontak'] ?? '3.240' }}</div>
                        <div class="stat-label">Total Kontak</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon wa-stat-icon--teal"><i class="bi bi-check2-circle"></i></div>
                        <div class="stat-value">{{ $stats['broadcast_berhasil'] ?? '119' }}</div>
                        <div class="stat-label">Broadcast Berhasil</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon wa-stat-icon--purple"><i class="bi bi-calendar3"></i></div>
                        <div class="stat-value">{{ $stats['broadcast_bulan_ini'] ?? '24' }}</div>
                        <div class="stat-label">Broadcast Bulan Ini</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= SECTION 5: AKTIVITAS TERAKHIR ================= --}}
        <div class="col-12">
            <div class="card">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-4"><i class="bi bi-activity me-2 text-success"></i>Aktivitas Terakhir</h6>

                    <div class="timeline">
                        @php
                            $activities = $activities ?? [
                                ['icon' => 'bi-box-arrow-in-right', 'title' => 'Login ke aplikasi', 'time' => '18 Juli 2026, 09:42'],
                                ['icon' => 'bi-send', 'title' => 'Mengirim Broadcast "Promo Agustus"', 'time' => '17 Juli 2026, 15:10'],
                                ['icon' => 'bi-person-plus', 'title' => 'Menambahkan 25 Kontak baru', 'time' => '17 Juli 2026, 10:05'],
                                ['icon' => 'bi-pencil-square', 'title' => 'Mengubah Profile', 'time' => '15 Juli 2026, 20:33'],
                                ['icon' => 'bi-shield-lock', 'title' => 'Mengganti Password', 'time' => '10 Juli 2026, 08:15'],
                            ];
                        @endphp

                        @foreach ($activities as $activity)
                            <div class="timeline-item">
                                <div class="timeline-icon"><i class="bi {{ $activity['icon'] }}"></i></div>
                                <div class="timeline-title">{{ $activity['title'] }}</div>
                                <div class="timeline-time"><i class="bi bi-clock me-1"></i>{{ $activity['time'] }}</div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

{{-- ================= MODAL: EDIT PROFILE ================= --}}
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: var(--wa-radius); border:none;">
            <form action="#" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="editProfileModalLabel">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ $admin->name ?? 'Admin Wazap' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Username</label>
                        <input type="text" name="username" class="form-control" value="{{ $admin->username ?? 'admin_wazap' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $admin->email ?? 'admin@wazap.id' }}">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small text-muted">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control" value="{{ $admin->phone ?? '+62 812-3456-7890' }}">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-wa-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-wa">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL: UBAH PASSWORD ================= --}}
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: var(--wa-radius); border:none;">
            <form action="#" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="changePasswordModalLabel">Ubah Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Password Saat Ini</label>
                        <input type="password" name="current_password" class="form-control" placeholder="Masukkan password saat ini">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Password Baru</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Minimal 8 karakter">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small text-muted">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-wa-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-wa">Simpan Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Dummy JS: contoh validasi sederhana konfirmasi password baru sebelum submit.
    document.addEventListener('DOMContentLoaded', function () {
        const passwordForm = document.querySelector('#changePasswordModal form');
        if (passwordForm) {
            passwordForm.addEventListener('submit', function (e) {
                const newPassword = passwordForm.querySelector('[name="new_password"]').value;
                const confirmPassword = passwordForm.querySelector('[name="new_password_confirmation"]').value;

                if (newPassword !== confirmPassword) {
                    e.preventDefault();
                    alert('Konfirmasi password baru tidak sama. Silakan periksa kembali.');
                }
            });
        }
    });
</script>
@endpush