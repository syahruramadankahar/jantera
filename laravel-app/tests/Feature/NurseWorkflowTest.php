<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Examination;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NurseWorkflowTest extends TestCase
{
    /**
     * Dashboard perawat dapat diakses dan menampilkan data statistik.
     */
    public function test_nurse_dashboard_can_be_accessed(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();
        $this->assertNotNull($nurse);

        $response = $this->actingAs($nurse)->get(route('perawat.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Perawat');
        $response->assertSee('Selamat datang, Sari Dewi!');
        $response->assertSee('ANTREAN DIPROSES HARI INI');
        $response->assertSee('TOTAL PASIEN SIMULASI TERSEDIA');
        $response->assertSee('Data simulasi dari UCI Cleveland');
        $response->assertDontSee('terenkripsi');
        $response->assertSee('Status Layanan Lokal');
        $response->assertSee('janteraPageLoader', false);
        $response->assertSee('sidebarToggleBtn', false);
        $response->assertDontSee('Peringatan Klinis:');
    }

    /**
     * Halaman proses antrean dapat diakses dan memuat data pasien uji.
     */
    public function test_queue_process_page_can_be_accessed(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();

        $response = $this->actingAs($nurse)->get(route('perawat.antrean.proses'));

        $response->assertStatus(200);
        $response->assertSee('Cari & Proses Antrean');
        $response->assertSee('Cari Pasien (Simulasi)');
        $response->assertSee('Data Pemeriksaan Pasien (13 Parameter)');
        $response->assertSee('Proses Antrean');
        $response->assertSee('Peringatan Klinis:');
        $response->assertDontSee('num = 1–4');
        $response->assertSee('Data Rekam Medis Pasien');
        $response->assertSee('Data pemeriksaan di bawah ini diambil secara otomatis dari rekam medis pasien untuk menentukan prioritas antrean.');
    }

    /**
     * Endpoint pencarian pasien mengembalikan data JSON dengan format 13 atribut.
     */
    public function test_patient_search_api_returns_json(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();
        $patient = Patient::first();
        $this->assertNotNull($patient);

        $response = $this->actingAs($nurse)->get(route('perawat.antrean.search', ['q' => '3201']));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'patient_code',
                'masked_nik',
                'display_name',
                'clinical' => [
                    'age', 'sex', 'cp', 'trestbps', 'chol', 'fbs',
                    'restecg', 'thalach', 'exang', 'oldpeak', 'slope', 'ca', 'thal'
                ]
            ]
        ]);

        // Verifikasi pencarian via nama, kode RM-xxxx, dan NIK 16 digit utuh
        foreach (['Budi Santoso', 'RM-0001', '3201011805650001'] as $keyword) {
            $res = $this->actingAs($nurse)->get(route('perawat.antrean.search', ['q' => $keyword]));
            $res->assertStatus(200);
            $res->assertJsonFragment(['patient_code' => 'RM-0001']);
        }
    }

    /**
     * Perawat dapat memproses data 13 atribut klinis, menghasilkan antrean, dan mencatat audit log.
     */
    public function test_nurse_can_process_queue_with_13_attributes(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();
        $patient = Patient::create([
            'patient_code' => 'RM-TEST-' . uniqid(),
            'display_name' => 'Pasien Proses Test',
            'masked_nik'   => '737100000000' . rand(1000, 9999),
            'age' => 45, 'sex' => 1, 'cp' => 3, 'trestbps' => 130, 'chol' => 240,
            'fbs' => 0, 'restecg' => 1, 'thalach' => 150, 'exang' => 0,
            'oldpeak' => 2.0, 'slope' => 1, 'ca' => 0, 'thal' => 3,
        ]);

        $mockUrl = env('PREDICTION_API_URL', 'http://127.0.0.1:8001/predict');
        Http::fake([
            $mockUrl => Http::response([
                'probability'    => 0.2450,
                'class'          => 0,
                'queue_category' => 'Reguler',
            ], 200),
        ]);

        $clinicalPayload = [
            'patient_id' => $patient->id,
            'age'        => 45,
            'sex'        => 1,
            'cp'         => 3,
            'trestbps'   => 130,
            'chol'       => 240,
            'fbs'        => 0,
            'restecg'    => 1,
            'thalach'    => 150,
            'exang'      => 0,
            'oldpeak'    => '2.0',
            'slope'      => 1,
            'ca'         => 0,
            'thal'       => 2,
        ];

        $response = $this->actingAs($nurse)->post(route('perawat.antrean.proses.store'), $clinicalPayload);

        $response->assertSessionHasNoErrors();

        // Verifikasi examination tersimpan
        $examination = Examination::where('patient_id', $patient->id)
            ->where('user_id', $nurse->id)
            ->latest('id')
            ->first();
        $this->assertNotNull($examination);
        $this->assertEquals(45, $examination->age);
        $this->assertEquals(Examination::STATUS_COMPLETED, $examination->processing_status);

        // Verifikasi queue tersimpan
        $queue = Queue::where('examination_id', $examination->id)->first();
        $this->assertNotNull($queue);
        $this->assertNotEmpty($queue->queue_number);
        $this->assertNotEmpty($queue->queue_category);

        // Verifikasi redirect ke halaman hasil
        $response->assertRedirect(route('perawat.antrean.hasil', $queue->id));

        // Verifikasi audit log tercatat
        $this->assertDatabaseHas('audit_logs', [
            'user_id'   => $nurse->id,
            'action'    => AuditLog::ACTION_PROCESS_QUEUE,
            'entity_id' => $queue->id,
        ]);

        // Cleanup data uji
        AuditLog::where('action', AuditLog::ACTION_PROCESS_QUEUE)->where('entity_id', $queue->id)->delete();
        $queue->delete();
        $examination->delete();
        $patient->delete();
    }

    /**
     * Pasien yang sama dapat diproses kembali di hari yang sama dan menghasilkan nomor antrean berurut baru.
     */
    public function test_same_patient_can_be_processed_multiple_times_sequentially(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();
        $patient = Patient::create([
            'patient_code' => 'RM-SEQ-' . uniqid(),
            'display_name' => 'Pasien Proses Berurut',
            'masked_nik'   => '737100000001' . rand(1000, 9999),
            'age' => 55, 'sex' => 1, 'cp' => 4, 'trestbps' => 145, 'chol' => 250,
            'fbs' => 0, 'restecg' => 1, 'thalach' => 130, 'exang' => 1,
            'oldpeak' => 1.8, 'slope' => 2, 'ca' => 1, 'thal' => 7,
        ]);

        $mockUrl = env('PREDICTION_API_URL', 'http://127.0.0.1:8001/predict');
        Http::fake([
            $mockUrl => Http::response([
                'probability'    => 0.8500,
                'class'          => 1,
                'queue_category' => 'Prioritas',
            ], 200),
        ]);

        $payload = [
            'patient_id' => $patient->id,
            'age' => 55, 'sex' => 1, 'cp' => 4, 'trestbps' => 145, 'chol' => 250,
            'fbs' => 0, 'restecg' => 1, 'thalach' => 130, 'exang' => 1,
            'oldpeak' => '1.8', 'slope' => 2, 'ca' => 1, 'thal' => 7,
        ];

        // Proses pertama berhasil
        $firstResponse = $this->actingAs($nurse)->post(route('perawat.antrean.proses.store'), $payload);
        $firstExam = Examination::where('patient_id', $patient->id)->latest('id')->first();
        $this->assertNotNull($firstExam);
        $firstQueue = Queue::where('examination_id', $firstExam->id)->first();
        $this->assertNotNull($firstQueue);
        $firstResponse->assertRedirect(route('perawat.antrean.hasil', $firstQueue->id));

        // Proses kedua di hari yang sama juga berhasil dengan nomor antrean baru berurut
        $secondResponse = $this->actingAs($nurse)->post(route('perawat.antrean.proses.store'), $payload);
        $secondExam = Examination::where('patient_id', $patient->id)->where('id', '>', $firstExam->id)->latest('id')->first();
        $this->assertNotNull($secondExam);
        $secondQueue = Queue::where('examination_id', $secondExam->id)->first();
        $this->assertNotNull($secondQueue);
        $this->assertNotEquals($firstQueue->queue_number, $secondQueue->queue_number);
        $secondResponse->assertRedirect(route('perawat.antrean.hasil', $secondQueue->id));

        // Cleanup
        AuditLog::where('action', AuditLog::ACTION_PROCESS_QUEUE)->whereIn('entity_id', [$firstQueue->id, $secondQueue->id])->delete();
        $secondQueue->delete();
        $firstQueue->delete();
        $secondExam->delete();
        $firstExam->delete();
        $patient->delete();
    }

    /**
     * Halaman hasil antrean mematuhi Aturan Keras 5:
     * Dilarang menampilkan probabilitas atau label diagnosis klinis.
     */
    public function test_queue_result_page_obeys_guardrail_five(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();
        $queue = Queue::latest('id')->first();
        $this->assertNotNull($queue);

        $response = $this->actingAs($nurse)->get(route('perawat.antrean.hasil', $queue->id));

        $response->assertStatus(200);
        $response->assertSee('Pemrosesan Berhasil');
        $response->assertSee('KATEGORI ANTREAN');
        $response->assertSee('NOMOR ANTREAN');
        $response->assertSee($queue->queue_number);
        $response->assertSee('Peringatan Klinis:');
        $response->assertDontSee('num = 1–4');
        $response->assertSee('Kontribusi Seluruh 13 Atribut Klinis pada Kategori Antrean');
        $response->assertSee('13 Atribut Dianalisis');
        $response->assertSee('Cara Membaca (Agar Tidak Salah Tafsir):');
        $response->assertSee('Pengaruh Utama');
        $response->assertSee('Jumlah Pembuluh Darah Utama');

        // Pastikan TIDAK ADA teks persentase probabilitas model atau vonis penyakit klinis
        $response->assertDontSee('model_probability');
        $response->assertDontSee('Tingkat Keparahan Penyakit:');

        // Verifikasi riwayat lama dengan factor_contributions null tetap aman dibuka detailnya
        $legacyQueue = Queue::whereHas('examination', function ($q) use ($nurse) {
            $q->where('user_id', $nurse->id)->whereNull('factor_contributions');
        })->latest('id')->first();
        if ($legacyQueue) {
            $legacyResponse = $this->actingAs($nurse)->get(route('perawat.antrean.riwayat.show', $legacyQueue->id));
            $legacyResponse->assertStatus(200);
            $legacyResponse->assertSee('Kontribusi Seluruh 13 Atribut Klinis pada Kategori Antrean');
            $legacyResponse->assertSee('13 Atribut Dianalisis');
        }
    }

    /**
     * Halaman riwayat antrean dapat diakses dan menampilkan data antrean perawat.
     */
    public function test_nurse_queue_history_page_can_be_accessed(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();

        $response = $this->actingAs($nurse)->get(route('perawat.antrean.riwayat'));

        $response->assertStatus(200);
        $response->assertSee('Riwayat Antrean');
        $response->assertSee('TOTAL RIWAYAT');
        $response->assertSee('Daftar Riwayat Antrean');
        $response->assertSee('hasil evaluasi simulasi');
        $response->assertDontSee('Peringatan Klinis:');
    }

    /**
     * Perawat dapat mendaftarkan pasien uji baru dengan 13 parameter klinis (Simpan Data Saja).
     */
    public function test_nurse_can_register_new_patient_save_only(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();
        $patientName = 'Pasien Simulasi Uji ' . uniqid();

        $payload = [
            'action_type' => 'save_only',
            'name'        => $patientName,
            'nik_masked'  => '7371123456780001',
            'age'         => 58,
            'sex'         => 1,
            'cp'          => 4,
            'trestbps'    => 145,
            'chol'        => 280,
            'fbs'         => 1,
            'restecg'     => 2,
            'thalach'     => 120,
            'exang'       => 1,
            'oldpeak'     => '2.6',
            'slope'       => 2,
            'ca'          => 2,
            'thal'        => 7,
        ];

        $response = $this->actingAs($nurse)->post(route('perawat.pasien.store'), $payload);

        $response->assertRedirect(route('perawat.antrean.proses'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('registered_patient_code');

        // Verifikasi pasien tersimpan di database
        $patient = Patient::where('display_name', $patientName)->first();
        $this->assertNotNull($patient);
        $this->assertStringStartsWith('RM-', $patient->patient_code);
        $this->assertEquals(58, $patient->age);
        $this->assertEquals(2, $patient->ca);
        $this->assertEquals(7, $patient->thal);

        // Verifikasi audit log pendaftaran pasien
        $this->assertDatabaseHas('audit_logs', [
            'user_id'   => $nurse->id,
            'action'    => AuditLog::ACTION_CREATE_PATIENT,
            'entity_id' => $patient->id,
        ]);

        // Cleanup data uji agar tidak mencemari database aktif
        AuditLog::where('action', AuditLog::ACTION_CREATE_PATIENT)->where('entity_id', $patient->id)->delete();
        $patient->delete();
    }

    /**
     * Perawat dapat mendaftarkan pasien baru dan langsung menerbitkan nomor antrean.
     */
    public function test_nurse_can_register_and_immediately_process_queue(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();
        $patientName = 'Pasien Langsung Proses ' . uniqid();

        $mockUrl = env('PREDICTION_API_URL', 'http://127.0.0.1:8001/predict');
        Http::fake([
            $mockUrl => Http::response([
                'probability'    => 0.9450,
                'class'          => 1,
                'queue_category' => 'Prioritas',
            ], 200),
        ]);

        $payload = [
            'action_type' => 'save_and_process',
            'name'        => $patientName,
            'age'         => 63,
            'sex'         => 1,
            'cp'          => 4,
            'trestbps'    => 160,
            'chol'        => 290,
            'fbs'         => 0,
            'restecg'     => 2,
            'thalach'     => 108,
            'exang'       => 1,
            'oldpeak'     => '3.2',
            'slope'       => 2,
            'ca'          => 3,
            'thal'        => 7,
        ];

        $response = $this->actingAs($nurse)->post(route('perawat.pasien.store'), $payload);

        $patient = Patient::where('display_name', $patientName)->first();
        $this->assertNotNull($patient);

        $queue = Queue::whereHas('examination', function ($q) use ($patient) {
            $q->where('patient_id', $patient->id);
        })->latest('id')->first();

        $this->assertNotNull($queue);
        $this->assertStringStartsWith('A-', $queue->queue_number); // Risiko tinggi -> Prioritas A
        $this->assertEquals('A', $queue->queue_category);

        $response->assertRedirect(route('perawat.antrean.hasil', $queue->id));
        $response->assertSessionHas('success');

        // Verifikasi audit log process_queue juga tercatat
        $this->assertDatabaseHas('audit_logs', [
            'user_id'   => $nurse->id,
            'action'    => AuditLog::ACTION_PROCESS_QUEUE,
            'entity_id' => $queue->id,
        ]);

        // Cleanup data uji agar tidak mencemari database aktif
        AuditLog::where('action', AuditLog::ACTION_PROCESS_QUEUE)->where('entity_id', $queue->id)->delete();
        AuditLog::where('action', AuditLog::ACTION_CREATE_PATIENT)->where('entity_id', $patient->id)->delete();
        $queue->delete();
        $patient->examinations()->delete();
        $patient->delete();
    }

    /**
     * Validasi gagal jika atribut nama kosong atau nilai klinis di luar rentang.
     */
    public function test_patient_registration_validation_fails_for_invalid_input(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();

        $invalidPayload = [
            'action_type' => 'save_only',
            'name'        => '', // Nama wajib
            'age'         => 150, // Di luar rentang 1-120
            'sex'         => 9, // Wajib 0 atau 1
            'cp'          => 5, // Wajib 1,2,3,4
            'trestbps'    => 30, // Terlalu rendah (min 70)
            'chol'        => 800, // Terlalu tinggi (max 600)
            'fbs'         => 3,
            'restecg'     => 5,
            'thalach'     => 20,
            'exang'       => 9,
            'oldpeak'     => -1.0,
            'slope'       => 0,
            'ca'          => 9,
            'thal'        => 1, // Wajib 3, 6, atau 7
        ];

        $response = $this->actingAs($nurse)->post(route('perawat.pasien.store'), $invalidPayload);

        $response->assertSessionHasErrors([
            'name', 'age', 'sex', 'cp', 'trestbps', 'chol',
            'fbs', 'restecg', 'thalach', 'exang', 'oldpeak',
            'slope', 'ca', 'thal'
        ]);
    }

    /**
     * Validasi proses antrean gagal jika input kosong atau di luar rentang klinis.
     */
    public function test_queue_process_validation_fails_for_invalid_clinical_input(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();

        $response = $this->actingAs($nurse)->post(route('perawat.antrean.proses.store'), [
            'patient_id' => 999999,
            'age'        => 200,
            'sex'        => 5,
            'cp'         => 9,
            'trestbps'   => 10,
            'chol'       => 999,
            'fbs'        => 2,
            'restecg'    => 9,
            'thalach'    => 5,
            'exang'      => 2,
            'oldpeak'    => 25,
            'slope'      => 9,
            'ca'         => 9,
            'thal'       => 99,
        ]);

        $response->assertSessionHasErrors([
            'patient_id', 'age', 'sex', 'cp', 'trestbps', 'chol',
            'fbs', 'restecg', 'thalach', 'exang', 'oldpeak',
            'slope', 'ca', 'thal'
        ]);
    }
}

