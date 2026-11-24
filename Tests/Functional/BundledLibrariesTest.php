<?php

declare(strict_types=1);

/*
 * This file is part of the "Auth0" extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) Leuchtfeuer Digital Marketing <dev@Leuchtfeuer.com>
 */

namespace Leuchtfeuer\Auth0\Tests\Functional;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * The testing framework boots TYPO3 in classic mode, where ext_localconf.php
 * prepends the autoloader of Libraries/vendor. Any package bundled there
 * replaces the core's copy for the whole installation.
 */
final class BundledLibrariesTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = [
        'leuchtfeuer/auth0',
    ];

    /**
     * @return array<string, array{class-string}>
     */
    public static function coreProvidedSymfonyClasses(): array
    {
        return [
            'http-foundation' => ['Symfony\\Component\\HttpFoundation\\Cookie'],
            'property-access' => ['Symfony\\Component\\PropertyAccess\\PropertyAccessor'],
            'property-info' => ['Symfony\\Component\\PropertyInfo\\PropertyInfoExtractor'],
            'string' => ['Symfony\\Component\\String\\UnicodeString'],
        ];
    }

    #[Test]
    #[DataProvider('coreProvidedSymfonyClasses')]
    public function coreProvidedSymfonyClassesAreNotLoadedFromBundledLibraries(string $className): void
    {
        if (!class_exists($className)) {
            self::markTestSkipped($className . ' is not available in this installation.');
        }

        self::assertStringStartsNotWith(
            realpath(ExtensionManagementUtility::extPath('auth0')) . '/Libraries/',
            (string)(new \ReflectionClass($className))->getFileName()
        );
    }
}
