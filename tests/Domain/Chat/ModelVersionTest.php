<?php

declare(strict_types=1);

namespace App\Tests\Domain\Chat;

use App\Domain\Chat\Exception\InvalidModelVersionException;
use App\Domain\Chat\ModelVersion;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ModelVersionTest extends TestCase
{
    public function testExposesItsValue(): void
    {
        $version = new ModelVersion('qwen3.5:0.8b');

        self::assertSame('qwen3.5:0.8b', $version->value);
    }

    #[DataProvider('blankValues')]
    public function testRejectsBlankValue(string $blank): void
    {
        $this->expectException(InvalidModelVersionException::class);

        new ModelVersion($blank);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function blankValues(): iterable
    {
        yield 'empty string' => [''];
        yield 'only spaces' => ['   '];
    }
}
