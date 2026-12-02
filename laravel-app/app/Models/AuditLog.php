<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    /**
     * Aksi yang dicatat dalam audit log sistem JANTERA.
     */
    const ACTION_LOGIN                 = 'login';
    const ACTION_LOGOUT                = 'logout';
    const ACTION_CREATE_NURSE          = 'create_nurse';
    const ACTION_DEACTIVATE_NURSE      = 'deactivate_nurse';
    const ACTION_ACTIVATE_NURSE        = 'activate_nurse';
    const ACTION_CREATE_PATIENT        = 'create_patient';
    const ACTION_SEARCH_PATIENT        = 'search_patient';
    const ACTION_SELECT_PATIENT        = 'select_patient';
    const ACTION_PROCESS_QUEUE         = 'process_queue';
    const ACTION_GENERATE_QUEUE_NUMBER = 'generate_queue_number';
    const ACTION_PROCESSING_FAILED     = 'processing_failed';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'action',
        'entity_type',
        'entity_id',
        'metadata',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    // ── Relasi ───────────────────────────────────────────────────────────────

    /**
     * Pengguna yang melakukan aksi.
     * Nullable karena akun bisa dihapus atau log bisa berasal dari sistem.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

