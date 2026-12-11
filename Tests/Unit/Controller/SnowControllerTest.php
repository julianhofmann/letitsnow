<?php

declare(strict_types=1);

namespace Xitnelat\LetItSnow\Tests\Unit\Controller;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;
use Xitnelat\LetItSnow\Controller\SnowController;

#[CoversClass(SnowController::class)]
final class SnowControllerTest extends UnitTestCase
{
    private SnowController $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = new SnowController();
    }

    #[Test]
    public function isActionController(): void
    {
        self::assertInstanceOf(ActionController::class, $this->subject);
    }
}
