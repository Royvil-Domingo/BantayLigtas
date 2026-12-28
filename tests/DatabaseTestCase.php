<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Support\DatabaseSafetyGuard;

abstract class DatabaseTestCase extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection()->selectOne('select database() as db, @@port as port, current_user() as usr');

        DatabaseSafetyGuard::assertSafe(
            app()->environment(),
            $connection->db ?? null,
            $connection->port ?? null,
            $connection->usr ?? null,
        );
    }
}