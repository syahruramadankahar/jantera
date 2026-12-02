<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Queue extends Model
{
    use HasFactory;

    /**
     * Status antrean yang diizinkan dalam scope sistem JANTERA.
     *
     * Sistem berhenti setelah nomor antrean dihasilkan.
     * Status seperti 'called', 'in_examination', dll. TIDAK digunakan.
     */
    const STATUS_DRAFT                     = 'draft';
    const STATUS_PROCESSING                = 'processing';
    const STATUS_GENERATED                 = 'generated';
    const STATUS_FAILED                    = 'failed';
    const STATUS_CANCELLED_BEFORE_PROCESSING = 'cancelled_before_processing';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'examination_id',
        'queue_number',
        'queue_category',
        'status',
        'generated_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'generated_at' => 'datetime',
        ];
    }

    // ── Relasi ───────────────────────────────────────────────────────────────

    /**
     * Pemeriksaan yang menghasilkan antrean ini.
     */
    public function examination(): BelongsTo
    {
        return $this->belongsTo(Examination::class);
    }

    // ── Query Scopes Waktu Efektif (generated_at ?? created_at) ──────────────

    /**
     * Filter antrean pada tanggal tertentu berdasarkan generated_at (atau created_at jika null).
     */
    public function scopeOnEffectiveDate(Builder $query, CarbonInterface $date): Builder
    {
        return $query->whereBetween(
            DB::raw('COALESCE(generated_at, created_at)'),
            [$date->copy()->startOfDay(), $date->copy()->endOfDay()]
        );
    }

    /**
     * Filter antrean pada rentang waktu tertentu berdasarkan generated_at (atau created_at jika null).
     */
    public function scopeInEffectiveBetween(Builder $query, CarbonInterface $start, CarbonInterface $end): Builder
    {
        return $query->whereBetween(
            DB::raw('COALESCE(generated_at, created_at)'),
            [$start, $end]
        );
    }

    /**
     * Filter antrean sesuai opsi periode UI (hari_ini, minggu_ini, bulan_ini, semua).
     */
    public function scopeFilterPeriod(Builder $query, string $periode): Builder
    {
        $now = now();

        return match ($periode) {
            'hari_ini'   => $query->onEffectiveDate($now->copy()),
            'minggu_ini' => $query->inEffectiveBetween($now->copy()->startOfWeek(), $now->copy()->endOfWeek()),
            'bulan_ini'  => $query->inEffectiveBetween($now->copy()->startOfMonth(), $now->copy()->endOfMonth()),
            default      => $query,
        };
    }

    /**
     * Kembalikan label manusiawi untuk periode filter aktif.
     */
    public static function periodLabel(string $periode): string
    {
        return match ($periode) {
            'hari_ini'   => 'Hari Ini',
            'minggu_ini' => 'Minggu Ini',
            'bulan_ini'  => 'Bulan Ini',
            default      => 'Semua Periode',
        };
    }
}

