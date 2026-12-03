<?php

declare(strict_types=1);

namespace App\Tests\Domain\Chat;

use App\Domain\Chat\Exception\InvalidModelVersionException;
use App\Domain\Chat\ModelVersion;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * TEST UNITAIRE du Domain : le value object ModelVersion refuse une version
 * vide.
 */
final class ModelVersionTest extends TestCase
{
    public function testExposesItsValue(): void
    {
        $version = new ModelVersion('qwen3.5:0.8b');

        self::assertSame('qwen3.5:0.8b', $version->value);
    }

    // DataProvider : PHPUnit lance ce test une fois par valeur fournie par
    // blankValues(), chacune affichée sous son nom en cas d'échec.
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
