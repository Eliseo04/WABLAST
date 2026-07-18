@extends('layout.Index')
@section('content')
<title>WABLAST | Riwayat</title>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="keywords" content="" />
<meta name="author" content="" />
<meta name="robots" content="" />
<meta name="csrf-token" content="F6lARWSK3fYlMowAb5MP8uLjytusYkaA4WhGiJf7">
<meta name="description" content="Some description for the page"/>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Vora : Crypto Trading UI Admin Bootstrap 5 Template" />
<meta property="og:title" content="Vora : Crypto Trading UI Admin Bootstrap 5 & Laravel Template" />
<meta property="og:description" content="Vora Laravel | Riwayat" />
<meta property="og:image" content="../../xhtml/social-image.png" />
<meta name="format-detection" content="telephone=no">

@php
$history = [
    [
        'date' => '17 Jul 2026 09:30',
        'broadcast_name' => 'Semua Anggota',
        'message' => 'Informasi event minggu ini',
        'success' => 128,
        'failed' => 4,
        'pending' => 5,
        'detail' => [
            ['number' => '0812 3456 7890', 'status' => 'Berhasil'],
            ['number' => '0813 1112 1314', 'status' => 'Berhasil'],
            ['number' => '0857 0000 1111', 'status' => 'Gagal'],
        ],
    ],
    [
        'date' => '16 Jul 2026 18:15',
        'broadcast_name' => 'Tim Marketing',
        'message' => 'Update target penjualan',
        'success' => 92,
        'failed' => 2,
        'pending' => 3,
        'detail' => [
            ['number' => '0819 7777 8888', 'status' => 'Berhasil'],
            ['number' => '0822 4444 5555', 'status' => 'Gagal'],
        ],
    ],
    [
        'date' => '15 Jul 2026 07:45',
        'broadcast_name' => 'Customer VIP',
        'message' => 'Promo khusus pelanggan VIP',
        'success' => 67,
        'failed' => 1,
        'pending' => 2,
        'detail' => [
            ['number' => '0896 1234 5678', 'status' => 'Berhasil'],
            ['number' => '0899 1111 2222', 'status' => 'Berhasil'],
        ],
    ],
];
$totalPending = array_sum(array_column($history, 'pending'));
@endphp

<style>
    .riwayat-shell {
        padding: 24px 0 40px;
    }

    .riwayat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .riwayat-title h2 {
        margin: 0;
        font-size: 1.6rem;
        font-weight: 700;
        color: #14213d;
    }

    .riwayat-title p {
        margin: 4px 0 0;
        color: #64748b;
    }

    .riwayat-chip {
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: #fff;
        border: 0;
        border-radius: 999px;
        padding: 10px 16px;
        font-weight: 600;
    }

    .riwayat-card {
        border: 0;
        border-radius: 20px;
        box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
        background: linear-gradient(145deg, #ffffff, #f8fbff);
    }

    .riwayat-stat {
        border-radius: 18px;
        padding: 18px;
        min-height: 120px;
        background: linear-gradient(135deg, #f8fbff, #eef4ff);
        border: 1px solid rgba(37, 99, 235, 0.08);
    }

    .riwayat-stat .label {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748b;
    }

    .riwayat-stat .value {
        font-size: 1.4rem;
        font-weight: 700;
        color: #14213d;
        margin-top: 6px;
    }

    .table thead th {
        border-bottom: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .table tbody td {
        padding-top: 16px;
        padding-bottom: 16px;
        color: #334155;
    }

    .badge-status {
        padding: 6px 10px;
        border-radius: 999px;
        font-weight: 600;
    }

    .detail-panel {
        background: #f8fbff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 12px;
        border-radius: 12px;
        background: #fff;
        margin-bottom: 8px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
    }
</style>

<div class="container-fluid riwayat-shell">
    <div class="riwayat-header">
        <div class="riwayat-title">
            <h2>Riwayat Broadcast</h2>
            <p>Daftar semua pengiriman broadcast yang pernah dilakukan.</p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-md-3">
            <div class="riwayat-stat">
                <div class="label">Total Broadcast</div>
                <div class="value">{{ count($history) }}</div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="riwayat-stat">
                <div class="label">Berhasil</div>
                <div class="value">287</div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="riwayat-stat">
                <div class="label">Gagal</div>
                <div class="value">7</div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="riwayat-stat">
                <div class="label">Pending</div>
                <div class="value">{{ $totalPending }}</div>
            </div>
        </div>
    </div>

    <div class="card riwayat-card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Daftar Riwayat</h5>
                <span class="text-muted small">Klik detail untuk melihat nomor per status</span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Broadcast</th>
                            <th>Pesannya</th>
                            <th>Berhasil</th>
                            <th>Gagal</th>
                            <th>Pending</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($history as $index => $item)
                        <tr>
                            <td>{{ $item['date'] }}</td>
                            <td>{{ $item['broadcast_name'] }}</td>
                            <td>{{ $item['message'] }}</td>
                            <td><span class="badge-status bg-success-subtle text-success">{{ $item['success'] }}</span></td>
                            <td><span class="badge-status bg-danger-subtle text-danger">{{ $item['failed'] }}</span></td>
                            <td><span class="badge-status bg-warning-subtle text-warning">{{ $item['pending'] }}</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#detail-{{ $index }}" aria-expanded="false" aria-controls="detail-{{ $index }}">
                                    Lihat Detail
                                </button>
                            </td>
                        </tr>
                        <tr class="collapse" id="detail-{{ $index }}">
                            <td colspan="7">
                                <div class="detail-panel">
                                    <div class="fw-semibold mb-3">Daftar Nomor & Status</div>
                                    <div class="row g-2">
                                        @foreach($item['detail'] as $detail)
                                        <div class="col-12 col-md-6">
                                            <div class="detail-item">
                                                <span>{{ $detail['number'] }}</span>
                                                <span class="badge-status {{ $detail['status'] === 'Berhasil' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                                    {{ $detail['status'] }}
                                                </span>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
