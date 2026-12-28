<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

class NoUnguardedDatabaseTraitsTest extends TestCase
{
    public function test_database_refresh_traits_are_only_used_by_the_guarded_test_base(): void
    {
        $testsRoot = dirname(__DIR__);
        $allowedFiles = [
            'tests/DatabaseTestCase.php',
            'tests/Unit/NoUnguardedDatabaseTraitsTest.php',
        ];
        $traits = ['RefreshDatabase', 'LazilyRefreshDatabase', 'DatabaseMigrations', 'DatabaseTruncation'];
        $offendingFiles = [];

        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($testsRoot));

        foreach ($files as $file) {
            if (! $file instanceof SplFileInfo || ! $file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }

            $relativePath = 'tests/'.str_replace('\\', '/', substr($file->getPathname(), strlen($testsRoot) + 1));

            if (in_array($relativePath, $allowedFiles, true)) {
                continue;
            }

            $contents = file_get_contents($file->getPathname());

            foreach (explode("\n", $contents) as $line) {
                $code = ltrim($line);

                if (str_starts_with($code, '//') || str_starts_with($code, '#') || str_starts_with($code, '/*') || str_starts_with($code, '*')) {
                    continue;
                }

                foreach ($traits as $trait) {
                    if (str_contains($line, $trait)) {
                        $offendingFiles[] = $relativePath;
                        break 2;
                    }
                }
            }
        }

        $this->assertSame(
            [],
            $offendingFiles,
            "Unguarded database refresh trait references found in:\n".implode("\n", $offendingFiles),
        );
    }
}