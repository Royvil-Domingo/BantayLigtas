<?php

namespace Tests\Support;

use RuntimeException;

final class DatabaseSafetyGuard
{
    public static function assertSafe(string $environment, ?string $database, int|string|null $port, ?string $currentUser): void
    {
        if ($environment !== 'testing') {
            throw new RuntimeException('Unsafe database configuration: environment must be testing.');
        }

        if ($database !== 'bantayligtas_test') {
            throw new RuntimeException('Unsafe database configuration: database must be bantayligtas_test.');
        }

        if ((string) $port !== '3307') {
            throw new RuntimeException('Unsafe database configuration: port must be 3307.');
        }

        if ($currentUser === null || ! str_starts_with($currentUser, 'bantayligtas_test@')) {
            throw new RuntimeException('Unsafe database configuration: current user must use the bantayligtas_test account.');
        }
    }
}