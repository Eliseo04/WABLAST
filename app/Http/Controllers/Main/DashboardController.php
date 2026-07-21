<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\Broadcast;
use App\Models\BroadcastMessage;
use App\Models\Contact;
use App\Models\WaSession;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function Index()
    {
        // ===== Statistik utama =====
        $totalKontak = Contact::count();
        $totalBroadcast = Broadcast::count();

        $berhasilHariIni = BroadcastMessage::where('status', 'berhasil')
            ->whereDate('sent_at', Carbon::today())
            ->count();

        $gagalHariIni = BroadcastMessage::where('status', 'gagal')
            ->whereDate('sent_at', Carbon::today())
            ->count();

        // ===== Status koneksi WhatsApp =====
        $waSession = WaSession::latest()->first();
        $isConnected = $waSession && $waSession->connection_status === 'connected';

        // ===== Aktivitas broadcast terakhir (5 terbaru) =====
        $recentActivity = Broadcast::withCount([
                'messages',
                'messages as success_count' => fn ($q) => $q->where('status', 'berhasil'),
                'messages as failed_count' => fn ($q) => $q->where('status', 'gagal'),
            ])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($broadcast) {
                $status = match (true) {
                    $broadcast->status === 'selesai' && $broadcast->failed_count > 0 => 'Sebagian Gagal',
                    $broadcast->status === 'selesai' => 'Selesai',
                    $broadcast->status === 'running' => 'Diproses',
                    $broadcast->status === 'berhenti' => 'Dihentikan',
                    default => 'Draft',
                };

                return [
                    'nama' => $broadcast->title,
                    'penerima' => $broadcast->messages_count,
                    'status' => $status,
                    'waktu' => $broadcast->created_at->translatedFormat('d M Y, H:i'),
                ];
            });

        // ===== Ringkasan pengiriman hari ini (persentase) =====
        $totalMessageToday = BroadcastMessage::whereDate('created_at', Carbon::today())->count();
        $pendingToday = BroadcastMessage::where('status', 'pending')
            ->whereDate('created_at', Carbon::today())
            ->count();

        $deliverySummary = [
            'berhasil' => $totalMessageToday ? round(($berhasilHariIni / $totalMessageToday) * 100) : 0,
            'pending' => $totalMessageToday ? round(($pendingToday / $totalMessageToday) * 100) : 0,
            'gagal' => $totalMessageToday ? round(($gagalHariIni / $totalMessageToday) * 100) : 0,
        ];

        return view('Main.Dashboard', [
            'stats' => [
                'totalKontak' => $totalKontak,
                'totalBroadcast' => $totalBroadcast,
                'berhasilHariIni' => $berhasilHariIni,
                'gagalHariIni' => $gagalHariIni,
            ],
            'isConnected' => $isConnected,
            'waAccount' => [
                'nomor' => $waSession->phone_number ?? '-',
                'nama' => $waSession->business_name ?? '-',
            ],
            'deviceInfo' => [
                'namaDevice' => $waSession->device_name ?? '-',
                'nomor' => $waSession->phone_number ?? '-',
                'status' => $isConnected ? 'Online' : 'Offline',
                'lastConnected' => $waSession && $waSession->last_connected_at
                    ? $waSession->last_connected_at->translatedFormat('d M Y, H:i') . ' WIB'
                    : '-',
            ],
            'recentActivity' => $recentActivity,
            'deliverySummary' => $deliverySummary,
        ]);
    }
}