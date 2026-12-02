<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use App\Services\AuditLogService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Validasi autentikasi, status aktif pengguna (is_active), dan kesesuaian role (admin / perawat).
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Pastikan pengguna sudah login
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 2. Periksa status aktif pengguna (is_active)
        if (!$user->is_active) {
            // Catat log percobaan akses akun nonaktif
            AuditLogService::log(
                AuditLog::ACTION_DEACTIVATE_NURSE,
                'Percobaan akses oleh akun nonaktif (' . $user->email . '). Sesi diterminasi.',
                'User',
                $user->id,
                $user->id
            );

            // Logout paksa
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akun Anda sedang dinonaktifkan oleh Administrator.'], 403);
            }

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan oleh Administrator.',
            ]);
        }

        // 3. Validasi parameter role
        if (!empty($roles) && !in_array($user->role, $roles)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akses tidak diizinkan untuk peran Anda.'], 403);
            }

            // Redirect ke dashboard masing-masing role jika web request
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('error', 'Akses dialihkan. Anda tidak memiliki izin untuk mengakses halaman perawat.');
            }

            if ($user->role === 'perawat') {
                return redirect()->route('perawat.dashboard')->with('error', 'Akses dialihkan. Anda tidak memiliki izin untuk mengakses halaman admin.');
            }

            abort(403, 'Akses ditolak. Peran pengguna tidak valid.');
        }

        return $next($request);
    }
}
