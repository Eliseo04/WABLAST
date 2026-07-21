<?php

namespace App\Http\Controllers\Settings;

use App\Exceptions\FonnteApiException;
use App\Http\Controllers\Controller;
use App\Models\WaSession;
use App\Services\Fonnte\FonnteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SettingController extends Controller
{
    public function __construct(protected FonnteService $fonnte)
    {
    }

    /**
     * Tampilkan halaman Setting beserta status koneksi WhatsApp saat ini.
     *
     * Catatan: waDeviceName selalu null karena Fonnte tidak menyediakan
     * info nama device fisik (mis. "Samsung Galaxy A54") di response API-nya.
     * Blade akan menampilkan '-' untuk field ini.
     */
    public function index()
    {
        $session = $this->currentSession();

        // Sinkronkan dulu dengan Fonnte (mis. business_name yang mungkin
        // sudah diganti user langsung dari aplikasi WhatsApp) setiap kali
        // halaman Setting dibuka/direfresh. Kalau device belum pernah
        // terhubung (tidak ada token) atau Fonnte sedang error, biarkan
        // saja tampil data terakhir yang ada di database — jangan sampai
        // halaman gagal dimuat hanya karena sync gagal.
        if (! empty($session->device_token)) {
            try {
                $this->fonnte->checkDeviceStatus($session);
                $session->refresh();
            } catch (FonnteApiException $e) {
                Log::channel('fonnte')->warning('index: checkDeviceStatus sync failed', [
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return view('Settings.Setting', [
            'whatsappConnected' => $session->isConnected(),
            'connectionStatus'  => $session->connection_status,
            'waNumber'          => $session->phone_number,
            'waBusinessName'    => $session->business_name,
            'waDeviceName'      => $session->device_name,
            'waLastConnected'   => $session->last_connected_at
                ? $session->last_connected_at->translatedFormat('d F Y, H:i') . ' WIB'
                : null,
            'qrPollingTimeout'  => (int) config('fonnte.qr_polling_timeout'),
        ]);
    }

    /**
     * Generate QR baru (dipakai saat pertama kali connect / scan ulang).
     * Mengembalikan QR dalam bentuk data-URL base64 siap pakai di <img src>.
     */
    public function generateQr(): JsonResponse
    {
        $session = $this->currentSession();

        try {
            $data = $this->fonnte->generateQr($session);

            return response()->json([
                'success'   => true,
                'connected' => (bool) ($data['connected'] ?? false),
                'qr'        => ! empty($data['url'])
                    ? 'data:image/png;base64,' . $data['url']
                    : null,
                'status'    => $session->fresh()->connection_status,
            ]);
        } catch (FonnteApiException $e) {
            Log::channel('fonnte')->error('generateQr failed', ['message' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 502);
        }
    }

    /**
     * Refresh QR — alias dari generateQr (logic identik, endpoint terpisah
     * agar maksud dari frontend lebih jelas).
     */
    public function refreshQr(): JsonResponse
    {
        return $this->generateQr();
    }

    /**
     * Cek status device saat ini. Dipakai untuk auto-polling maupun
     * tombol manual "Refresh Status".
     */
    public function checkStatus(): JsonResponse
    {
        $session = $this->currentSession();

        try {
            $this->fonnte->checkDeviceStatus($session);
            $session->refresh();

            return response()->json([
                'success'         => true,
                'connected'       => $session->isConnected(),
                'status'          => $session->connection_status,
                'waNumber'        => $session->phone_number,
                'waBusinessName'  => $session->business_name,
                'waDeviceName'    => $session->device_name,
                'waLastConnected' => $session->last_connected_at
                    ? $session->last_connected_at->translatedFormat('d F Y, H:i') . ' WIB'
                    : null,
            ]);
        } catch (FonnteApiException $e) {
            Log::channel('fonnte')->error('checkStatus failed', ['message' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 502);
        }
    }

    /**
     * Putuskan koneksi device.
     */
    public function disconnect(): JsonResponse
    {
        $session = $this->currentSession();

        try {
            $this->fonnte->disconnectDevice($session);

            return response()->json([
                'success' => true,
                'message' => 'Device berhasil diputuskan.',
            ]);
        } catch (FonnteApiException $e) {
            Log::channel('fonnte')->error('disconnect failed', ['message' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 502);
        }
    }

    /**
     * Ambil (atau buat jika belum ada) WaSession milik admin yang login.
     */
    protected function currentSession(): WaSession
    {
        $admin = Auth::guard('admin')->user();

        return WaSession::firstOrCreate(
            ['admin_id' => $admin->id],
            ['connection_status' => 'disconnected']
        );
    }
}