<?php

declare(strict_types=1);

namespace Xitnelat\LetItSnow\Tests\Functional\Controller;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Xitnelat\LetItSnow\Controller\SnowController;

#[CoversClass(SnowController::class)]
final class SnowControllerTest extends FunctionalTestCase
{
    private const FIXTURES_PATH = __DIR__ . '/Fixtures/Database/SnowController';

    protected array $testExtensionsToLoad = ['xitnelat/letitsnow'];

    protected array $coreExtensionsToLoad = [
        'typo3/cms-fluid-styled-content',
        'typo3/cms-install',
    ];

    protected array $pathsToLinkInTestInstance = [
        'typo3conf/ext/letitsnow/Tests/Functional/Controller/Fixtures/Sites/' => 'typo3conf/sites',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->importCSVDataSet(__DIR__ . '/Fixtures/Database/RootPage.csv');
        $this->setUpFrontendRootPage(1, [
            'constants' => [
                'EXT:fluid_styled_content/Configuration/TypoScript/constants.typoscript',
                'EXT:letitsnow/Configuration/TypoScript/constants.typoscript',
            ],
            'setup' => [
                'EXT:fluid_styled_content/Configuration/TypoScript/setup.typoscript',
                'EXT:letitsnow/Configuration/TypoScript/setup.typoscript',
                'EXT:letitsnow/Tests/Functional/Controller/Fixtures/TypoScript/Setup/Rendering.typoscript',
            ],
        ]);
        $this->importCSVDataSet(self::FIXTURES_PATH . '/ContentElement.csv');
    }

    #[Test]
    public function indexActionRendersTheSnowButton(): void
    {
        $html = $this->renderPage();

        self::assertStringContainsString('<button id="letitsnow">', $html);
    }

    #[Test]
    public function indexActionIncludesTheSnowAssets(): void
    {
        $html = $this->renderPage();

        self::assertStringContainsString('letitsnow.min.js', $html);
        self::assertStringContainsString('letitsnow.css', $html);
    }

    private function renderPage(): string
    {
        $request = (new InternalRequest())->withPageId(1);

        return (string)$this->executeFrontendSubRequest($request)->getBody();
    }
}
