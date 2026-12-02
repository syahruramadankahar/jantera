<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLogService
{
    /**
     * Catat aktivitas pengguna ke tabel audit_logs.
     *
     * @param  string  $action  Jenis aksi (mengacu pada konstanta AuditLog::ACTION_*)
     * @param  array|string|null  $details  Deskripsi atau detail tambahan dalam bentuk string/array
     * @param  string|null  $entityType  Nama model atau tipe entitas (opsional)
     * @param  int|null  $entityId  ID entitas terkait (opsional)
     * @param  int|null  $userId  ID user (opsional, otomatis mengambil user yang sedang login jika null)
     * @return \App\Models\AuditLog
     */
    public static function log(
        string $action,
        array|string|null $details = null,
        ?string $entityType = null,
        ?int $entityId = null,
        ?int $userId = null
    ): AuditLog {
        // Tentukan user_id
        $finalUserId = $userId ?? Auth::id();

        // Siapkan metadata
        $metadata = [];

        // Tambahkan informasi request jika tersedia
        try {
            $metadata['ip_address'] = Request::ip();
            $metadata['user_agent'] = Request::userAgent();
        } catch (\Throwable $e) {
            // Abaikan jika dipanggil di luar konteks HTTP request
        }

        // Susun payload detail
        if (is_array($details)) {
            $metadata = array_merge($metadata, $details);
        } elseif (is_string($details) && trim($details) !== '') {
            $metadata['description'] = $details;
        }

        return AuditLog::create([
            'user_id'     => $finalUserId,
            'action'      => $action,
            'entity_type' => $entityType,
            'entity_id'   => $entityId,
            'metadata'    => !empty($metadata) ? $metadata : null,
        ]);
    }

    /**
     * Helper spesifik untuk mencatat aktivitas login.
     */
    public static function logLogin(?int $userId = null, ?string $description = null): AuditLog
    {
        return self::log(
            AuditLog::ACTION_LOGIN,
            $description ?? 'Pengguna berhasil masuk ke dalam sistem JANTERA.',
            'User',
            $userId ?? Auth::id(),
            $userId
        );
    }

    /**
     * Helper spesifik untuk mencatat aktivitas logout.
     */
    public static function logLogout(?int $userId = null, ?string $description = null): AuditLog
    {
        return self::log(
            AuditLog::ACTION_LOGOUT,
            $description ?? 'Pengguna keluar dari sesi sistem JANTERA.',
            'User',
            $userId ?? Auth::id(),
            $userId
        );
    }
}
