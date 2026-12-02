<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Queue;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminWorkflowTest extends TestCase
{
    /**
     * Dashboard admin dapat diakses oleh Admin dan memuat metrik agregat.
     */
    public function test_admin_dashboard_can_be_accessed_by_admin(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();
        $this->assertNotNull($admin);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Admin');
        $response->assertSee('PERAWAT AKTIF');
        $response->assertSee('ANTREAN HARI INI');
        $response->assertSee('NOMOR DITERBITKAN');
        $response->assertSee('PASIEN SIMULASI TERSEDIA');
        $response->assertSee('Akses Cepat Operasional');
        $response->assertSee('Tabel Aktivitas Sistem Terbaru');
        $response->assertSee('Status Layanan Lokal');
        $response->assertSee('janteraPageLoader', false);
        $response->assertSee('sidebarToggleBtn', false);
        $response->assertSee('Navigasi Halaman');
        $response->assertDontSee('Peringatan Klinis:');
    }

    /**
     * Perawat tidak memiliki akses ke Dashboard Admin (dialihkan atau 403).
     */
    public function test_admin_dashboard_cannot_be_accessed_by_nurse(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();
        $this->assertNotNull($nurse);

        $response = $this->actingAs($nurse)->get(route('admin.dashboard'));

        // Middleware role:admin akan me-redirect non-admin ke dashboard perannya
        $response->assertRedirect(route('perawat.dashboard'));
    }

    /**
     * Halaman manajemen perawat dapat diakses dan menampilkan daftar akun.
     */
    public function test_admin_can_view_nurse_management_page(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();

        $response = $this->actingAs($admin)->get(route('admin.perawat.index'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen Akun Perawat');
        $response->assertSee('TOTAL AKUN PERAWAT');
        $response->assertSee('AKUN AKTIF');
        $response->assertSee('Tambah Akun Perawat');
    }

    /**
     * Admin dapat membuat akun perawat baru dengan password ter-hash dan audit log tercatat.
     */
    public function test_admin_can_create_new_nurse_with_hashed_password_and_audit_log(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();
        $uniqueEmail = 'perawat.test.' . time() . '@jantera.local';

        $payload = [
            'name'      => 'Suster Test Unit',
            'email'     => $uniqueEmail,
            'password'  => 'Rahasia12345!',
            'is_active' => '1',
        ];

        $response = $this->actingAs($admin)->post(route('admin.perawat.store'), $payload);

        $response->assertRedirect(route('admin.perawat.index'));
        $response->assertSessionHas('success');

        // Pastikan akun tersimpan di database
        $createdNurse = User::where('email', $uniqueEmail)->first();
        $this->assertNotNull($createdNurse);
        $this->assertEquals('Suster Test Unit', $createdNurse->name);
        $this->assertEquals(User::ROLE_PERAWAT, $createdNurse->role);
        $this->assertTrue($createdNurse->is_active);

        // Pastikan kata sandi ter-hash (Bukan plain text)
        $this->assertTrue(Hash::check('Rahasia12345!', $createdNurse->password));
        $this->assertNotEquals('Rahasia12345!', $createdNurse->password);

        // Pastikan tercatat di audit log
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action'  => AuditLog::ACTION_CREATE_NURSE,
        ]);

        // Bersihkan data uji agar database tetap rapi
        $createdNurse->delete();
    }

    /**
     * Admin dapat memperbarui informasi akun perawat dan tercatat di audit log.
     */
    public function test_admin_can_update_nurse_details_and_audit_log(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();
        
        // Buat akun perawat sementara
        $testNurse = User::create([
            'name'      => 'Perawat Update Temp',
            'email'     => 'nurse.update.temp.' . time() . '@jantera.local',
            'password'  => Hash::make('PasswordAwal123!'),
            'role'      => User::ROLE_PERAWAT,
            'is_active' => true,
        ]);

        $updatePayload = [
            'name'      => 'Perawat Updated Name',
            'email'     => $testNurse->email,
            'password'  => '', // Biarkan kosong jika tidak ingin ganti password
            'is_active' => '1',
        ];

        $response = $this->actingAs($admin)->put(route('admin.perawat.update', $testNurse->id), $updatePayload);

        $response->assertRedirect(route('admin.perawat.index'));
        $response->assertSessionHas('success');

        $testNurse->refresh();
        $this->assertEquals('Perawat Updated Name', $testNurse->name);

        // Verifikasi audit log update_nurse
        $this->assertDatabaseHas('audit_logs', [
            'user_id'     => $admin->id,
            'action'      => 'update_nurse',
            'entity_id'   => $testNurse->id,
        ]);

        // Bersihkan data uji
        $testNurse->delete();
    }

    /**
     * Admin dapat melakukan toggle status aktif/nonaktif akun perawat.
     */
    public function test_admin_can_toggle_nurse_status_and_audit_log(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();

        // Buat akun perawat aktif sementara
        $testNurse = User::create([
            'name'      => 'Perawat Toggle Temp',
            'email'     => 'nurse.toggle.temp.' . time() . '@jantera.local',
            'password'  => Hash::make('PasswordAwal123!'),
            'role'      => User::ROLE_PERAWAT,
            'is_active' => true,
        ]);

        // 1. Toggle ke Nonaktif
        $response1 = $this->actingAs($admin)->patch(route('admin.perawat.toggle-status', $testNurse->id));
        $response1->assertRedirect(route('admin.perawat.index'));
        $testNurse->refresh();
        $this->assertFalse($testNurse->is_active);

        $this->assertDatabaseHas('audit_logs', [
            'user_id'   => $admin->id,
            'action'    => AuditLog::ACTION_DEACTIVATE_NURSE,
            'entity_id' => $testNurse->id,
        ]);

        // 2. Toggle kembali ke Aktif
        $response2 = $this->actingAs($admin)->patch(route('admin.perawat.toggle-status', $testNurse->id));
        $response2->assertRedirect(route('admin.perawat.index'));
        $testNurse->refresh();
        $this->assertTrue($testNurse->is_active);

        $this->assertDatabaseHas('audit_logs', [
            'user_id'   => $admin->id,
            'action'    => AuditLog::ACTION_ACTIVATE_NURSE,
            'entity_id' => $testNurse->id,
        ]);

        // Bersihkan data uji
        $testNurse->delete();
    }

    /**
     * Admin dapat melihat riwayat antrean global dan melakukan filter.
     */
    public function test_admin_can_view_global_queue_history_and_filter(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();

        // Akses tanpa filter
        $response = $this->actingAs($admin)->get(route('admin.antrean.riwayat'));
        $response->assertStatus(200);
        $response->assertSee('Riwayat Antrean Global');
        $response->assertSee('Distribusi Antrean Mingguan');
        $response->assertSee('Prioritas (A)');
        $response->assertSee('Reguler (B)');
        $response->assertSee('hasil evaluasi simulasi');
        $response->assertDontSee('Peringatan Klinis:');

        // Akses dengan filter kategori A & verifikasi pagination kustom mempertahankan query
        $responseFiltered = $this->actingAs($admin)->get(route('admin.antrean.riwayat', ['kategori' => 'A']));
        $responseFiltered->assertStatus(200);
        $responseFiltered->assertSee('Menampilkan', false);
        $responseFiltered->assertSee('<input type="hidden" name="kategori" value="A">', false);
    }

    /**
     * Admin dapat mengakses halaman statistik dan analitik antrean.
     */
    public function test_admin_can_view_statistics_page(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();

        $response = $this->actingAs($admin)->get(route('admin.statistik'));

        $response->assertStatus(200);
        $response->assertSee('Statistik & Analitik Antrean', false);
        $response->assertSee('TOTAL NOMOR DITERBITKAN');
        $response->assertSee('PRIORITAS (A)');
        $response->assertSee('REGULER (B)');
        $response->assertSee('Aktivitas Pemrosesan Stasiun Perawat');
    }

    /**
     * Admin dapat mengakses halaman informasi sistem & model baseline beserta batasan etika.
     */
    public function test_admin_can_view_system_info_and_ethical_disclaimers(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();

        $response = $this->actingAs($admin)->get(route('admin.informasi-sistem'));

        $response->assertStatus(200);
        $response->assertSee('Informasi Sistem & Model Baseline', false);
        $response->assertSee('Peringatan Klinis:');
        $response->assertDontSee('num = 1–4');
        $response->assertSee('Batasan Etika Sistem & Kepatuhan Regulasi Medis', false);
        $response->assertSee('Bukan Diagnosis Medis');
        $response->assertSee('Privasi Data Ketat');
        $response->assertSee('AKURASI MODEL');
        $response->assertSee('85.48%');
        $response->assertSee('SENSITIVITAS (RECALL)');
        $response->assertSee('79.86%');
        $response->assertSee('SPESIFISITAS');
        $response->assertSee('90.24%');
        $response->assertSee('Simulasi Ambang Keputusan (Decision Threshold)', false);
        $response->assertSee('Kamus Data: 13 Atribut Klinis Input Model');
    }

    /**
     * Pengguna dapat mengelola profil (mengubah nama, email, dan kata sandi dengan verifikasi sandi lama).
     * Profil Admin tidak menampilkan kartu "Total Antrean Dikelola".
     */
    public function test_user_can_update_profile_and_password(): void
    {
        $suffix = time() . rand(10, 99);
        $testAdmin = User::create([
            'name'      => 'Pengguna Profile Test',
            'email'     => "profile.admin.{$suffix}@jantera.local",
            'password'  => Hash::make('OldPassword123!'),
            'role'      => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $testNurse = User::create([
            'name'      => 'Perawat Profile Test',
            'email'     => "profile.nurse.{$suffix}@jantera.local",
            'password'  => Hash::make('NursePass123!'),
            'role'      => User::ROLE_PERAWAT,
            'is_active' => true,
        ]);

        // 1. Admin akses profil: kartu "Total Antrean Dikelola" tidak tampil, email tidak readonly
        $responseAdminView = $this->actingAs($testAdmin)->get(route('profile.edit'));
        $responseAdminView->assertStatus(200);
        $responseAdminView->assertSee('Profil Pengguna');
        $responseAdminView->assertSee('Pengguna Profile Test');
        $responseAdminView->assertDontSee('Total Antrean Dikelola');

        // Perawat akses profil: kartu "Pasien Dievaluasi" tampil
        $responseNurseView = $this->actingAs($testNurse)->get(route('profile.edit'));
        $responseNurseView->assertStatus(200);
        $responseNurseView->assertSee('Pasien Dievaluasi');

        // 2. Perbarui Nama dan Email Admin & Perawat
        $newAdminEmail = "profile.admin.updated.{$suffix}@jantera.local";
        $responseUpdateAdmin = $this->actingAs($testAdmin)->put(route('profile.update'), [
            'name'  => 'Nama Baru Profile Test',
            'email' => $newAdminEmail,
        ]);
        $responseUpdateAdmin->assertRedirect(route('profile.edit'));
        $responseUpdateAdmin->assertSessionHas('success');
        $testAdmin->refresh();
        $this->assertEquals('Nama Baru Profile Test', $testAdmin->name);
        $this->assertEquals($newAdminEmail, $testAdmin->email);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $testAdmin->id,
            'action'  => 'update_profile',
        ]);

        $newNurseEmail = "profile.nurse.updated.{$suffix}@jantera.local";
        $responseUpdateNurse = $this->actingAs($testNurse)->put(route('profile.update'), [
            'name'  => 'Nama Baru Perawat Test',
            'email' => $newNurseEmail,
        ]);
        $responseUpdateNurse->assertRedirect(route('profile.edit'));
        $testNurse->refresh();
        $this->assertEquals($newNurseEmail, $testNurse->email);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $testNurse->id,
            'action'  => 'update_profile',
        ]);

        // 2b. Ditolak jika email sudah dipakai akun lain
        $responseDupEmail = $this->actingAs($testNurse)->put(route('profile.update'), [
            'name'  => 'Nama Baru Perawat Test',
            'email' => $newAdminEmail,
        ]);
        $responseDupEmail->assertSessionHasErrors(['email']);

        // 3. Uji Validasi Password: Password lama salah & konfirmasi tidak cocok
        $responseWrongPass = $this->actingAs($testAdmin)->put(route('profile.update'), [
            'current_password'      => 'SalahPassword!',
            'password'              => 'PasswordBaru999!',
            'password_confirmation' => 'PasswordBaru999!',
        ]);
        $responseWrongPass->assertSessionHasErrors(['current_password']);

        $responseMismatchPass = $this->actingAs($testAdmin)->put(route('profile.update'), [
            'current_password'      => 'OldPassword123!',
            'password'              => 'PasswordBaru999!',
            'password_confirmation' => 'TidakCocok999!',
        ]);
        $responseMismatchPass->assertSessionHasErrors(['password']);

        // 4. Perbarui Password dengan Password Lama & Konfirmasi yang Benar
        $responseCorrectPass = $this->actingAs($testAdmin)->put(route('profile.update'), [
            'current_password'      => 'OldPassword123!',
            'password'              => 'NewPasswordBaru123!',
            'password_confirmation' => 'NewPasswordBaru123!',
        ]);
        $responseCorrectPass->assertRedirect(route('profile.edit'));
        $responseCorrectPass->assertSessionHas('success');

        $testAdmin->refresh();
        $this->assertTrue(Hash::check('NewPasswordBaru123!', $testAdmin->password));
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $testAdmin->id,
            'action'  => 'update_password',
        ]);

        // Bersihkan data pengguna uji dan log uji
        AuditLog::whereIn('user_id', [$testAdmin->id, $testNurse->id])->delete();
        $testAdmin->delete();
        $testNurse->delete();
    }

    /**
     * Admin dapat membuka dan mencetak tiket antrean pasien.
     */
    public function test_admin_can_view_and_print_queue_ticket(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();
        $queue = Queue::latest('id')->first();
        $this->assertNotNull($queue);

        $response = $this->actingAs($admin)->get(route('admin.antrean.hasil', $queue->id));

        $response->assertStatus(200);
        $response->assertSee($queue->queue_number);
        $response->assertSee('Cetak Tiket Antrean');
        $response->assertSee('Kembali ke Riwayat Antrean');
    }

    /**
     * Admin dapat menghapus akun perawat dengan aman (foreign key preserved) dan tercatat di audit log.
     */
    public function test_admin_can_delete_nurse_with_foreign_key_safety_and_audit_log(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();

        // Buat akun perawat sementara
        $testNurse = User::create([
            'name'      => 'Perawat Delete Temp',
            'email'     => 'nurse.delete.temp.' . time() . '@jantera.local',
            'password'  => Hash::make('PasswordAwal123!'),
            'role'      => User::ROLE_PERAWAT,
            'is_active' => true,
        ]);
        $nurseId = $testNurse->id;

        $response = $this->actingAs($admin)->delete(route('admin.perawat.destroy', $testNurse->id));

        $response->assertRedirect(route('admin.perawat.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $nurseId]);

        // Verifikasi audit log
        $this->assertDatabaseHas('audit_logs', [
            'user_id'   => $admin->id,
            'action'    => 'delete_nurse',
            'entity_id' => $nurseId,
        ]);
    }

    /**
     * Admin dapat memperbarui kategori dan status antrean.
     */
    public function test_admin_can_update_queue_category_and_status(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();
        $queue = Queue::first();
        if (! $queue) {
            $patient = \App\Models\Patient::first();
            $exam = \App\Models\Examination::create([
                'patient_id'        => $patient->id,
                'user_id'           => $admin->id,
                'age'               => 55,
                'sex'               => 1,
                'cp'                => 2,
                'trestbps'          => 130,
                'chol'              => 220,
                'fbs'               => 0,
                'restecg'           => 1,
                'thalach'           => 140,
                'exang'             => 0,
                'oldpeak'           => 1.2,
                'slope'             => 2,
                'ca'                => 0,
                'thal'              => 2,
                'queue_category'    => 'A',
                'model_class'       => 1,
                'model_probability' => 0.65,
                'processing_status' => 'completed',
                'processed_at'      => now(),
            ]);

            $queue = Queue::create([
                'examination_id' => $exam->id,
                'queue_number'   => 'A-001',
                'queue_category' => 'A',
                'status'         => 'generated',
                'generated_at'   => now(),
            ]);
        }
        $this->assertNotNull($queue);

        $originalCategory = $queue->queue_category;
        $originalStatus = $queue->status;
        $newCategory = ($originalCategory === 'A') ? 'B' : 'A';

        $response = $this->actingAs($admin)->put(route('admin.antrean.update', $queue->id), [
            'queue_category' => $newCategory,
            'status'         => 'processing',
        ]);

        $response->assertRedirect(route('admin.antrean.riwayat'));
        $response->assertSessionHas('success');

        $queue->refresh();
        $this->assertEquals($newCategory, $queue->queue_category);
        $this->assertEquals('processing', $queue->status);

        // Verifikasi audit log
        $this->assertDatabaseHas('audit_logs', [
            'user_id'   => $admin->id,
            'action'    => 'update_queue',
            'entity_id' => $queue->id,
        ]);

        // Kembalikan kategori & status ke keadaan semula agar data demo tidak berubah
        $queue->queue_category = $originalCategory;
        $queue->status = $originalStatus;
        $queue->save();
        if ($queue->examination) {
            $queue->examination->queue_category = $originalCategory;
            $queue->examination->save();
        }
        AuditLog::where('user_id', $admin->id)
            ->where('action', 'update_queue')
            ->where('entity_id', $queue->id)
            ->latest('id')
            ->limit(1)
            ->delete();
    }

    /**
     * Admin dapat menghapus rekaman nomor antrean dan tercatat di audit log.
     */
    public function test_admin_can_delete_queue_and_audit_log(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();

        // Buat antrean temporer
        $patient = \App\Models\Patient::first();
        $exam = \App\Models\Examination::create([
            'patient_id'        => $patient->id,
            'user_id'           => $admin->id,
            'age'               => 50,
            'sex'               => 1,
            'cp'                => 1,
            'trestbps'          => 120,
            'chol'              => 200,
            'fbs'               => 0,
            'restecg'           => 0,
            'thalach'           => 150,
            'exang'             => 0,
            'oldpeak'           => 1.0,
            'slope'             => 1,
            'ca'                => 0,
            'thal'              => 2,
            'queue_category'    => 'B',
            'model_class'       => 0,
            'model_probability' => 0.20,
            'processing_status' => 'completed',
            'processed_at'      => now(),
        ]);

        $tempQueue = Queue::create([
            'examination_id' => $exam->id,
            'queue_number'   => 'B-999',
            'queue_category' => 'B',
            'status'         => 'generated',
            'generated_at'   => now(),
        ]);
        $queueId = $tempQueue->id;

        $response = $this->actingAs($admin)->delete(route('admin.antrean.destroy', $tempQueue->id));

        $response->assertRedirect(route('admin.antrean.riwayat'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('queues', ['id' => $queueId]);

        // Verifikasi audit log
        $this->assertDatabaseHas('audit_logs', [
            'user_id'   => $admin->id,
            'action'    => 'delete_queue',
            'entity_id' => $queueId,
        ]);

        // Bersihkan pemeriksaan temporer
        $exam->delete();
    }

    /**
     * Admin dapat membuka halaman cetak laporan ringkasan operasional & statistik resmi.
     */
    public function test_admin_can_view_printable_statistics_sheet(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();

        $response = $this->actingAs($admin)->get(route('admin.statistik.cetak'));

        $response->assertStatus(200);
        $response->assertSee('RUMAH SAKIT JANTERA');
        $response->assertSee('LAPORAN RINGKASAN OPERASIONAL', false);
        $response->assertSee('STATISTIK ANTREAN POLI JANTUNG', false);
        $response->assertSee('TOTAL NOMOR TERBIT');
        $response->assertSee('Kontribusi Perawat Layanan Antrean Poli Jantung');
        $response->assertSee('Riwayat Penapisan Antrean Terbaru');
    }
}
