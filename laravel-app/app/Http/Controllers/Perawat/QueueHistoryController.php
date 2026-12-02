<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Services\PredictionApiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QueueHistoryController extends Controller
{
    /**
     * Tampilkan riwayat antrean yang diproses oleh perawat yang sedang login.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $periode = $request->get('periode', 'semua');
        $search = trim($request->get('q', ''));
        $kategori = $request->get('kategori', '');
        $periodeLabel = Queue::periodLabel($periode);

        $nurseBaseQuery = Queue::whereHas('examination', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        });

        $query = Queue::with(['examination.patient', 'examination.user'])
            ->whereHas('examination', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->filterPeriod($periode);

        // Filter Kategori Antrean ('A' / 'B')
        if (!empty($kategori)) {
            $query->where('queue_category', $kategori);
        }

        // Filter Pencarian (Nomor antrean, ID Pasien, NIK, Nama)
        if (!empty($search)) {
            $query->where(function ($subQ) use ($search) {
                $subQ->where('queue_number', 'like', "%{$search}%")
                     ->orWhereHas('examination.patient', function ($pQ) use ($search) {
                         $cleanSearch = str_replace(['*', '-', ' '], '%', $search);
                         $pQ->where('masked_nik', 'like', "%{$cleanSearch}%")
                            ->orWhere('patient_code', 'like', "%{$search}%")
                            ->orWhere('display_name', 'like', "%{$search}%");
                     });
            });
        }

        $queues = $query->latest('id')->paginate(10)->withQueryString();

        // Hitung ringkasan statistik perawat (mengikuti periode aktif & total akun keseluruhan)
        $totalBerkas = (clone $nurseBaseQuery)->count();
        $totalSesuaiFilter = $queues->total();
        $totalPeriodeAktif = (clone $nurseBaseQuery)->filterPeriod($periode)->count();
        $totalHariIni = (clone $nurseBaseQuery)->onEffectiveDate(Carbon::today())->count();
        $totalPrioritasTinggi = (clone $nurseBaseQuery)->filterPeriod($periode)->where('queue_category', 'A')->count();
        $totalPrioritasKeseluruhan = (clone $nurseBaseQuery)->where('queue_category', 'A')->count();
        $totalKeseluruhanSistem = Queue::count();

        return view('perawat.antrean.riwayat', compact(
            'queues',
            'periode',
            'periodeLabel',
            'search',
            'kategori',
            'totalBerkas',
            'totalSesuaiFilter',
            'totalPeriodeAktif',
            'totalHariIni',
            'totalPrioritasTinggi',
            'totalPrioritasKeseluruhan',
            'totalKeseluruhanSistem'
        ));
    }

    /**
     * Mengambil detail satu pemeriksaan & antrean via JSON untuk modal detail.
     */
    public function show($id)
    {
        $user = Auth::user();

        $queue = Queue::with(['examination.patient', 'examination.user'])
            ->whereHas('examination', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->findOrFail($id);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json($queue);
        }

        $allFactors = PredictionApiService::resolveFactorsForExamination($queue->examination);

        return view('perawat.antrean.hasil', compact('queue', 'allFactors'));
    }
}
