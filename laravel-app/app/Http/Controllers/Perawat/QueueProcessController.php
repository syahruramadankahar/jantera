<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Examination;
use App\Models\Patient;
use App\Models\Queue;
use App\Services\AuditLogService;
use App\Services\PredictionApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QueueProcessController extends Controller
{
    /**
     * Tampilkan antarmuka Cari & Proses Antrean Pasien.
     * Pasien tidak ditampilkan secara default sebelum pencarian dilakukan.
     */
    public function create()
    {
        $recentRegistered = null;
        if (session('registered_patient_id')) {
            $recentRegistered = Patient::find(session('registered_patient_id'));
        }

        return view('perawat.antrean.proses', compact('recentRegistered'));
    }

    /**
     * Endpoint API internal / AJAX untuk mencari data pasien via NIK tersamarkan atau ID.
     */
    public function searchPatient(Request $request)
    {
        $search = trim($request->get('q', ''));

        if (empty($search)) {
            return response()->json([]);
        }

        $patients = Patient::where(function ($qBuilder) use ($search) {
            $cleanSearch = str_replace(['*', '-', ' '], '%', $search);
            $qBuilder->where('masked_nik', 'like', "%{$cleanSearch}%")
                     ->orWhere('patient_code', 'like', "%{$search}%")
                     ->orWhere('display_name', 'like', "%{$search}%");
        })->take(10)->get();

        $data = $patients->map(function ($patient) {
            return [
                'id'           => $patient->id,
                'patient_code' => $patient->patient_code,
                'masked_nik'   => $patient->masked_nik,
                'display_name' => $patient->display_name,
                'today_queue'  => null,
                'clinical'     => $patient->clinical_profile,
            ];
        });

        return response()->json($data);
    }

    /**
     * Pendaftaran Pasien Simulasi Baru beserta 13 atribut rekam medis klinis dasar.
     * Mendukung 2 opsi aksi:
     * 1) 'save_only': Simpan data pasien ke database, catat audit log, lalu siap diproses.
     * 2) 'save_and_process': Panggil FastAPI /predict terlebih dahulu; jika berhasil, simpan pasien & terbitkan nomor antrean.
     */
    public function storePatient(Request $request)
    {
        $validated = $request->validate([
            'action_type' => ['nullable', 'in:save_only,save_and_process'],
            'name'        => ['required', 'string', 'max:100'],
            'nik_masked'  => ['nullable', 'string', 'max:30'],
            'age'         => ['required', 'integer', 'min:1', 'max:120'],
            'sex'         => ['required', 'in:0,1'],
            'cp'          => ['required', 'in:1,2,3,4'],
            'trestbps'    => ['required', 'numeric', 'min:70', 'max:250'],
            'chol'        => ['required', 'numeric', 'min:100', 'max:600'],
            'fbs'         => ['required', 'in:0,1'],
            'restecg'     => ['required', 'in:0,1,2'],
            'thalach'     => ['required', 'numeric', 'min:50', 'max:230'],
            'exang'       => ['required', 'in:0,1'],
            'oldpeak'     => ['required', 'numeric', 'min:0', 'max:10'],
            'slope'       => ['required', 'in:1,2,3'],
            'ca'          => ['required', 'in:0,1,2,3'],
            'thal'        => ['required', 'in:3,6,7'],
        ], [
            'name.required'       => 'Nama pasien simulasi wajib diisi.',
            'name.max'            => 'Nama pasien maksimal 100 karakter.',
            'age.required'        => 'Usia pasien wajib diisi.',
            'age.integer'         => 'Usia pasien harus berupa bilangan bulat.',
            'age.min'             => 'Usia pasien minimal 1 tahun.',
            'age.max'             => 'Usia pasien maksimal 120 tahun.',
            'sex.required'        => 'Jenis kelamin wajib dipilih (Laki-laki / Perempuan).',
            'sex.in'              => 'Pilihan jenis kelamin tidak valid.',
            'cp.required'         => 'Tipe nyeri dada (cp) wajib dipilih.',
            'cp.in'               => 'Tipe nyeri dada tidak valid (pilih 1 - 4).',
            'trestbps.required'   => 'Tekanan darah istirahat (trestbps) wajib diisi.',
            'trestbps.numeric'    => 'Tekanan darah harus berupa angka.',
            'trestbps.min'        => 'Tekanan darah minimal 70 mmHg.',
            'trestbps.max'        => 'Tekanan darah maksimal 250 mmHg.',
            'chol.required'       => 'Kadar kolesterol serum (chol) wajib diisi.',
            'chol.numeric'        => 'Kadar kolesterol harus berupa angka.',
            'chol.min'            => 'Kadar kolesterol minimal 100 mg/dL.',
            'chol.max'            => 'Kadar kolesterol maksimal 600 mg/dL.',
            'fbs.required'        => 'Status gula darah puasa (fbs) wajib dipilih.',
            'fbs.in'              => 'Nilai gula darah puasa tidak valid (0 atau 1).',
            'restecg.required'    => 'Hasil EKG istirahat (restecg) wajib dipilih.',
            'restecg.in'          => 'Hasil EKG istirahat tidak valid (pilih 0, 1, atau 2).',
            'thalach.required'    => 'Denyut jantung maksimum (thalach) wajib diisi.',
            'thalach.numeric'     => 'Denyut jantung harus berupa angka.',
            'thalach.min'         => 'Denyut jantung minimal 50 bpm.',
            'thalach.max'         => 'Denyut jantung maksimal 230 bpm.',
            'exang.required'      => 'Angina akibat aktivitas (exang) wajib dipilih.',
            'exang.in'            => 'Nilai angina akibat aktivitas tidak valid (0 atau 1).',
            'oldpeak.required'    => 'Depresi segmen ST (oldpeak) wajib diisi.',
            'oldpeak.numeric'     => 'Depresi segmen ST harus berupa angka.',
            'oldpeak.min'         => 'Depresi segmen ST minimal 0.0.',
            'oldpeak.max'         => 'Depresi segmen ST maksimal 10.0 mm.',
            'slope.required'      => 'Kemiringan segmen ST (slope) wajib dipilih.',
            'slope.in'            => 'Kemiringan segmen ST tidak valid (pilih 1, 2, atau 3).',
            'ca.required'         => 'Jumlah pembuluh darah utama (ca) wajib dipilih.',
            'ca.in'               => 'Jumlah pembuluh darah utama tidak valid (pilih 0 - 3).',
            'thal.required'       => 'Hasil perfusi thallium (thal) wajib dipilih.',
            'thal.in'             => 'Hasil perfusi thallium tidak valid (pilih 3, 6, atau 7).',
        ]);

        $actionType = $validated['action_type'] ?? 'save_only';
        $patientCode = $this->generateNextPatientCode();
        $maskedNik = $this->formatMaskedNik($validated['nik_masked'] ?? null, $patientCode);

        // OPSI 2: Panggil layanan prediksi terlebih dahulu sebelum menyimpan data antrean
        if ($actionType === 'save_and_process') {
            try {
                $prediction = PredictionApiService::evaluatePatient($validated);
            } catch (\Throwable $e) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', PredictionApiService::UNAVAILABLE_MESSAGE);
            }

            $isHighPriority = ($prediction['class'] == 1 || in_array($prediction['queue_category'] ?? '', ['Prioritas', 'Prioritas Tinggi'], true));
            $queueCategory = $isHighPriority ? 'A' : 'B';
            $modelClass = $prediction['class'] ?? ($isHighPriority ? 1 : 0);
            $probability = $prediction['probability'] ?? 0.5000;
            $allFactors = !empty($prediction['all_factors']) ? $prediction['all_factors'] : null;

            $queueNumber = $this->generateNextQueueNumber($queueCategory);

            [$patient, $queue] = DB::transaction(function () use ($patientCode, $maskedNik, $validated, $queueCategory, $queueNumber, $modelClass, $probability, $allFactors) {
                $newPatient = Patient::create([
                    'patient_code' => $patientCode,
                    'display_name' => trim($validated['name']),
                    'masked_nik'   => $maskedNik,
                    'age'          => (int) $validated['age'],
                    'sex'          => (int) $validated['sex'],
                    'cp'           => (int) $validated['cp'],
                    'trestbps'     => (int) $validated['trestbps'],
                    'chol'         => (int) $validated['chol'],
                    'fbs'          => (int) $validated['fbs'],
                    'restecg'      => (int) $validated['restecg'],
                    'thalach'      => (int) $validated['thalach'],
                    'exang'        => (int) $validated['exang'],
                    'oldpeak'      => (float) $validated['oldpeak'],
                    'slope'        => (int) $validated['slope'],
                    'ca'           => (int) $validated['ca'],
                    'thal'         => (int) $validated['thal'],
                ]);

                AuditLogService::log(
                    AuditLog::ACTION_CREATE_PATIENT,
                    "Perawat mendaftarkan pasien simulasi baru {$newPatient->patient_code} ({$newPatient->display_name}) dengan 13 data pemeriksaan lengkap",
                    'Patient',
                    $newPatient->id,
                    Auth::id()
                );

                $examination = Examination::create([
                    'patient_id'        => $newPatient->id,
                    'user_id'           => Auth::id(),
                    'age'               => $validated['age'],
                    'sex'               => $validated['sex'],
                    'cp'                => $validated['cp'],
                    'trestbps'          => $validated['trestbps'],
                    'chol'              => $validated['chol'],
                    'fbs'               => $validated['fbs'],
                    'restecg'           => $validated['restecg'],
                    'thalach'           => $validated['thalach'],
                    'exang'             => $validated['exang'],
                    'oldpeak'           => $validated['oldpeak'],
                    'slope'             => $validated['slope'],
                    'ca'                => $validated['ca'],
                    'thal'              => $validated['thal'],
                    'queue_category'       => $queueCategory,
                    'model_class'          => $modelClass,
                    'model_probability'    => $probability,
                    'factor_contributions' => $allFactors,
                    'processing_status'    => Examination::STATUS_COMPLETED,
                    'processed_at'         => now(),
                ]);

                $newQueue = Queue::create([
                    'examination_id' => $examination->id,
                    'queue_number'   => $queueNumber,
                    'queue_category' => $queueCategory,
                    'status'         => Queue::STATUS_GENERATED,
                    'generated_at'   => now(),
                ]);

                AuditLogService::log(
                    AuditLog::ACTION_PROCESS_QUEUE,
                    "Perawat mendaftarkan dan memproses antrean untuk pasien simulasi baru {$newPatient->patient_code} (Nomor Antrean: {$queueNumber})",
                    'Queue',
                    $newQueue->id,
                    Auth::id()
                );

                return [$newPatient, $newQueue];
            });

            return redirect()->route('perawat.antrean.hasil', $queue->id)
                ->with('success', "Pasien baru {$patient->display_name} ({$patient->patient_code}) berhasil didaftarkan dan nomor antrean {$queueNumber} resmi diterbitkan.");
        }

        // OPSI 1: Simpan Data Pasien Saja
        $patient = Patient::create([
            'patient_code' => $patientCode,
            'display_name' => trim($validated['name']),
            'masked_nik'   => $maskedNik,
            'age'          => (int) $validated['age'],
            'sex'          => (int) $validated['sex'],
            'cp'           => (int) $validated['cp'],
            'trestbps'     => (int) $validated['trestbps'],
            'chol'         => (int) $validated['chol'],
            'fbs'          => (int) $validated['fbs'],
            'restecg'      => (int) $validated['restecg'],
            'thalach'      => (int) $validated['thalach'],
            'exang'        => (int) $validated['exang'],
            'oldpeak'      => (float) $validated['oldpeak'],
            'slope'        => (int) $validated['slope'],
            'ca'           => (int) $validated['ca'],
            'thal'         => (int) $validated['thal'],
        ]);

        AuditLogService::log(
            AuditLog::ACTION_CREATE_PATIENT,
            "Perawat mendaftarkan pasien simulasi baru {$patient->patient_code} ({$patient->display_name}) dengan 13 data pemeriksaan lengkap",
            'Patient',
            $patient->id,
            Auth::id()
        );

        return redirect()->route('perawat.antrean.proses')
            ->with('success', "Pasien baru {$patient->display_name} ({$patient->patient_code}) berhasil didaftarkan ke rekam medis dan siap diproses antreannya.")
            ->with('registered_patient_code', $patient->patient_code)
            ->with('registered_patient_id', $patient->id);
    }

    /**
     * Generate patient_code berurutan (misal: RM-0304, RM-0305, dst.).
     */
    protected function generateNextPatientCode(): string
    {
        $lastPatient = Patient::where('patient_code', 'like', 'RM-%')
            ->orderBy('id', 'desc')
            ->first();

        $nextNum = 304; // Baseline setelah 303 data benchmark Cleveland
        if ($lastPatient && preg_match('/RM-(\d+)/', $lastPatient->patient_code, $matches)) {
            $nextNum = max($nextNum, ((int) $matches[1]) + 1);
        }

        $code = sprintf('RM-%04d', $nextNum);
        while (Patient::where('patient_code', $code)->exists()) {
            $nextNum++;
            $code = sprintf('RM-%04d', $nextNum);
        }

        return $code;
    }

    /**
     * Format NIK 16 digit angka bersih tanpa tanda masking (* atau -).
     */
    protected function formatMaskedNik(?string $input, string $code): string
    {
        $input = trim((string) $input);
        $digits = preg_replace('/[^0-9]/', '', $input);
        if (strlen($digits) === 16) {
            return $digits;
        }
        if (strlen($digits) > 0) {
            return str_pad(substr($digits, 0, 16), 16, '0', STR_PAD_RIGHT);
        }

        preg_match('/(\d+)/', $code, $matches);
        $num = isset($matches[1]) ? str_pad($matches[1], 4, '0', STR_PAD_LEFT) : '0001';
        return '737101180565' . substr($num, -4);
    }

    /**
     * Alias method untuk proses antrean sesuai konvensi resource.
     */
    public function store(Request $request)
    {
        return $this->process($request);
    }

    /**
     * Proses evaluasi risiko antrean via API Bridge Python FastAPI dan terbitkan nomor antrean resmi.
     */
    public function process(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'age'        => ['required', 'integer', 'min:1', 'max:120'],
            'sex'        => ['required', 'integer', 'in:0,1'],
            'cp'         => ['required', 'integer', 'in:0,1,2,3,4'],
            'trestbps'   => ['required', 'integer', 'min:50', 'max:300'],
            'chol'       => ['required', 'integer', 'min:50', 'max:600'],
            'fbs'        => ['required', 'integer', 'in:0,1'],
            'restecg'    => ['required', 'integer', 'in:0,1,2'],
            'thalach'    => ['required', 'integer', 'min:40', 'max:250'],
            'exang'      => ['required', 'integer', 'in:0,1'],
            'oldpeak'    => ['required', 'numeric', 'min:0', 'max:10'],
            'slope'      => ['required', 'integer', 'in:0,1,2,3'],
            'ca'         => ['required', 'numeric', 'min:0', 'max:3'],
            'thal'       => ['required', 'integer', 'in:0,1,2,3,6,7'],
        ], [
            'patient_id.required' => 'Data pasien simulasi wajib dipilih terlebih dahulu.',
            'patient_id.exists'   => 'Data pasien simulasi tidak ditemukan dalam basis data.',
            'age.required'        => 'Usia pasien wajib diisi.',
            'age.integer'         => 'Usia pasien harus berupa bilangan bulat.',
            'age.min'             => 'Usia pasien minimal 1 tahun.',
            'age.max'             => 'Usia pasien maksimal 120 tahun.',
            'sex.required'        => 'Jenis kelamin wajib dipilih.',
            'sex.in'              => 'Nilai jenis kelamin tidak valid (0 atau 1).',
            'cp.required'         => 'Tipe nyeri dada (cp) wajib diisi.',
            'cp.in'               => 'Tipe nyeri dada tidak valid (0 - 4).',
            'trestbps.required'   => 'Tekanan darah istirahat (trestbps) wajib diisi.',
            'trestbps.integer'    => 'Tekanan darah harus berupa bilangan bulat.',
            'trestbps.min'        => 'Tekanan darah minimal 50 mmHg.',
            'trestbps.max'        => 'Tekanan darah maksimal 300 mmHg.',
            'chol.required'       => 'Kadar kolesterol serum (chol) wajib diisi.',
            'chol.integer'        => 'Kadar kolesterol harus berupa bilangan bulat.',
            'chol.min'            => 'Kadar kolesterol minimal 50 mg/dL.',
            'chol.max'            => 'Kadar kolesterol maksimal 600 mg/dL.',
            'fbs.required'        => 'Status gula darah puasa (fbs) wajib diisi.',
            'fbs.in'              => 'Nilai gula darah puasa tidak valid (0 atau 1).',
            'restecg.required'    => 'Hasil EKG istirahat (restecg) wajib diisi.',
            'restecg.in'          => 'Hasil EKG istirahat tidak valid (0, 1, atau 2).',
            'thalach.required'    => 'Denyut jantung maksimum (thalach) wajib diisi.',
            'thalach.integer'     => 'Denyut jantung maksimum harus berupa bilangan bulat.',
            'thalach.min'         => 'Denyut jantung maksimum minimal 40 bpm.',
            'thalach.max'         => 'Denyut jantung maksimum maksimal 250 bpm.',
            'exang.required'      => 'Angina akibat aktivitas (exang) wajib diisi.',
            'exang.in'            => 'Nilai angina akibat aktivitas tidak valid (0 atau 1).',
            'oldpeak.required'    => 'Depresi segmen ST (oldpeak) wajib diisi.',
            'oldpeak.numeric'     => 'Depresi segmen ST harus berupa angka.',
            'oldpeak.min'         => 'Depresi segmen ST minimal 0.0 mm.',
            'oldpeak.max'         => 'Depresi segmen ST maksimal 10.0 mm.',
            'slope.required'      => 'Kemiringan segmen ST (slope) wajib diisi.',
            'slope.in'            => 'Kemiringan segmen ST tidak valid (0 - 3).',
            'ca.required'         => 'Jumlah pembuluh darah utama (ca) wajib diisi.',
            'ca.numeric'          => 'Jumlah pembuluh darah utama harus berupa angka.',
            'ca.min'              => 'Jumlah pembuluh darah utama minimal 0.',
            'ca.max'              => 'Jumlah pembuluh darah utama maksimal 3.',
            'thal.required'       => 'Hasil perfusi thallium (thal) wajib diisi.',
            'thal.in'             => 'Hasil perfusi thallium tidak valid.',
        ]);

        // 1. Panggil Layanan FastAPI via PredictionApiService Bridge terlebih dahulu
        // Jika gagal/offline, hentikan proses dan JANGAN simpan ke examinations maupun queues.
        try {
            $prediction = PredictionApiService::evaluatePatient($validated);
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', PredictionApiService::UNAVAILABLE_MESSAGE);
        }

        $patient = Patient::findOrFail($validated['patient_id']);

        // 2. Pemetaan Kategori Antrean (Guardrail: Hanya Kategori A / B, Bukan Diagnosis Medis)
        $isHighPriority = ($prediction['class'] == 1 || in_array($prediction['queue_category'] ?? '', ['Prioritas', 'Prioritas Tinggi'], true));
        $queueCategory = $isHighPriority ? 'A' : 'B';
        $modelClass = $prediction['class'] ?? ($isHighPriority ? 1 : 0);
        $probability = $prediction['probability'] ?? 0.5000;
        $allFactors = !empty($prediction['all_factors']) ? $prediction['all_factors'] : null;

        // 3. Generate Nomor Antrean Harian (Format: A-001 / B-001 berdasarkan urutan hari ini)
        $queueNumber = $this->generateNextQueueNumber($queueCategory);

        // 4. Simpan Data Secara Transaksional (DB::transaction)
        $queue = DB::transaction(function () use ($patient, $validated, $queueCategory, $queueNumber, $modelClass, $probability, $allFactors) {
            // Sinkronisasi data klinis master pasien di tabel patients (RME terpusat)
            $patient->update([
                'age'      => $validated['age'],
                'sex'      => $validated['sex'],
                'cp'       => $validated['cp'],
                'trestbps' => $validated['trestbps'],
                'chol'     => $validated['chol'],
                'fbs'      => $validated['fbs'],
                'restecg'  => $validated['restecg'],
                'thalach'  => $validated['thalach'],
                'exang'    => $validated['exang'],
                'oldpeak'  => $validated['oldpeak'],
                'slope'    => $validated['slope'],
                'ca'       => $validated['ca'],
                'thal'     => $validated['thal'],
            ]);

            // a) Simpan rekaman pemeriksaan klinis
            $examination = Examination::create([
                'patient_id'        => $patient->id,
                'user_id'           => Auth::id(),
                'age'               => $validated['age'],
                'sex'               => $validated['sex'],
                'cp'                => $validated['cp'],
                'trestbps'          => $validated['trestbps'],
                'chol'              => $validated['chol'],
                'fbs'               => $validated['fbs'],
                'restecg'           => $validated['restecg'],
                'thalach'           => $validated['thalach'],
                'exang'             => $validated['exang'],
                'oldpeak'           => $validated['oldpeak'],
                'slope'             => $validated['slope'],
                'ca'                => $validated['ca'],
                'thal'              => $validated['thal'],
                'queue_category'       => $queueCategory,
                'model_class'          => $modelClass,
                'model_probability'    => $probability,
                'factor_contributions' => $allFactors,
                'processing_status'    => Examination::STATUS_COMPLETED,
                'processed_at'         => now(),
            ]);

            // b) Simpan nomor antrean resmi
            $newQueue = Queue::create([
                'examination_id' => $examination->id,
                'queue_number'   => $queueNumber,
                'queue_category' => $queueCategory,
                'status'         => Queue::STATUS_GENERATED,
                'generated_at'   => now(),
            ]);

            // c) Catat aktivitas operasional ke audit_logs
            AuditLogService::log(
                AuditLog::ACTION_PROCESS_QUEUE,
                "Perawat menyelesaikan pemrosesan antrean untuk pasien simulasi ID {$patient->patient_code} (Nomor Antrean: {$queueNumber})",
                'Queue',
                $newQueue->id,
                Auth::id()
            );

            return $newQueue;
        });

        // 5. Alihkan ke Tampilan Hasil Antrean Resmi
        return redirect()->route('perawat.antrean.hasil', $queue->id)
            ->with('success', "Nomor antrean {$queueNumber} berhasil diterbitkan.");
    }

    /**
     * Tampilkan hasil penetapan kategori dan nomor antrean.
     */
    public function showResult($id)
    {
        $queue = Queue::with(['examination.patient', 'examination.user'])->findOrFail($id);
        $allFactors = PredictionApiService::resolveFactorsForExamination($queue->examination);

        return view('perawat.antrean.hasil', compact('queue', 'allFactors'));
    }

    /**
     * Generate nomor antrean harian unik per kategori (A-001, B-001, dst.).
     */
    protected function generateNextQueueNumber(string $queueCategory): string
    {
        $existingNumbers = Queue::where('queue_category', $queueCategory)
            ->onEffectiveDate(today())
            ->pluck('queue_number');

        $nextSeq = $existingNumbers->count() + 1;
        foreach ($existingNumbers as $num) {
            if (preg_match('/-(\d+)$/', (string) $num, $matches)) {
                $nextSeq = max($nextSeq, ((int) $matches[1]) + 1);
            }
        }

        $queueNumber = sprintf('%s-%03d', $queueCategory, $nextSeq);
        while ($existingNumbers->contains($queueNumber)) {
            $nextSeq++;
            $queueNumber = sprintf('%s-%03d', $queueCategory, $nextSeq);
        }

        return $queueNumber;
    }
}
