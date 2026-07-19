<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Broadcast;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profile.
     */
    public function Profile()
    {
        /** @var \App\Models\Admin $admin */
        $admin = Auth::guard('admin')->user();

        $stats = [
            'total_broadcast'     => Broadcast::count(),
            'total_kontak'        => Contact::count(),
            'broadcast_berhasil'  => Broadcast::where('status', 'sent')->count(),
            'broadcast_bulan_ini' => Broadcast::whereMonth('created_at', now()->month)
                                               ->whereYear('created_at', now()->year)
                                               ->count(),
        ];

        $activities = ActivityLog::latest()->take(5)->get()->map(function ($log) {
            return [
                'icon' => $this->iconForType($log->type),
                'title' => $log->description,
                'time' => $log->created_at->translatedFormat('d F Y, H:i'),
            ];
        });

        return view('Settings.Profile', compact('admin', 'stats', 'activities'));
    }

    /**
     * Update data profile (name, username, email, phone, avatar).
     */
    public function Update(Request $request)
    {
        /** @var \App\Models\Admin $admin */
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('admin', 'username')->ignore($admin->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('admin', 'email')->ignore($admin->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'email.unique' => 'Email sudah digunakan.',
        ]);

        if ($request->hasFile('avatar')) {
            if ($admin->avatar && Storage::disk('public')->exists($admin->avatar)) {
                Storage::disk('public')->delete($admin->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $admin->update($validated);

        ActivityLog::create([
            'type' => 'profile_update',
            'description' => 'Admin ' . $admin->username . ' mengubah data profile',
        ]);

        return redirect()->route('profile')->with('success', 'Profile berhasil diperbarui.');
    }

    /**
     * Ubah password.
     */
    public function ChangePassword(Request $request)
{
    /** @var \App\Models\Admin $admin */
    $admin = Auth::guard('admin')->user();

    $request->validate([
        'current_password' => ['required'],
        'new_password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    if (! Hash::check($request->current_password, $admin->password)) {
        throw ValidationException::withMessages([
            'current_password' => 'Password saat ini yang Anda masukkan salah.',
        ]);
    }

    $admin->update(['password' => bcrypt($request->new_password)]);

    ActivityLog::create([
        'type' => 'password_change',
        'description' => 'Admin ' . $admin->username . ' mengganti password',
    ]);

    if ($request->wantsJson()) {
        return response()->json(['message' => 'Password berhasil diperbarui.']);
    }

    return redirect()->route('profile')->with('success', 'Password berhasil diperbarui.');
}

    /**
     * Mapping icon Bootstrap Icons berdasarkan tipe activity log.
     */
    private function iconForType(string $type): string
    {
        return match ($type) {
            'login' => 'bi-box-arrow-in-right',
            'logout' => 'bi-box-arrow-left',
            'profile_update' => 'bi-pencil-square',
            'password_change' => 'bi-shield-lock',
            'broadcast' => 'bi-send',
            'contact' => 'bi-person-plus',
            default => 'bi-info-circle',
        };
    }
}