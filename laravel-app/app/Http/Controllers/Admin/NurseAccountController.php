<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class NurseAccountController extends Controller
{
    /**
     * Tampilkan daftar akun perawat dengan metrik dan filter pencarian.
     */
    public function index(Request $request)
    {
        $search = trim($request->get('q', ''));
        $status = $request->get('status', 'all');

        $query = User::where('role', User::ROLE_PERAWAT);

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if (!empty($search)) {
            $query->where(function ($subQ) use ($search) {
                $subQ->where('name', 'like', "%{$search}%")
                     ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $nurses = $query->latest('id')->paginate(10)->withQueryString();

        $totalNurses = User::where('role', User::ROLE_PERAWAT)->count();
        $activeNurses = User::where('role', User::ROLE_PERAWAT)->where('is_active', true)->count();
        $inactiveNurses = User::where('role', User::ROLE_PERAWAT)->where('is_active', false)->count();

        return view('admin.perawat.index', compact(
            'nurses',
            'totalNurses',
            'activeNurses',
            'inactiveNurses',
            'search',
            'status'
        ));
    }

    /**
     * Form tambah perawat baru (jika diakses langsung via URL).
     */
    public function create()
    {
        return redirect()->route('admin.perawat.index', ['open_modal' => 'create']);
    }

    /**
     * Simpan akun perawat baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:8'],
            'is_active' => ['nullable'],
        ], [
            'name.required'     => 'Nama perawat wajib diisi.',
            'email.required'    => 'Alamat email wajib diisi.',
            'email.unique'      => 'Email sudah terdaftar dalam sistem.',
            'password.required' => 'Kata sandi awal wajib diisi.',
            'password.min'      => 'Kata sandi minimal berjumlah 8 karakter.',
        ]);

        $nurse = User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
            'role'      => User::ROLE_PERAWAT,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        // Catat Audit Log
        AuditLogService::log(
            AuditLog::ACTION_CREATE_NURSE,
            "Admin menambahkan akun perawat baru (Email: {$nurse->email}, Nama: {$nurse->name})",
            'User',
            $nurse->id,
            Auth::id()
        );

        return redirect()->route('admin.perawat.index')
            ->with('success', "Akun perawat {$nurse->name} ({$nurse->email}) berhasil dibuat.");
    }

    /**
     * Tampilkan data perawat untuk form edit.
     */
    public function edit($id)
    {
        $nurse = User::where('role', User::ROLE_PERAWAT)->findOrFail($id);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json($nurse);
        }

        return redirect()->route('admin.perawat.index', ['edit_id' => $id]);
    }

    /**
     * Update data akun perawat.
     */
    public function update(Request $request, $id)
    {
        $nurse = User::where('role', User::ROLE_PERAWAT)->findOrFail($id);

        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'string', 'email', 'max:150', Rule::unique('users')->ignore($nurse->id)],
            'password'  => ['nullable', 'string', 'min:8'],
            'is_active' => ['nullable'],
        ], [
            'name.required'  => 'Nama perawat wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique'   => 'Email sudah digunakan oleh akun lain.',
            'password.min'   => 'Kata sandi minimal berjumlah 8 karakter.',
        ]);

        $nurse->name = $validated['name'];
        $nurse->email = $validated['email'];
        $nurse->is_active = $request->has('is_active') ? true : false;

        if (!empty($validated['password'])) {
            $nurse->password = Hash::make($validated['password']);
        }

        $nurse->save();

        // Catat Audit Log
        AuditLogService::log(
            'update_nurse',
            "Admin memperbarui data akun perawat ID: {$nurse->id} (Email: {$nurse->email})",
            'User',
            $nurse->id,
            Auth::id()
        );

        return redirect()->route('admin.perawat.index')
            ->with('success', "Data akun perawat {$nurse->name} berhasil diperbarui.");
    }

    /**
     * Toggle status aktif / nonaktif akun perawat.
     */
    public function toggleStatus($id)
    {
        $nurse = User::where('role', User::ROLE_PERAWAT)->findOrFail($id);

        $nurse->is_active = !$nurse->is_active;
        $nurse->save();

        $action = $nurse->is_active ? AuditLog::ACTION_ACTIVATE_NURSE : AuditLog::ACTION_DEACTIVATE_NURSE;
        $statusText = $nurse->is_active ? 'diaktifkan' : 'dinonaktifkan';

        // Catat Audit Log
        AuditLogService::log(
            $action,
            "Admin {$statusText} akun perawat ID: {$nurse->id} ({$nurse->email})",
            'User',
            $nurse->id,
            Auth::id()
        );

        return redirect()->route('admin.perawat.index')
            ->with('success', "Status akun {$nurse->name} berhasil {$statusText}.");
    }

    /**
     * Hapus akun perawat dengan perlindungan integritas riwayat pemeriksaan.
     */
    public function destroy($id)
    {
        $nurse = User::where('role', User::ROLE_PERAWAT)->findOrFail($id);

        // Pertahankan integritas riwayat: ubah user_id pada pemeriksaan terkait menjadi NULL
        \App\Models\Examination::where('user_id', $nurse->id)->update(['user_id' => null]);

        $name = $nurse->name;
        $email = $nurse->email;
        $nurseId = $nurse->id;

        $nurse->delete();

        // Catat Audit Log
        AuditLogService::log(
            'delete_nurse',
            "Admin menghapus akun perawat: {$name} ({$email})",
            'User',
            $nurseId,
            Auth::id()
        );

        return redirect()->route('admin.perawat.index')
            ->with('success', "Akun perawat {$name} ({$email}) berhasil dihapus dari sistem.");
    }
}
