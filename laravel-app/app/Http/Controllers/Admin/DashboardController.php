<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Examination;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman Dashboard Admin dengan metrik agregat data real-time.
     */
    public function index()
    {
        // 1. Total Akun Perawat Aktif
        $totalPerawatAktif = User::where('role', User::ROLE_PERAWAT)
            ->where('is_active', true)
            ->count();

        // 2. Antrean Diproses Hari Ini
        $totalAntreanHariIni = Queue::onEffectiveDate(Carbon::today())->count();

        // 3. Total Nomor Antrean yang Pernah Diterbitkan & Total Keseluruhan
        $totalNomorAntrean = Queue::where('status', Queue::STATUS_GENERATED)->count();
        $totalKeseluruhanAntrean = Queue::count();

        // 4. Total Pasien Uji
        $totalPasienUji = Patient::count();

        // 5. Data Gagal Diproses (jika ada)
        $totalGagal = Examination::where('processing_status', Examination::STATUS_FAILED)->count();

        // 6. Log Aktivitas Sistem Terbaru dari audit_logs (dengan pagination)
        $aktivitasTerbaru = AuditLog::with('user')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        // 7. Agregasi Distribusi Kategori Antrean (konsisten dengan tiket terbit)
        $antreanPrioritasTinggi = Queue::where('status', Queue::STATUS_GENERATED)->where('queue_category', 'A')->count();
        $antreanReguler = Queue::where('status', Queue::STATUS_GENERATED)->where('queue_category', 'B')->count();
        $totalKategori = $antreanPrioritasTinggi + $antreanReguler;
        $totalSemuaAntrean = $totalKategori > 0 ? $totalKategori : 1; // Cegah division by zero

        $persenPrioritasTinggi = $totalKategori > 0 ? round(($antreanPrioritasTinggi / $totalSemuaAntrean) * 100) : 0;
        $persenReguler = $totalKategori > 0 ? round(($antreanReguler / $totalSemuaAntrean) * 100) : 0;

        // 8. Agregasi Data 7 Hari Terakhir untuk Grafik Mingguan
        $weeklyData = [];
        $maxDailyCount = 1;
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dayName = $date->translatedFormat('D'); // Sen, Sel, Rab, dll
            $count = Queue::onEffectiveDate($date)->count();
            if ($count > $maxDailyCount) {
                $maxDailyCount = $count;
            }
            $weeklyData[] = [
                'date'     => $date->format('Y-m-d'),
                'day'      => $dayName,
                'count'    => $count,
                'is_today' => ($i === 0),
            ];
        }

        foreach ($weeklyData as &$d) {
            $d['height_pct'] = max(15, round(($d['count'] / $maxDailyCount) * 100));
            $d['is_peak'] = ($d['count'] === $maxDailyCount && $maxDailyCount > 0);
        }
        unset($d);

        return view('admin.dashboard', compact(
            'totalPerawatAktif',
            'totalAntreanHariIni',
            'totalNomorAntrean',
            'totalKeseluruhanAntrean',
            'totalPasienUji',
            'totalGagal',
            'aktivitasTerbaru',
            'antreanPrioritasTinggi',
            'antreanReguler',
            'persenPrioritasTinggi',
            'persenReguler',
            'weeklyData'
        ));
    }

    /**
     * Tampilkan halaman Analitik & Statistik Antrean.
     */
    public function statistik()
    {
        $totalPerawatAktif = User::where('role', User::ROLE_PERAWAT)->where('is_active', true)->count();
        $totalAntreanHariIni = Queue::onEffectiveDate(Carbon::today())->count();
        $totalNomorAntrean = Queue::where('status', Queue::STATUS_GENERATED)->count();
        $totalKeseluruhanAntrean = Queue::count();
        $totalGagal = Examination::where('processing_status', Examination::STATUS_FAILED)->count();

        $antreanPrioritasTinggi = Queue::where('status', Queue::STATUS_GENERATED)->where('queue_category', 'A')->count();
        $antreanReguler = Queue::where('status', Queue::STATUS_GENERATED)->where('queue_category', 'B')->count();
        $totalKategori = $antreanPrioritasTinggi + $antreanReguler;
        $totalSemua = $totalKategori > 0 ? $totalKategori : 1;

        $persenPrioritasTinggi = $totalKategori > 0 ? round(($antreanPrioritasTinggi / $totalSemua) * 100) : 0;
        $persenReguler = $totalKategori > 0 ? round(($antreanReguler / $totalSemua) * 100) : 0;

        // Agregasi Data 7 Hari Terakhir untuk Grafik Mingguan
        $weeklyData = [];
        $maxDailyCount = 1;
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dayName = $date->translatedFormat('D');
            $count = Queue::onEffectiveDate($date)->count();
            if ($count > $maxDailyCount) {
                $maxDailyCount = $count;
            }
            $weeklyData[] = [
                'date'     => $date->format('Y-m-d'),
                'day'      => $dayName,
                'count'    => $count,
                'is_today' => ($i === 0),
            ];
        }

        foreach ($weeklyData as &$d) {
            $d['height_pct'] = max(15, round(($d['count'] / $maxDailyCount) * 100));
            $d['is_peak'] = ($d['count'] === $maxDailyCount && $maxDailyCount > 0);
        }
        unset($d);

        // Data aktivitas perawat
        $perawatStats = User::where('role', User::ROLE_PERAWAT)
            ->withCount('examinations')
            ->get();

        // Riwayat antrean terbaru untuk tabel analitik
        $recentQueues = Queue::with(['examination.patient', 'examination.user'])
            ->latest('id')
            ->take(8)
            ->get();

        return view('admin.statistik', compact(
            'totalPerawatAktif',
            'totalAntreanHariIni',
            'totalNomorAntrean',
            'totalKeseluruhanAntrean',
            'totalGagal',
            'antreanPrioritasTinggi',
            'antreanReguler',
            'persenPrioritasTinggi',
            'persenReguler',
            'weeklyData',
            'perawatStats',
            'recentQueues'
        ));
    }

    /**
     * Tampilan cetak resmi lembar ringkasan operasional triase & statistik antrean.
     */
    public function cetakStatistik()
    {
        $totalPerawatAktif = User::where('role', User::ROLE_PERAWAT)->where('is_active', true)->count();
        $totalAntreanHariIni = Queue::onEffectiveDate(Carbon::today())->count();
        $totalNomorAntrean = Queue::where('status', Queue::STATUS_GENERATED)->count();
        $totalKeseluruhanAntrean = Queue::count();
        $totalGagal = Examination::where('processing_status', Examination::STATUS_FAILED)->count();

        $antreanPrioritasTinggi = Queue::where('status', Queue::STATUS_GENERATED)->where('queue_category', 'A')->count();
        $antreanReguler = Queue::where('status', Queue::STATUS_GENERATED)->where('queue_category', 'B')->count();
        $totalKategori = $antreanPrioritasTinggi + $antreanReguler;
        $totalSemua = $totalKategori > 0 ? $totalKategori : 1;

        $persenPrioritasTinggi = $totalKategori > 0 ? round(($antreanPrioritasTinggi / $totalSemua) * 100) : 0;
        $persenReguler = $totalKategori > 0 ? round(($antreanReguler / $totalSemua) * 100) : 0;

        $perawatStats = User::where('role', User::ROLE_PERAWAT)
            ->withCount('examinations')
            ->get();

        $recentQueues = Queue::with(['examination.patient', 'examination.user'])
            ->latest('id')
            ->take(15)
            ->get();

        return view('admin.statistik-cetak', compact(
            'totalPerawatAktif',
            'totalAntreanHariIni',
            'totalNomorAntrean',
            'totalKeseluruhanAntrean',
            'totalGagal',
            'antreanPrioritasTinggi',
            'antreanReguler',
            'persenPrioritasTinggi',
            'persenReguler',
            'perawatStats',
            'recentQueues'
        ));
    }
}
