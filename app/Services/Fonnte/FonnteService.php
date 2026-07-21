<?php

namespace App\Services\Fonnte;

use App\Exceptions\FonnteApiException;
use App\Models\WaSession;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\ActivityLog;

class FonnteService
{
    protected string $baseUrl;
    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = config('fonnte.base_url');
        $this->timeout = (int) config('fonnte.timeout');
    }

    /**
     * Generate QR untuk discan. Endpoint: POST /qr
     * Response asli Fonnte: { status, connected, url (base64 PNG), code, message }
     *
     * @throws FonnteApiException
     */
    public function generateQr(WaSession $session): array
    {
        $this->ensureHasToken($session);

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders(['Authorization' => $session->device_token])
                ->post("{$this->baseUrl}/qr");

            $this->logActivity('generate_qr', $session, $response);

            if (! $response->successful()) {
                throw new FonnteApiException(
                    'Gagal menghasilkan QR dari Fonnte.',
                    ['status' => $response->status(), 'body' => $response->body()]
                );
            }

            $data = $response->json();

            if (($data['status'] ?? false) !== true) {
                throw new FonnteApiException(
                    $data['reason'] ?? $data['message'] ?? 'Fonnte menolak permintaan QR.',
                    $data
                );
            }

            // Edge case: ternyata sudah connected saat QR diminta
            if (($data['connected'] ?? false) === true) {
                $session->update(['connection_status' => 'connected', 'last_checked_at' => now()]);
            } else {
                $session->update(['connection_status' => 'waiting_scan', 'last_checked_at' => now()]);
                // Edge case: ternyata sudah connected saat QR diminta
                if (($data['connected'] ?? false) === true) {
                    $session->update(['connection_status' => 'connected', 'last_checked_at' => now()]);
                } else {
                    $session->update(['connection_status' => 'waiting_scan', 'last_checked_at' => now()]);

                    ActivityLog::create([
                        'type' => 'wa_scan_qr',
                        'description' => ($session->admin?->name ?? $session->admin?->username ?? 'Admin') . ' memulai proses scan QR WhatsApp',
                    ]);
                }
            }

            return $data;
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $this->logError('generate_qr', $session, $e);
            throw new FonnteApiException('Tidak dapat terhubung ke server Fonnte.', [], $e);
        }
    }

    /**
     * Cek status device. Endpoint: POST /device
     * Response asli Fonnte: { status, device, device_status, name, package, expired, quota, ... }
     *
     * PENTING: field "status" di response ini adalah status SUKSES REQUEST,
     * bukan status koneksi WhatsApp. Status koneksi ada di "device_status".
     *
     * @throws FonnteApiException
     */
    public function checkDeviceStatus(WaSession $session): array
    {
        if (empty($session->device_token)) {
            return ['device_status' => 'disconnect'];
        }

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders(['Authorization' => $session->device_token])
                ->post("{$this->baseUrl}/device");

            $this->logActivity('check_status', $session, $response);

            if (! $response->successful()) {
                throw new FonnteApiException(
                    'Gagal mengambil status device dari Fonnte.',
                    ['status' => $response->status(), 'body' => $response->body()]
                );
            }

            $data = $response->json();

            if (($data['status'] ?? false) !== true) {
                throw new FonnteApiException(
                    $data['reason'] ?? 'Token tidak valid atau device tidak ditemukan.',
                    $data
                );
            }

            $this->syncSessionFromFonnte($session, $data);

            return $data;
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $this->logError('check_status', $session, $e);
            throw new FonnteApiException('Tidak dapat terhubung ke server Fonnte.', [], $e);
        }
    }

    /**
     * Kirim pesan WhatsApp ke satu nomor. Endpoint: POST /send
     * Response asli Fonnte: { status, id, process, target, ... }
     *
     * PENTING: butuh device_token dari WaSession milik admin yang broadcast-nya
     * sedang berjalan -- SATU device token = SATU nomor WA pengirim.
     * Tanpa $session yang benar, Fonnte tidak tahu device mana yang harus
     * dipakai untuk mengirim.
     *
     * Return array standar (bukan exception) supaya BroadcastController bisa
     * langsung update status per-kontak (sent/failed) tanpa perlu try/catch
     * di setiap pemanggilan -- konsisten dengan pola $result['success'] yang
     * sudah dipakai di BroadcastController::sendNext().
     */
    public function send(WaSession $session, string $phoneNumber, string $message): array
    {
        try {
            $this->ensureHasToken($session);
        } catch (FonnteApiException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }

        try {
            $response = Http::asForm()
                ->timeout($this->timeout)
                ->withHeaders(['Authorization' => $session->device_token])
                ->post("{$this->baseUrl}/send", [
                    'target'  => $phoneNumber,
                    'message' => $message,
                ]);

            $this->logActivity('send_message', $session, $response);

            $data = $response->json();

            if (! $response->successful()) {
                return [
                    'success' => false,
                    'error'   => 'Gagal mengirim pesan ke Fonnte (HTTP ' . $response->status() . ').',
                ];
            }

            // Fonnte kadang balikin status=false meski HTTP 200, misal
            // device disconnect atau nomor invalid.
            if (($data['status'] ?? false) !== true) {
                return [
                    'success' => false,
                    'error'   => $data['reason'] ?? $data['message'] ?? 'Fonnte menolak pesan (nomor tidak valid / device terputus).',
                ];
            }

            return ['success' => true, 'error' => null];
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $this->logError('send_message', $session, $e);
            return ['success' => false, 'error' => 'Tidak dapat terhubung ke server Fonnte.'];
        }
    }

    /**
 * Putuskan koneksi device. Endpoint: POST /disconnect
 * Response asli Fonnte: { detail: "device disconnected", status: true }
 *
 * @throws FonnteApiException
 */
    public function disconnectDevice(WaSession $session): bool
    {
        if (empty($session->device_token)) {
            $session->update([
                'connection_status' => 'disconnected',
                'phone_number' => null,
                'business_name' => null,
                'device_name' => null,
            ]);
            return true;
        }

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders(['Authorization' => $session->device_token])
                ->post("{$this->baseUrl}/disconnect");

            $this->logActivity('disconnect', $session, $response);

            if (! $response->successful()) {
                throw new FonnteApiException(
                    'Gagal memutuskan koneksi device di Fonnte.',
                    ['status' => $response->status(), 'body' => $response->body()]
                );
            }

            $data = $response->json();

            if (($data['status'] ?? false) !== true) {
                throw new FonnteApiException(
                    $data['reason'] ?? 'Fonnte menolak permintaan disconnect.',
                    $data
                );
            }

            $session->update([
                'connection_status' => 'disconnected',
                'phone_number' => null,
                'business_name' => null,
                'device_name' => null,
                'last_checked_at' => now(),
            ]);

           ActivityLog::create([
                'type' => 'wa_disconnect',
                'description' => ($session->admin?->name ?? $session->admin?->username ?? 'Admin') . ' memutuskan koneksi WhatsApp',
            ]);

            $session->admin?->update(['phone' => null]);

            return true;
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $this->logError('disconnect', $session, $e);
            throw new FonnteApiException('Tidak dapat terhubung ke server Fonnte.', [], $e);
        }
    }

    /**
     * Sinkronkan hasil /device ke WaSession + Admin.phone.
     *
     * Catatan desain: jika device_status BUKAN "connect", kita TIDAK
     * langsung menimpa status jadi "disconnected" apabila status saat ini
     * adalah "waiting_scan" — supaya polling di frontend (yang berjalan
     * selama QR ditampilkan) tidak berhenti prematur hanya karena user
     * belum sempat scan. Status baru benar-benar jadi "disconnected" saat
     * admin menekan Disconnect, atau saat sesi polling di frontend timeout.
     */
    protected function syncSessionFromFonnte(WaSession $session, array $data): void
        {
            $wasConnected = $session->connection_status === 'connected';
            $isConnected  = ($data['device_status'] ?? 'disconnect') === 'connect';

            if ($isConnected) {
                $session->update([
                    'connection_status' => 'connected',
                    'phone_number'      => $data['device'] ?? $session->phone_number,
                    'business_name'     => $data['name'] ?? $session->business_name,
                    'last_connected_at' => now(),
                    'last_checked_at'   => now(),
                ]);

                if ($session->admin) {
                    $session->admin->update(['phone' => $session->phone_number]);
                }

                // Catat hanya SEKALI saat transisi dari belum-connected -> connected,
                // supaya tidak spam log tiap auto-polling 5 detik.
                if (! $wasConnected) {
    ActivityLog::create([
        'type' => 'wa_connect',
        'description' => 'WhatsApp ' . ($session->phone_number ?? '-') . ' berhasil terhubung (' . ($session->admin?->name ?? $session->admin?->username ?? 'Admin') . ')',
    ]);
}
                return;
            }

            $session->update([
                'connection_status' => $session->connection_status === 'waiting_scan'
                    ? 'waiting_scan'
                    : 'disconnected',
                'last_checked_at' => now(),
            ]);
        }

    protected function ensureHasToken(WaSession $session): void
    {
        if (empty($session->device_token)) {
            throw new FonnteApiException(
                'Device token Fonnte belum diatur untuk akun ini. Silakan hubungi administrator.'
            );
        }
    }

    protected function logActivity(string $action, WaSession $session, $response): void
    {
        Log::channel('fonnte')->info("Fonnte action: {$action}", [
            'admin_id'    => $session->admin_id,
            'status_code' => $response->status(),
            'response'    => $response->json() ?? $response->body(),
        ]);
    }

    protected function logError(string $action, WaSession $session, \Throwable $e): void
    {
        Log::channel('fonnte')->error("Fonnte action failed: {$action}", [
            'admin_id' => $session->admin_id,
            'message'  => $e->getMessage(),
        ]);
    }
}