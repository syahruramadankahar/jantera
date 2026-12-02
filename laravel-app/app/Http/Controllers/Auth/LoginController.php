<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login sistem JANTERA.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            return redirect()->route($user->role === User::ROLE_ADMIN ? 'admin.dashboard' : 'perawat.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi pengguna.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Nama pengguna atau email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        // Percobaan autentikasi
        if (!Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $remember)) {
            // Catat log kegagalan login
            $attemptedUser = User::where('email', $credentials['email'])->first();
            AuditLogService::log(
                AuditLog::ACTION_LOGIN,
                'Percobaan login gagal untuk email: ' . $credentials['email'],
                'User',
                $attemptedUser?->id,
                $attemptedUser?->id
            );

            throw ValidationException::withMessages([
                'email' => ['Kredensial yang diberikan tidak cocok dengan data kami.'],
            ]);
        }

        $user = Auth::user();

        // Validasi status aktif akun
        if (!$user->is_active) {
            AuditLogService::log(
                AuditLog::ACTION_DEACTIVATE_NURSE,
                'Percobaan login oleh akun nonaktif (' . $user->email . '). Akses ditolak.',
                'User',
                $user->id,
                $user->id
            );

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan oleh Administrator.',
            ]);
        }

        // Regenerasi session ID untuk mencegah session fixation
        $request->session()->regenerate();

        // Catat aktivitas login sukses
        AuditLogService::logLogin($user->id, "Pengguna {$user->name} ({$user->role}) berhasil masuk ke stasiun kerja.");

        // Redirect sesuai peran (role)
        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('perawat.dashboard'));
    }

    /**
     * Proses pengeluaran (logout) sesi pengguna.
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            AuditLogService::logLogout($user->id, "Pengguna {$user->name} ({$user->role}) keluar dari sesi kerja.");
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah berhasil keluar dari sistem.');
    }
}
