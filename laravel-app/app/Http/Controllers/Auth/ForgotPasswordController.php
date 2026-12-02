<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    /**
     * Tampilkan formulir reset kata sandi langsung.
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Proses reset kata sandi pengguna langsung ke database lokal.
     */
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email'            => ['required', 'email', 'exists:users,email'],
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.required'            => 'Alamat email terdaftar wajib diisi.',
            'email.email'               => 'Format alamat email tidak valid.',
            'email.exists'              => 'Alamat email tidak terdaftar dalam sistem JANTERA.',
            'current_password.required' => 'Kata sandi saat ini wajib diisi untuk verifikasi keamanan.',
            'password.required'         => 'Kata sandi baru wajib diisi.',
            'password.min'              => 'Kata sandi baru minimal berjumlah 8 karakter.',
            'password.confirmed'        => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user = User::where('email', $validated['email'])->firstOrFail();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'current_password' => 'Kata sandi saat ini tidak sesuai. Jika Anda lupa kata sandi lama, silakan minta bantuan Administrator melalui menu Manajemen Akun.',
                ]);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        // Catat ke audit log
        AuditLogService::log(
            'reset_password',
            "Pengguna {$user->name} ({$user->email}) berhasil mengatur ulang kata sandi via form lupa kata sandi.",
            'User',
            $user->id,
            $user->id
        );

        return redirect()->route('login')
            ->with('status', 'Kata sandi akun Anda berhasil diatur ulang. Silakan masuk dengan kata sandi baru.');
    }
}
