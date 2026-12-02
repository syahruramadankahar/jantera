<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    /**
     * Halaman login dapat ditampilkan dengan status 200 OK.
     */
    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('JANTERA');
        $response->assertSee('Prototipe akademik berbasis data publik dan simulasi.');
        $response->assertDontSee('Peringatan Klinis:');
        $response->assertSee('Masuk ke Sistem');
        $response->assertSee('PILIH PERAN PENGGUNA');
        $response->assertSee('janteraPageLoader', false);
    }

    /**
     * Admin yang valid dapat login dan diarahkan ke Dashboard Admin.
     */
    public function test_admin_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $response = $this->post('/login', [
            'email'    => 'admin@jantera.local',
            'password' => 'Admin@Jantera2026!',
        ]);

        $this->assertAuthenticated();
        $user = auth()->user();
        $this->assertEquals(User::ROLE_ADMIN, $user->role);
        $response->assertRedirect(route('admin.dashboard'));

        // Verifikasi pencatatan audit log
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action'  => AuditLog::ACTION_LOGIN,
        ]);
    }

    /**
     * Perawat yang aktif dapat login dan diarahkan ke Dashboard Perawat.
     */
    public function test_active_nurse_can_login_and_is_redirected_to_nurse_dashboard(): void
    {
        $response = $this->post('/login', [
            'email'    => 'sari.demo@jantera.local',
            'password' => 'Perawat@Demo2026!',
        ]);

        $this->assertAuthenticated();
        $user = auth()->user();
        $this->assertEquals(User::ROLE_PERAWAT, $user->role);
        $response->assertRedirect(route('perawat.dashboard'));

        // Verifikasi pencatatan audit log
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action'  => AuditLog::ACTION_LOGIN,
        ]);
    }

    /**
     * Perawat dengan status nonaktif ditolak login dan diarahkan kembali dengan pesan error.
     */
    public function test_inactive_nurse_is_rejected_and_session_invalidated(): void
    {
        $response = $this->post('/login', [
            'email'    => 'rina.demo@jantera.local',
            'password' => 'Perawat@Demo2026!',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'Akun Anda sedang dinonaktifkan oleh Administrator.',
        ]);

        // Verifikasi pencatatan audit log penolakan akun nonaktif
        $inactiveUser = User::where('email', 'rina.demo@jantera.local')->first();
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $inactiveUser->id,
            'action'  => AuditLog::ACTION_DEACTIVATE_NURSE,
        ]);
    }

    /**
     * Kredensial yang salah ditolak dan pengguna tetap berstatus guest.
     */
    public function test_invalid_credentials_cannot_login(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email'    => 'sari.demo@jantera.local',
            'password' => 'PasswordSalah123!',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
    }

    /**
     * Pengguna tanpa autentikasi tidak dapat mengakses halaman perawat atau admin.
     */
    public function test_unauthenticated_user_cannot_access_protected_dashboards(): void
    {
        $responsePerawat = $this->get('/perawat/dashboard');
        $responsePerawat->assertRedirect(route('login'));

        $responseAdmin = $this->get('/admin/dashboard');
        $responseAdmin->assertRedirect(route('login'));
    }

    /**
     * Perawat tidak memiliki akses ke halaman admin dan dialihkan ke dashboard perawat.
     */
    public function test_nurse_cannot_access_admin_routes(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();

        foreach (['/admin/dashboard', '/admin/perawat', '/admin/informasi-sistem'] as $adminRoute) {
            $response = $this->actingAs($nurse)->get($adminRoute);
            $response->assertRedirect(route('perawat.dashboard'));
            $response->assertSessionHas('error');
        }
    }

    /**
     * Admin tidak memiliki akses ke proses antrean perawat dan dialihkan ke dashboard admin.
     */
    public function test_admin_cannot_access_nurse_routes(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();

        $response = $this->actingAs($admin)->get('/perawat/antrean/proses');
        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('error');
    }

    /**
     * Pengguna yang sedang login dapat logout dengan aman.
     */
    public function test_authenticated_user_can_logout_successfully(): void
    {
        $user = User::where('email', 'sari.demo@jantera.local')->first();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Anda telah berhasil keluar dari sistem.');

        // Verifikasi pencatatan audit log logout
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action'  => AuditLog::ACTION_LOGOUT,
        ]);
    }

    /**
     * Halaman lupa & reset kata sandi dapat diakses oleh guest.
     */
    public function test_forgot_password_page_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
        $response->assertSee('Atur Ulang Kata Sandi');
        $response->assertSee('Alamat Email Terdaftar');
        $response->assertSee('Kata Sandi Baru');
    }

    /**
     * Pengguna dapat mereset kata sandi dengan email dan kata sandi saat ini yang valid, lalu tercatat di audit log.
     */
    public function test_user_can_reset_password_with_valid_email_and_audit_log(): void
    {
        // Buat user temporer untuk pengujian reset password
        $testUser = User::create([
            'name'      => 'Reset Pass Temp',
            'email'     => 'reset.temp.' . time() . '@jantera.local',
            'password'  => \Illuminate\Support\Facades\Hash::make('OldPass123!'),
            'role'      => User::ROLE_PERAWAT,
            'is_active' => true,
        ]);

        // Gagal jika kata sandi saat ini salah
        $wrongCurrent = $this->post('/forgot-password', [
            'email'                 => $testUser->email,
            'current_password'      => 'SalahPasswordLama!',
            'password'              => 'NewPasswordBaru999!',
            'password_confirmation' => 'NewPasswordBaru999!',
        ]);
        $wrongCurrent->assertSessionHasErrors('current_password');

        // Berhasil jika kata sandi saat ini benar
        $response = $this->post('/forgot-password', [
            'email'                 => $testUser->email,
            'current_password'      => 'OldPass123!',
            'password'              => 'NewPasswordBaru999!',
            'password_confirmation' => 'NewPasswordBaru999!',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');
        $response->assertSessionMissing('success');

        $loginAfterReset = $this->get(route('login'));
        $loginAfterReset->assertStatus(200);
        $this->assertEquals(
            1,
            substr_count($loginAfterReset->getContent(), 'Kata sandi akun Anda berhasil diatur ulang. Silakan masuk dengan kata sandi baru.')
        );

        $testUser->refresh();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('NewPasswordBaru999!', $testUser->password));

        // Audit log tercatat
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $testUser->id,
            'action'  => 'reset_password',
        ]);

        $testUser->delete();
    }

    /**
     * Permintaan reset password dengan email yang tidak terdaftar akan gagal validasi.
     */
    public function test_user_cannot_reset_password_with_unregistered_email(): void
    {
        $response = $this->post('/forgot-password', [
            'email'                 => 'tidak.ada@jantera.local',
            'password'              => 'NewPasswordBaru999!',
            'password_confirmation' => 'NewPasswordBaru999!',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
