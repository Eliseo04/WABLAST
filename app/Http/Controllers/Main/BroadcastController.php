<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Broadcast;
use App\Models\BroadcastMessage;
use App\Models\Contact;
use App\Services\Fonnte\FonnteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BroadcastController extends Controller
{
    public function __construct(protected FonnteService $wa)
    {
    }

    // Halaman utama (sudah ada sebelumnya)
    public function Broad()
    {
        return view('Main.Broadcast');
    }

    /**
     * Ambil admin yang sedang login.
     * NOTE: login admin belum diimplementasikan sepenuhnya,
     * sementara fallback ke admin pertama di tabel.
     */
    protected function currentAdminId(): int
    {
        return session('admin_id') ?? Admin::query()->value('id') ?? 1;
    }

    /**
     * Ambil WaSession (device Fonnte) milik admin pemilik broadcast.
     *
     * PENTING: sesuaikan nama relasi di bawah ini ("waSession") dengan
     * relasi yang benar-benar ada di model Admin kamu. Kalau relasinya
     * bernama beda (mis. "fonnteSession", "waDevice"), tinggal ganti
     * di satu tempat ini saja.
     *
     * @throws \RuntimeException jika admin belum punya WaSession sama sekali
     */
    protected function resolveWaSession(Broadcast $broadcast): \App\Models\WaSession
    {
        $admin = $broadcast->admin ?? Admin::find($broadcast->admin_id);

        $session = $admin?->waSession; // <-- sesuaikan nama relasi di sini bila perlu

        if (! $session) {
            throw new \RuntimeException(
                'Belum ada WhatsApp device yang terhubung untuk admin ini. Silakan connect device di halaman WhatsApp Session.'
            );
        }

        return $session;
    }

    // GET /broadcast/list -> isi tabel riwayat + stat card
    public function list()
    {
        $broadcasts = Broadcast::orderByDesc('id')->get()->map(fn ($b) => $b->toSummaryArray());

        return response()->json([
            'broadcasts' => $broadcasts,
            'stats' => [
                'total'   => $broadcasts->count(),
                'success' => $broadcasts->sum('success'),
                'failed'  => $broadcasts->sum('failed'),
                'pending' => $broadcasts->sum('pending'),
            ],
        ]);
    }

    // POST /broadcast -> simpan broadcast baru (status draft)
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'delay'   => 'required|integer|min:30',
        ]);

        $broadcast = Broadcast::create([
            'admin_id'      => $this->currentAdminId(),
            'title'         => $data['name'],
            'message'       => $data['message'],
            'delay_seconds' => $data['delay'], // kolom di DB: delay_seconds
            'status'        => 'draft',
        ]);

        return response()->json([
            'message'   => 'Broadcast berhasil disimpan.',
            'broadcast' => $broadcast->toSummaryArray(),
        ], 201);
    }

    // PUT /broadcast/{id} -> ubah nama/pesan/delay
    public function update(Request $request, int $id)
    {
        $broadcast = Broadcast::findOrFail($id);

        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'delay'   => 'required|integer|min:30',
        ]);

        $broadcast->update([
            'title'         => $data['name'],
            'message'       => $data['message'],
            'delay_seconds' => $data['delay'], // kolom di DB: delay_seconds
        ]);

        return response()->json([
            'message'   => 'Broadcast berhasil diperbarui.',
            'broadcast' => $broadcast->toSummaryArray(),
        ]);
    }

    // DELETE /broadcast/{id}
    public function destroy(int $id)
    {
        $broadcast = Broadcast::findOrFail($id);
        $name = $broadcast->title;
        $broadcast->delete(); // broadcast_messages ikut terhapus (ON DELETE CASCADE)

        return response()->json(['message' => "Broadcast {$name} telah dihapus."]);
    }

    // GET /broadcast/contacts -> daftar kontak buat modal pilih kontak
    public function contactOptions()
    {
        return response()->json([
            'contacts' => Contact::orderBy('name')->get(['id', 'name', 'phone_number']),
        ]);
    }

    /**
     * POST /broadcast/{id}/contacts
     * Body: { contact_ids: [1,2,3] }
     * Dipakai untuk 2 skenario (persis alur di frontend):
     *  - Broadcast masih Draft -> set kontak awal & mulai kirim
     *  - Broadcast sudah berjalan/selesai -> tambah kontak baru (skip yang sudah ada)
     */
    public function attachContacts(Request $request, int $id)
    {
        $broadcast = Broadcast::findOrFail($id);

        $data = $request->validate([
            'contact_ids'   => 'required|array|min:1',
            'contact_ids.*' => 'integer|exists:contacts,id',
        ]);

        $existingIds = $broadcast->broadcastMessages()->pluck('contact_id')->all();
        $newIds = array_diff($data['contact_ids'], $existingIds);

        if (empty($newIds)) {
            return response()->json([
                'message'   => 'Tidak ada kontak baru yang ditambahkan.',
                'broadcast' => $broadcast->toSummaryArray(),
            ]);
        }

        DB::transaction(function () use ($broadcast, $newIds) {
            foreach ($newIds as $contactId) {
                BroadcastMessage::create([
                    'broadcast_id' => $broadcast->id,
                    'contact_id'   => $contactId,
                    'status'       => 'pending',
                ]);
            }

            if ($broadcast->status === 'draft' || $broadcast->status === 'scheduled') {
                $broadcast->update(['status' => 'sending']);
            } elseif (in_array($broadcast->status, ['sent', 'stopped', 'failed'])) {
                // kontak baru ditambahkan ke broadcast yang sudah selesai/berhenti -> lanjut kirim lagi
                $broadcast->update(['status' => 'sending']);
            }
        });

        return response()->json([
            'message'   => count($newIds) . ' kontak berhasil ditambahkan.',
            'broadcast' => $broadcast->fresh()->toSummaryArray(),
        ]);
    }

    /**
     * POST /broadcast/{id}/send-next
     * Kirim SATU pesan pending berikutnya, lalu kembalikan hasilnya.
     * Frontend memanggil endpoint ini berulang (dengan jeda sesuai `delay`),
     * persis pola loop yang sudah ada di JS -- bedanya sekarang beneran kirim ke WA gateway.
     */
    public function sendNext(int $id)
    {
        $broadcast = Broadcast::findOrFail($id);

        if ($broadcast->status !== 'sending') {
            return response()->json([
                'done'      => true,
                'broadcast' => $broadcast->toSummaryArray(),
            ]);
        }

        $next = $broadcast->broadcastMessages()->where('status', 'pending')->orderBy('id')->first();

        if (!$next) {
            $broadcast->update(['status' => 'sent', 'sent_at' => now()]);

            return response()->json([
                'done'      => true,
                'broadcast' => $broadcast->fresh()->toSummaryArray(),
            ]);
        }

        $contact = $next->contact;

        // Ambil WaSession (device Fonnte) milik admin pemilik broadcast ini.
        // Tanpa ini, FonnteService::send() tidak tahu token/device mana
        // yang harus dipakai untuk mengirim -- inilah akar masalah kenapa
        // pesan sebelumnya tidak pernah benar-benar terkirim.
        try {
            $waSession = $this->resolveWaSession($broadcast);
        } catch (\RuntimeException $e) {
            // Device belum connect -> hentikan broadcast, jangan retry tanpa henti,
            // dan tandai pesan yang sedang diproses sebagai failed supaya
            // progress bar tidak nyangkut diam di 0% tanpa penjelasan.
            $next->update([
                'status'        => 'failed',
                'sent_at'       => now(),
                'error_message' => $e->getMessage(),
            ]);

            $broadcast->update(['status' => 'failed']);

            return response()->json([
                'done'      => true,
                'contact'   => [
                    'id'     => $contact->id,
                    'name'   => $contact->name,
                    'wa'     => $contact->phone_number,
                    'status' => 'Gagal',
                    'error'  => $e->getMessage(),
                ],
                'broadcast' => $broadcast->fresh()->toSummaryArray(),
            ]);
        }

        $result = $this->wa->send($waSession, $contact->phone_number, $broadcast->message);

        $next->update([
            'status'        => $result['success'] ? 'sent' : 'failed',
            'sent_at'       => now(),
            'error_message' => $result['success'] ? null : ($result['error'] ?? 'Gagal mengirim pesan.'),
        ]);

        return response()->json([
            'done'      => false,
            'contact'   => [
                'id'     => $contact->id,
                'name'   => $contact->name,
                'wa'     => $contact->phone_number,
                'status' => $result['success'] ? 'Berhasil' : 'Gagal',
                'error'  => $result['success'] ? null : $next->error_message,
            ],
            'broadcast' => $broadcast->fresh()->toSummaryArray(),
        ]);
    }

    // POST /broadcast/{id}/stop
    public function stop(int $id)
    {
        $broadcast = Broadcast::findOrFail($id);
        $broadcast->update(['status' => 'stopped']);

        return response()->json([
            'message'   => "Pengiriman {$broadcast->title} telah dihentikan.",
            'broadcast' => $broadcast->toSummaryArray(),
        ]);
    }

    // GET /broadcast/{id}/detail -> detail progress + list kontak & status per kontak
    public function detail(int $id)
    {
        $broadcast = Broadcast::with(['broadcastMessages.contact'])->findOrFail($id);

        $details = $broadcast->broadcastMessages->map(fn ($m) => [
            'id'     => $m->contact->id,
            'name'   => $m->contact->name,
            'wa'     => $m->contact->phone_number,
            'status' => match ($m->status) {
                'sent'  => 'Berhasil',
                'failed' => 'Gagal',
                'read'   => 'Berhasil',
                default  => 'Pending',
            },
            'error'  => $m->error_message,
        ]);

        return response()->json([
            'broadcast' => $broadcast->toSummaryArray(),
            'details'   => $details,
        ]);
    }
}