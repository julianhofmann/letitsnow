<?php

declare(strict_types=1);

namespace Xitnelat\LetItSnow\Tests\Unit\Updates;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;
use Xitnelat\LetItSnow\Updates\PluginToContentElementUpdate;

#[CoversClass(PluginToContentElementUpdate::class)]
final class PluginToContentElementUpdateTest extends UnitTestCase
{
    private PluginToContentElementUpdate $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = new PluginToContentElementUpdate(self::createStub(ConnectionPool::class));
    }

    #[Test]
    public function hasTitle(): void
    {
        self::assertNotSame('', $this->subject->getTitle());
    }

    #[Test]
    public function hasDescription(): void
    {
        self::assertNotSame('', $this->subject->getDescription());
    }

    #[Test]
    public function mapsTheLegacyListTypeToTheContentElementType(): void
    {
        $mapping = (new \ReflectionMethod($this->subject, 'getListTypeToCTypeMapping'))->invoke($this->subject);

        self::assertSame(['letitsnow_letitsnow' => 'letitsnow_letitsnow'], $mapping);
    }
}
