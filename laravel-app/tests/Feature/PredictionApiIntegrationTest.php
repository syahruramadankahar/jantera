<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Examination;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\User;
use App\Services\PredictionApiService;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class PredictionApiIntegrationTest extends TestCase
{
    /**
     * PredictionApiService dapat memanggil endpoint FastAPI dan memetakan output secara tepat.
     */
    public function test_prediction_api_service_calls_fastapi_and_parses_response(): void
    {
        $mockUrl = env('PREDICTION_API_URL', 'http://127.0.0.1:8001/predict');

        Http::fake([
            $mockUrl => Http::response([
                'probability'    => 0.8845,
                'class'          => 1,
                'queue_category' => 'Prioritas'
            ], 200),
        ]);

        $payload = [
            'age' => 65, 'sex' => 1, 'cp' => 4, 'trestbps' => 150, 'chol' => 260,
            'fbs' => 0, 'restecg' => 2, 'thalach' => 115, 'exang' => 1, 'oldpeak' => 2.4,
            'slope' => 2, 'ca' => 2, 'thal' => 3
        ];

        $result = PredictionApiService::evaluatePatient($payload);

        $this->assertEquals(0.8845, $result['probability']);
        $this->assertEquals(1, $result['class']);
        $this->assertEquals('Prioritas', $result['queue_category']);
    }

    /**
     * PredictionApiService melempar RuntimeException saat FastAPI mati/error (tanpa fallback diam-diam).
     */
    public function test_prediction_api_service_throws_exception_when_fastapi_is_down(): void
    {
        $mockUrl = env('PREDICTION_API_URL', 'http://127.0.0.1:8001/predict');

        Http::fake([
            $mockUrl => Http::response(['error' => 'Server Error'], 500),
        ]);

        $payload = [
            'age' => 40, 'sex' => 0, 'cp' => 1, 'trestbps' => 110, 'chol' => 180,
            'fbs' => 0, 'restecg' => 0, 'thalach' => 170, 'exang' => 0, 'oldpeak' => 0.0,
            'slope' => 1, 'ca' => 0, 'thal' => 2
        ];

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(PredictionApiService::UNAVAILABLE_MESSAGE);

        PredictionApiService::evaluatePatient($payload);
    }

    /**
     * Ketika FastAPI mati/tidak merespons, proses antrean tidak mengembalikan 500,
     * menampilkan pesan kesalahan yang jelas, dan tidak menyimpan data ke examinations/queues.
     */
    public function test_queue_process_returns_clear_error_and_does_not_save_when_fastapi_is_down(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();
        $patient = Patient::create([
            'patient_code' => 'RM-DOWN-' . uniqid(),
            'display_name' => 'Pasien FastAPI Down',
            'masked_nik'   => '737100000002' . rand(1000, 9999),
            'age' => 60, 'sex' => 1, 'cp' => 4, 'trestbps' => 155, 'chol' => 270,
            'fbs' => 1, 'restecg' => 2, 'thalach' => 118, 'exang' => 1,
            'oldpeak' => 2.6, 'slope' => 2, 'ca' => 2, 'thal' => 3,
        ]);
        $this->assertNotNull($nurse);
        $this->assertNotNull($patient);

        $mockUrl = env('PREDICTION_API_URL', 'http://127.0.0.1:8001/predict');
        Http::fake([
            $mockUrl => Http::response(['error' => 'Service Unavailable'], 503),
        ]);

        $beforeExamCount = Examination::count();
        $beforeQueueCount = Queue::count();

        $payload = [
            'patient_id' => $patient->id,
            'age'        => 60,
            'sex'        => 1,
            'cp'         => 4,
            'trestbps'   => 155,
            'chol'       => 270,
            'fbs'        => 1,
            'restecg'    => 2,
            'thalach'    => 118,
            'exang'      => 1,
            'oldpeak'    => 2.6,
            'slope'      => 2,
            'ca'         => 2,
            'thal'       => 3,
        ];

        $response = $this->from(route('perawat.antrean.proses'))
            ->actingAs($nurse)
            ->post(route('perawat.antrean.proses.store'), $payload);

        $response->assertRedirect(route('perawat.antrean.proses'));
        $response->assertSessionHas('error', PredictionApiService::UNAVAILABLE_MESSAGE);

        $this->assertEquals($beforeExamCount, Examination::count());
        $this->assertEquals($beforeQueueCount, Queue::count());

        $patient->delete();
    }

    /**
     * Ketika FastAPI mati, pendaftaran & proses langsung (save_and_process) juga tidak menyimpan antrean.
     */
    public function test_register_and_process_does_not_save_when_fastapi_is_down(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();
        $this->assertNotNull($nurse);

        $mockUrl = env('PREDICTION_API_URL', 'http://127.0.0.1:8001/predict');
        Http::fake([
            $mockUrl => Http::response(['error' => 'Service Unavailable'], 503),
        ]);

        $beforePatientCount = Patient::count();
        $beforeExamCount = Examination::count();
        $beforeQueueCount = Queue::count();

        $payload = [
            'action_type' => 'save_and_process',
            'name'        => 'Pasien Gagal Koneksi ' . uniqid(),
            'age'         => 61,
            'sex'         => 1,
            'cp'          => 4,
            'trestbps'    => 150,
            'chol'        => 265,
            'fbs'         => 0,
            'restecg'     => 2,
            'thalach'     => 115,
            'exang'       => 1,
            'oldpeak'     => '2.4',
            'slope'       => 2,
            'ca'          => 2,
            'thal'        => 7,
        ];

        $response = $this->from(route('perawat.antrean.proses'))
            ->actingAs($nurse)
            ->post(route('perawat.pasien.store'), $payload);

        $response->assertRedirect(route('perawat.antrean.proses'));
        $response->assertSessionHas('error', PredictionApiService::UNAVAILABLE_MESSAGE);

        $this->assertEquals($beforePatientCount, Patient::count());
        $this->assertEquals($beforeExamCount, Examination::count());
        $this->assertEquals($beforeQueueCount, Queue::count());
    }

    /**
     * Alur pemrosesan perawat terhubung ke FastAPI via API Bridge secara transaksional.
     */
    public function test_queue_process_controller_integrates_with_fastapi_bridge(): void
    {
        $nurse = User::where('email', 'sari.demo@jantera.local')->first();
        $patient = Patient::create([
            'patient_code' => 'RM-BRG-' . uniqid(),
            'display_name' => 'Pasien Bridge Test',
            'masked_nik'   => '737100000003' . rand(1000, 9999),
            'age' => 60, 'sex' => 1, 'cp' => 4, 'trestbps' => 155, 'chol' => 270,
            'fbs' => 1, 'restecg' => 2, 'thalach' => 118, 'exang' => 1,
            'oldpeak' => 2.6, 'slope' => 2, 'ca' => 2, 'thal' => 3,
        ]);
        $this->assertNotNull($nurse);
        $this->assertNotNull($patient);

        $mockUrl = env('PREDICTION_API_URL', 'http://127.0.0.1:8001/predict');

        Http::fake([
            $mockUrl => Http::response([
                'probability'    => 0.9120,
                'class'          => 1,
                'queue_category' => 'Prioritas'
            ], 200),
        ]);

        $payload = [
            'patient_id' => $patient->id,
            'age'        => 60,
            'sex'        => 1,
            'cp'         => 4,
            'trestbps'   => 155,
            'chol'       => 270,
            'fbs'        => 1,
            'restecg'    => 2,
            'thalach'    => 118,
            'exang'      => 1,
            'oldpeak'    => 2.6,
            'slope'      => 2,
            'ca'         => 2,
            'thal'       => 3,
        ];

        $response = $this->actingAs($nurse)->post(route('perawat.antrean.proses.store'), $payload);

        $response->assertSessionHasNoErrors();

        // Verifikasi examination tersimpan dengan model probability dari API
        $examination = Examination::where('patient_id', $patient->id)
            ->where('user_id', $nurse->id)
            ->latest('id')
            ->first();

        $this->assertNotNull($examination);
        $this->assertEquals('A', $examination->queue_category);
        $this->assertEquals(1, $examination->model_class);
        $this->assertEquals(0.9120, (float) $examination->model_probability);

        // Verifikasi queue tersimpan dengan nomor kategori A
        $queue = Queue::where('examination_id', $examination->id)->first();
        $this->assertNotNull($queue);
        $this->assertStringStartsWith('A-', $queue->queue_number);

        // Verifikasi redirect
        $response->assertRedirect(route('perawat.antrean.hasil', $queue->id));

        // Verifikasi audit log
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
}
