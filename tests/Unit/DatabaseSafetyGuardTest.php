<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Tests\Support\DatabaseSafetyGuard;

class DatabaseSafetyGuardTest extends TestCase
{
    public function test_safe_database_configuration_passes(): void
    {
        DatabaseSafetyGuard::assertSafe('testing', 'bantayligtas_test', 3307, 'bantayligtas_test@localhost');

        $this->assertTrue(true);
    }

    #[DataProvider('unsafeConfigurations')]
    public function test_unsafe_database_configurations_are_rejected(
        string $environment,
        ?string $database,
        int|string|null $port,
        ?string $currentUser,
    ): void {
        $this->expectException(RuntimeException::class);

        DatabaseSafetyGuard::assertSafe($environment, $database, $port, $currentUser);
    }

    public static function unsafeConfigurations(): array
    {
        return [
            'wrong environment' => ['local', 'bantayligtas_test', 3307, 'bantayligtas_test@localhost'],
            'development database' => ['testing', 'bantayligtas', 3307, 'bantayligtas_test@localhost'],
            'port 3306' => ['testing', 'bantayligtas_test', 3306, 'bantayligtas_test@localhost'],
            'development user' => ['testing', 'bantayligtas_test', 3307, 'bantayligtas_app@localhost'],
            'null database' => ['testing', null, 3307, 'bantayligtas_test@localhost'],
            'null port' => ['testing', 'bantayligtas_test', null, 'bantayligtas_test@localhost'],
            'null user' => ['testing', 'bantayligtas_test', 3307, null],
        ];
    }
}