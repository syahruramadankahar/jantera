<?php

namespace App\Http\Controllers;

use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil pengguna.
     */
    public function edit()
    {
        return view('profile.edit');
    }

    /**
     * Update profil pengguna (nama, email, atau kata sandi).
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Skenario 1: Update Kata Sandi (Wajib Verifikasi Kata Sandi Saat Ini & Konfirmasi)
        if ($request->has('current_password') || $request->has('password') || $request->has('password_confirmation')) {
            $request->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password'         => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'current_password.required'         => 'Kata sandi saat ini wajib diisi.',
                'current_password.current_password' => 'Kata sandi saat ini tidak sesuai dengan data akun Anda.',
                'password.required'                 => 'Kata sandi baru wajib diisi.',
                'password.min'                      => 'Kata sandi baru minimal berjumlah 8 karakter.',
                'password.confirmed'                => 'Konfirmasi kata sandi baru tidak cocok.',
            ]);

            $user->password = Hash::make($request->password);
            $user->save();

            // Catat ke audit log
            AuditLogService::log(
                'update_password',
                "Pengguna {$user->name} ({$user->email}) berhasil memperbarui kata sandi akun.",
                'User',
                $user->id,
                $user->id
            );

            return redirect()->route('profile.edit')->with('success', 'Kata sandi akun Anda berhasil diperbarui.');
        }

        // Skenario 2: Update Informasi Akun (Nama & Email)
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ], [
            'name.required'  => 'Nama lengkap wajib diisi.',
            'name.max'       => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format alamat email tidak valid.',
            'email.max'      => 'Alamat email maksimal 255 karakter.',
            'email.unique'   => 'Alamat email sudah digunakan oleh akun lain.',
        ]);

        $oldName = $user->name;
        $oldEmail = $user->email;
        $user->name = trim($validated['name']);
        $user->email = trim($validated['email']);
        $user->save();

        // Catat ke audit log
        AuditLogService::log(
            'update_profile',
            "Pengguna memperbarui profil dari '{$oldName} ({$oldEmail})' menjadi '{$user->name} ({$user->email})'",
            'User',
            $user->id,
            $user->id
        );

        return redirect()->route('profile.edit')->with('success', 'Informasi akun (nama dan email) berhasil diperbarui.');
    }
}
