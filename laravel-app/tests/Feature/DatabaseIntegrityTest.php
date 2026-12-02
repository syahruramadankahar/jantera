<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Examination;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseIntegrityTest extends TestCase
{
    /**
     * Verifikasi bahwa 5 tabel utama database telah terpasang.
     */
    public function test_five_main_tables_exist_in_database(): void
    {
        $this->assertTrue(Schema::hasTable('users'), 'Tabel users harus tersedia.');
        $this->assertTrue(Schema::hasTable('patients'), 'Tabel patients harus tersedia.');
        $this->assertTrue(Schema::hasTable('examinations'), 'Tabel examinations harus tersedia.');
        $this->assertTrue(Schema::hasTable('queues'), 'Tabel queues harus tersedia.');
        $this->assertTrue(Schema::hasTable('audit_logs'), 'Tabel audit_logs harus tersedia.');
    }

    /**
     * Verifikasi integritas akun pengguna hasil seeder.
     */
    public function test_seeded_users_exist_with_correct_roles_and_status(): void
    {
        // 1. Akun Admin
        $admin = User::where('email', 'admin@jantera.local')->first();
        $this->assertNotNull($admin, 'Akun Admin seeder (admin@jantera.local) harus tersedia.');
        $this->assertEquals(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue($admin->is_active);
        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isPerawat());

        // 2. Akun Perawat Aktif (Sari Dewi)
        $perawatAktif = User::where('email', 'sari.demo@jantera.local')->first();
        $this->assertNotNull($perawatAktif, 'Akun Perawat seeder aktif (sari.demo@jantera.local) harus tersedia.');
        $this->assertEquals(User::ROLE_PERAWAT, $perawatAktif->role);
        $this->assertTrue($perawatAktif->is_active);
        $this->assertTrue($perawatAktif->isPerawat());
        $this->assertFalse($perawatAktif->isAdmin());

        // 3. Akun Perawat Nonaktif (Rina Kusuma)
        $perawatNonaktif = User::where('email', 'rina.demo@jantera.local')->first();
        $this->assertNotNull($perawatNonaktif, 'Akun Perawat seeder nonaktif (rina.demo@jantera.local) harus tersedia.');
        $this->assertEquals(User::ROLE_PERAWAT, $perawatNonaktif->role);
        $this->assertFalse($perawatNonaktif->is_active);
    }

    /**
     * Verifikasi hashing kata sandi akun seeder menggunakan Bcrypt/Argon.
     */
    public function test_passwords_are_properly_hashed(): void
    {
        $admin = User::where('email', 'admin@jantera.local')->first();
        $this->assertNotNull($admin);
        $this->assertTrue(Hash::check('Admin@Jantera2026!', $admin->password), 'Password admin harus cocok dengan hashing.');

        $perawat = User::where('email', 'sari.demo@jantera.local')->first();
        $this->assertNotNull($perawat);
        $this->assertTrue(Hash::check('Perawat@Demo2026!', $perawat->password), 'Password perawat harus cocok dengan hashing.');
    }

    /**
     * Verifikasi relasi Eloquent antar model tanpa merusak data.
     */
    public function test_eloquent_relationships_definition(): void
    {
        $user = new User();
        $this->assertInstanceOf(HasMany::class, $user->examinations());
        $this->assertInstanceOf(HasMany::class, $user->auditLogs());

        $auditLog = new AuditLog();
        $this->assertInstanceOf(BelongsTo::class, $auditLog->user());

        $patient = new Patient();
        $this->assertInstanceOf(HasMany::class, $patient->examinations());

        $examination = new Examination();
        $this->assertInstanceOf(BelongsTo::class, $examination->patient());
        $this->assertInstanceOf(BelongsTo::class, $examination->user());
        $this->assertInstanceOf(HasOne::class, $examination->queue());

        $queue = new Queue();
        $this->assertInstanceOf(BelongsTo::class, $queue->examination());
    }

    /**
     * Verifikasi bahwa 13 atribut klinis tersimpan langsung di tabel master patients (RME terpusat).
     */
    public function test_patients_table_contains_thirteen_clinical_attributes(): void
    {
        $clinicalColumns = [
            'age', 'sex', 'cp', 'trestbps', 'chol', 'fbs',
            'restecg', 'thalach', 'exang', 'oldpeak', 'slope', 'ca', 'thal'
        ];

        foreach ($clinicalColumns as $column) {
            $this->assertTrue(
                Schema::hasColumn('patients', $column),
                "Kolom {$column} harus tersedia di tabel patients."
            );
        }

        $patient = Patient::first();
        $this->assertNotNull($patient, 'Setidaknya satu pasien seeder harus ada.');
        $this->assertIsArray($patient->clinical_profile);
        $this->assertArrayHasKey('age', $patient->clinical_profile);
        $this->assertArrayHasKey('cp_label', $patient->clinical_profile);
        $this->assertArrayHasKey('thal_label', $patient->clinical_profile);
    }
}
