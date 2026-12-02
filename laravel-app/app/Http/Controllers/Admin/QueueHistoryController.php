<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Queue;
use App\Services\AuditLogService;
use App\Services\PredictionApiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QueueHistoryController extends Controller
{
    /**
     * Tampilkan seluruh riwayat antrean global dari seluruh stasiun kerja perawat.
     */
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'semua');
        $search = trim($request->get('q', ''));
        $kategori = $request->get('kategori', '');
        $periodeLabel = Queue::periodLabel($periode);

        // Query dasar terfilter periode (dipakai konsisten untuk tabel & statistik periode aktif)
        $periodBaseQuery = Queue::query()->filterPeriod($periode);
        $query = Queue::with(['examination.patient', 'examination.user'])
            ->filterPeriod($periode);

        // Filter Kategori Antrean
        if (!empty($kategori)) {
            $query->where('queue_category', $kategori);
        }

        // Filter Pencarian Global
        if (!empty($search)) {
            $query->where(function ($subQ) use ($search) {
                $subQ->where('queue_number', 'like', "%{$search}%")
                     ->orWhereHas('examination.patient', function ($pQ) use ($search) {
                         $cleanSearch = str_replace(['*', '-', ' '], '%', $search);
                         $pQ->where('masked_nik', 'like', "%{$cleanSearch}%")
                            ->orWhere('patient_code', 'like', "%{$search}%")
                            ->orWhere('display_name', 'like', "%{$search}%");
                     })
                     ->orWhereHas('examination.user', function ($uQ) use ($search) {
                         $uQ->where('name', 'like', "%{$search}%");
                     });
            });
        }

        $queues = $query->latest('id')->paginate(10)->withQueryString();

        // Statistik Agregat untuk Visualizer Atas (mengikuti periode aktif + info total keseluruhan)
        $totalKeseluruhan = Queue::count();
        $totalAntrean = (clone $periodBaseQuery)->count();
        $totalSesuaiFilter = $queues->total();
        $totalHariIni = Queue::onEffectiveDate(Carbon::today())->count();
        $antreanPrioritasTinggi = (clone $periodBaseQuery)->where('queue_category', 'A')->count();
        $antreanReguler = (clone $periodBaseQuery)->where('queue_category', 'B')->count();

        $totalKategori = $antreanPrioritasTinggi + $antreanReguler;
        $persenPrioritasTinggi = $totalKategori > 0 ? round(($antreanPrioritasTinggi / $totalKategori) * 100) : 0;
        $persenReguler = $totalKategori > 0 ? round(($antreanReguler / $totalKategori) * 100) : 0;

        // Agregasi Data 7 Hari Terakhir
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

        return view('admin.antrean.riwayat', compact(
            'queues',
            'periode',
            'periodeLabel',
            'search',
            'kategori',
            'totalAntrean',
            'totalKeseluruhan',
            'totalSesuaiFilter',
            'totalHariIni',
            'antreanPrioritasTinggi',
            'antreanReguler',
            'persenPrioritasTinggi',
            'persenReguler',
            'weeklyData'
        ));
    }

    /**
     * Tampilkan detail pemeriksaan dan antrean (bisa via JSON atau view).
     */
    public function show($id)
    {
        $queue = Queue::with(['examination.patient', 'examination.user'])->findOrFail($id);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json($queue);
        }

        $allFactors = PredictionApiService::resolveFactorsForExamination($queue->examination);

        return view('perawat.antrean.hasil', compact('queue', 'allFactors'));
    }

    /**
     * Update data kategori atau status antrean oleh Admin.
     */
    public function update(Request $request, $id)
    {
        $queue = Queue::findOrFail($id);

        $validated = $request->validate([
            'queue_category' => ['required', 'in:A,B'],
            'status'         => ['required', 'in:generated,processing,draft,failed,cancelled_before_processing'],
        ]);

        $oldCategory = $queue->queue_category;
        $oldStatus = $queue->status;

        $queue->queue_category = $validated['queue_category'];
        $queue->status = $validated['status'];
        $queue->save();

        if ($queue->examination) {
            $queue->examination->queue_category = $validated['queue_category'];
            $queue->examination->save();
        }

        AuditLogService::log(
            'update_queue',
            "Admin mengubah antrean {$queue->queue_number}: Kategori {$oldCategory} -> {$validated['queue_category']}, Status {$oldStatus} -> {$validated['status']}",
            'Queue',
            $queue->id,
            Auth::id()
        );

        return redirect()->route('admin.antrean.riwayat')
            ->with('success', "Nomor antrean {$queue->queue_number} berhasil diperbarui.");
    }

    /**
     * Hapus rekaman antrean oleh Admin.
     */
    public function destroy($id)
    {
        $queue = Queue::findOrFail($id);
        $queueNumber = $queue->queue_number;
        $queueId = $queue->id;

        $queue->delete();

        AuditLogService::log(
            'delete_queue',
            "Admin menghapus rekaman nomor antrean: {$queueNumber}",
            'Queue',
            $queueId,
            Auth::id()
        );

        return redirect()->route('admin.antrean.riwayat')
            ->with('success', "Nomor antrean {$queueNumber} berhasil dihapus dari sistem.");
    }
}
