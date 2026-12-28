<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\DatabaseTestCase;

class TestDatabaseIsolationTest extends DatabaseTestCase
{
    public function test_database_connection_and_migrations_use_the_isolated_test_database(): void
    {
        $connection = DB::connection()->selectOne('select database() as db, @@port as port, current_user() as usr');

        $this->assertSame('bantayligtas_test', $connection->db);
        $this->assertSame(3307, (int) $connection->port);
        $this->assertStringStartsWith('bantayligtas_test@', $connection->usr);

        $expectedMigrations = [
            '0001_01_01_000000_create_users_table',
            '0001_01_01_000001_create_cache_table',
            '0001_01_01_000002_create_jobs_table',
        ];
        $migrations = DB::table('migrations')
            ->whereIn('migration', $expectedMigrations)
            ->pluck('migration')
            ->all();

        $this->assertEqualsCanonicalizing($expectedMigrations, $migrations);
    }
}