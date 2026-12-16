<?php

namespace Sportic\Waiver\Tests\Utility;

use Sportic\Waiver\Bundle\Library\View\ViewUtility;
use Sportic\Waiver\Utility\WaiverPaths;
use Sportic\Waiver\WaiverServiceProvider;
use PHPUnit\Framework\TestCase;

class WaiverPathsTest extends TestCase
{
    public function test_resources()
    {
        self::assertEquals(
            PROJECT_BASE_PATH . '/resources',
            WaiverPaths::resources()
        );
        self::assertDirectoryExists(WaiverPaths::resources('/views'));
        self::assertDirectoryExists(WaiverPaths::resources('/lang'));
        self::assertDirectoryExists(WaiverPaths::images());
    }

    public function test_view_paths_are_registered_from_root_resources()
    {
        $view = new class {
            public array $paths = [];

            public function addPath($path, $namespace = null): void
            {
                $this->paths[] = [$path, $namespace];
            }
        };

        ViewUtility::registerViewPaths($view, 'frontend');
        ViewUtility::registerViewPaths($view, 'admin');

        self::assertSame([
            [PROJECT_BASE_PATH . '/resources/views/frontend', null],
            [PROJECT_BASE_PATH . '/resources/views/frontend', ViewUtility::NAMESPACE],
            [PROJECT_BASE_PATH . '/resources/views/admin', null],
            [PROJECT_BASE_PATH . '/resources/views/admin', ViewUtility::NAMESPACE],
        ], $view->paths);
    }

    public function test_translations_are_loaded_from_root_resources()
    {
        $provider = new class extends WaiverServiceProvider {
            public function translationDirectory(): string
            {
                return $this->translationsPath();
            }
        };

        self::assertSame(PROJECT_BASE_PATH . '/resources/lang/', $provider->translationDirectory());
        self::assertFileExists($provider->translationDirectory() . 'en/spt_waiver_consents.php');
        self::assertFileExists($provider->translationDirectory() . 'ro/spt_waiver_consents.php');
    }
}
