<?php

namespace App\Http\Controllers\Autentikasi;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function Login()
    {
        if (Auth::guard('admin')->check()) {
            return redirect('/Index');
        }

        return view('Autentikasi.login');
    }

    public function Authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            $request->session()->regenerate();

            /** @var \App\Models\Admin $admin */
            $admin = Auth::guard('admin')->user();
            $admin->update(['last_login' => now()]);

            ActivityLog::create([
            'type' => 'login',
            'description' => ($admin->name ?? $admin->username) . ' login ke sistem',
        ]);

            return redirect()->intended('/Index');
        }

        throw ValidationException::withMessages([
            'username' => 'Username atau Password salah.',
        ]);
    }

    public function Logout(Request $request)
    {
        /** @var \App\Models\Admin|null $admin */
        $admin = Auth::guard('admin')->user();

        if ($admin) {
            ActivityLog::create([
                'type' => 'logout',
                'description' => ($admin->name ?? $admin->username) . ' logout dari sistem',
            ]);
        }

        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}