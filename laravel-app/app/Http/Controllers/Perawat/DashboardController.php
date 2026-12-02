<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman Dashboard Perawat dengan data statistik real-time.
     */
    public function index()
    {
        $user = Auth::user();

        // 1. Antrean yang diproses oleh perawat yang login hari ini
        $antreanHariIni = Queue::whereHas('examination', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->onEffectiveDate(today())->count();

        // 2. Total pasien uji yang tersedia dalam sistem
        $totalPasienUji = Patient::count();

        // 3. Total seluruh antrean yang pernah diproses oleh perawat ini
        $totalAntreanSaya = Queue::whereHas('examination', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();

        // 4. Antrean Prioritas yang diproses oleh perawat ini hari ini & keseluruhan
        $antreanPrioritasHariIni = Queue::whereHas('examination', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->where('queue_category', 'A')->onEffectiveDate(today())->count();

        $totalPrioritasSaya = Queue::whereHas('examination', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->where('queue_category', 'A')->count();

        // Konteks agregat seluruh sistem agar tetap transparan saat hari ini = 0
        $totalSemuaAntreanSistem = Queue::count();
        $totalAntreanHariIniSistem = Queue::onEffectiveDate(today())->count();

        // 5. 5 antrean terakhir yang diproses oleh perawat yang login
        $antreanTerakhir = Queue::with(['examination.patient', 'examination.user'])
            ->whereHas('examination', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest('id')
            ->take(5)
            ->get();

        return view('perawat.dashboard', compact(
            'antreanHariIni',
            'totalPasienUji',
            'totalAntreanSaya',
            'antreanPrioritasHariIni',
            'totalPrioritasSaya',
            'totalSemuaAntreanSistem',
            'totalAntreanHariIniSistem',
            'antreanTerakhir'
        ));
    }
}
