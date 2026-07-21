<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\Broadcast;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function Riwayat()
    {
        $broadcasts = Broadcast::with('broadcastMessages.contact')
            ->latest()
            ->get();

        $history = $broadcasts->map(function ($broadcast) {
            $messages = $broadcast->broadcastMessages;

            $total = $messages->count();
            $success = $messages->where('status', 'sent')->count()
                     + $messages->where('status', 'read')->count();
            $failed = $messages->where('status', 'failed')->count();

            $details = $messages->map(function ($msg) {
                return [
                    'name' => optional($msg->contact)->name ?? 'Kontak Dihapus',
                    'wa' => optional($msg->contact)->phone_number ?? '-',
                    'status' => in_array($msg->status, ['sent', 'read']) ? 'Berhasil' : ($msg->status === 'failed' ? 'Gagal' : 'Menunggu'),
                    'sentAt' => $msg->sent_at ? $msg->sent_at->format('H:i:s') : '-',
                    'error' => $msg->error_message,
                ];
            })->filter(function ($d) {
                // hanya tampilkan yang statusnya sudah final (Berhasil/Gagal) di panel detail
                return in_array($d['status'], ['Berhasil', 'Gagal']);
            })->values();

            return [
                'id' => $broadcast->id,
                'name' => $broadcast->title,
                'message' => $broadcast->message,
                'delay' => $broadcast->delay_seconds,
                'status' => $this->mapStatus($broadcast->status),
                'startedAt' => optional($broadcast->created_at)->format('Y-m-d H:i:s'),
                'finishedAt' => optional($broadcast->sent_at)->format('Y-m-d H:i:s'),
                'total' => $total,
                'success' => $success,
                'failed' => $failed,
                'details' => $details,
            ];
        });

        return view('Main.Riwayat', compact('history'));
    }

    /**
     * Mapping status Broadcast (draft/scheduled/sending/sent/failed)
     * ke label status Riwayat (Selesai/Berjalan/Berhenti).
     */
    private function mapStatus(string $status): string
    {
        return match ($status) {
            'sent' => 'Selesai',
            'sending' => 'Berjalan',
            default => 'Berhenti', // draft, scheduled, failed
        };
    }
}