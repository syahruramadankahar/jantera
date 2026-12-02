<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

abstract class TestCase extends BaseTestCase
{
    protected ?int $maxAuditLogIdBeforeTest = null;

    protected function setUp(): void
    {
        parent::setUp();

        try {
            if (Schema::hasTable('audit_logs')) {
                $this->maxAuditLogIdBeforeTest = (int) (DB::table('audit_logs')->max('id') ?? 0);
            }
        } catch (\Throwable) {
            $this->maxAuditLogIdBeforeTest = null;
        }
    }

    protected function tearDown(): void
    {
        try {
            if ($this->maxAuditLogIdBeforeTest !== null && Schema::hasTable('audit_logs')) {
                DB::table('audit_logs')->where('id', '>', $this->maxAuditLogIdBeforeTest)->delete();
            }
        } catch (\Throwable) {
            // Abaikan jika koneksi DB tidak tersedia pada teardown
        }

        parent::tearDown();
    }
}
