<?php

declare(strict_types=1);

namespace ComposerUnused\ComposerUnused\Test\Unit\Composer;

use ComposerUnused\ComposerUnused\Composer\Config;
use ComposerUnused\ComposerUnused\Composer\LocalPackageInstalledPath;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

final class LocalPackageInstalledPathTest extends TestCase
{
    public function testVendorDirectoryPaths(): void
    {
        $config = new Config();
        $config->setBaseDir('/app');
        $property = new ReflectionProperty(Config::class, 'config');

        $directories = [
            'deps' => '/app' . DIRECTORY_SEPARATOR . 'deps',
            '/deps' => '/deps',
            'C:\deps' => 'C:\deps',
            '\\\\server\deps' => '\\\\server\deps',
        ];
        foreach ($directories as $vendor => $expected) {
            $property->setValue($config, ['vendor-dir' => $vendor]);
            $paths = new LocalPackageInstalledPath($config);
            $prefix = $expected . DIRECTORY_SEPARATOR . 'composer' . DIRECTORY_SEPARATOR;

            self::assertSame($prefix . 'installed.php', $paths->getInstalledPhpArrayPath());
            self::assertSame($prefix . 'installed.json', $paths->getInstalledJsonPath());
        }
    }
}
