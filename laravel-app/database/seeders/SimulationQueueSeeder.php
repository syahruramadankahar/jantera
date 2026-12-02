<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Examination;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SimulationQueueSeeder extends Seeder
{
    /**
     * Seed data pemeriksaan & antrean simulasi realistis untuk hari ini dan beberapa hari terakhir
     * agar dashboard, statistik, grafik mingguan, dan riwayat terisi dari basis data nyata.
     */
    public function run(): void
    {
        $patients = Patient::orderBy('id')->take(12)->get();
        if ($patients->isEmpty()) {
            return;
        }

        $sari = User::where('email', 'sari.demo@jantera.local')->first()
            ?? User::where('role', User::ROLE_PERAWAT)->where('is_active', true)->first();
        $budi = User::where('email', 'budi.demo@jantera.local')->first() ?? $sari;

        if (!$sari) {
            return;
        }

        // Hindari duplikasi jika sudah pernah dijalankan hari ini untuk akun perawat demo
        $alreadySeededToday = Queue::onEffectiveDate(Carbon::today())
            ->whereHas('examination', fn ($q) => $q->whereIn('user_id', array_filter([$sari->id, $budi?->id])))
            ->exists();

        if ($alreadySeededToday) {
            return;
        }

        $today = Carbon::today();

        // Pola antrean realistis: hari ini + 5 hari terakhir agar grafik 7 hari & filter periode penuh
        $schedules = [
            ['days_ago' => 0, 'hour' => 8,  'minute' => 15, 'nurse' => $sari, 'cat' => 'A', 'prob' => 0.8640],
            ['days_ago' => 0, 'hour' => 8,  'minute' => 42, 'nurse' => $sari, 'cat' => 'B', 'prob' => 0.2150],
            ['days_ago' => 0, 'hour' => 9,  'minute' => 10, 'nurse' => $budi, 'cat' => 'A', 'prob' => 0.7920],
            ['days_ago' => 0, 'hour' => 9,  'minute' => 35, 'nurse' => $sari, 'cat' => 'B', 'prob' => 0.1840],
            ['days_ago' => 1, 'hour' => 9,  'minute' => 20, 'nurse' => $sari, 'cat' => 'A', 'prob' => 0.8310],
            ['days_ago' => 1, 'hour' => 10, 'minute' => 5,  'nurse' => $budi, 'cat' => 'B', 'prob' => 0.2780],
            ['days_ago' => 1, 'hour' => 11, 'minute' => 30, 'nurse' => $sari, 'cat' => 'B', 'prob' => 0.3120],
            ['days_ago' => 2, 'hour' => 8,  'minute' => 50, 'nurse' => $budi, 'cat' => 'A', 'prob' => 0.9050],
            ['days_ago' => 2, 'hour' => 10, 'minute' => 15, 'nurse' => $sari, 'cat' => 'B', 'prob' => 0.2410],
            ['days_ago' => 4, 'hour' => 9,  'minute' => 40, 'nurse' => $sari, 'cat' => 'A', 'prob' => 0.7450],
            ['days_ago' => 5, 'hour' => 10, 'minute' => 25, 'nurse' => $budi, 'cat' => 'B', 'prob' => 0.1980],
        ];

        $dailySequences = [];

        DB::transaction(function () use ($schedules, $patients, $today, &$dailySequences) {
            foreach ($schedules as $idx => $item) {
                $patient = $patients[$idx % $patients->count()];
                $targetDate = $today->copy()->subDays($item['days_ago'])
                    ->setTime($item['hour'], $item['minute'], 0);

                $dateKey = $targetDate->format('Y-m-d') . '_' . $item['cat'];
                if (!isset($dailySequences[$dateKey])) {
                    $dailySequences[$dateKey] = Queue::where('queue_category', $item['cat'])
                        ->onEffectiveDate($targetDate)
                        ->count();
                }
                $dailySequences[$dateKey]++;
                $queueNumber = sprintf('%s-%03d', $item['cat'], $dailySequences[$dateKey]);

                $exam = new Examination([
                    'patient_id'        => $patient->id,
                    'user_id'           => $item['nurse']->id,
                    'age'               => $patient->age,
                    'sex'               => $patient->sex,
                    'cp'                => $patient->cp,
                    'trestbps'          => $patient->trestbps,
                    'chol'              => $patient->chol,
                    'fbs'               => $patient->fbs,
                    'restecg'           => $patient->restecg,
                    'thalach'           => $patient->thalach,
                    'exang'             => $patient->exang,
                    'oldpeak'           => $patient->oldpeak,
                    'slope'             => $patient->slope,
                    'ca'                => $patient->ca,
                    'thal'              => $patient->thal,
                    'queue_category'    => $item['cat'],
                    'model_class'       => $item['cat'] === 'A' ? 1 : 0,
                    'model_probability' => $item['prob'],
                    'processing_status' => Examination::STATUS_COMPLETED,
                    'processed_at'      => $targetDate,
                ]);
                $exam->created_at = $targetDate;
                $exam->updated_at = $targetDate;
                $exam->save();

                $queue = new Queue([
                    'examination_id' => $exam->id,
                    'queue_number'   => $queueNumber,
                    'queue_category' => $item['cat'],
                    'status'         => Queue::STATUS_GENERATED,
                    'generated_at'   => $targetDate,
                ]);
                $queue->created_at = $targetDate;
                $queue->updated_at = $targetDate;
                $queue->save();

                $log = new AuditLog([
                    'user_id'     => $item['nurse']->id,
                    'action'      => AuditLog::ACTION_PROCESS_QUEUE,
                    'entity_type' => 'Queue',
                    'entity_id'   => $queue->id,
                    'metadata'    => [
                        'description' => "Perawat menyelesaikan pemrosesan antrean simulasi {$patient->patient_code} (Nomor Antrean: {$queueNumber})",
                        'ip_address'  => '127.0.0.1',
                        'user_agent'  => 'SimulationQueueSeeder',
                    ],
                ]);
                $log->created_at = $targetDate;
                $log->updated_at = $targetDate;
                $log->save();
            }
        });
    }
}
