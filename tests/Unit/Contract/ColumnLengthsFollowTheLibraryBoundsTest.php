<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Tests\Unit\Contract;

use Doctrine\DBAL\Platforms\SQLitePlatform;
use Doctrine\DBAL\Types\Type;
use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Tests\Support\Samples;
use MSSTC4PHP\ValueObject\Organisations\MX\LegalEntityRfc;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Every ORM column follows the public `MAX_LENGTH` of its value object, the stored-value bound vo-organisations
 * freezes from 1.0: `VARCHAR(MAX_LENGTH)`.
 */
#[CoversNothing]
final class ColumnLengthsFollowTheLibraryBoundsTest extends TestCase
{
    /**
     * @return iterable<string, array{non-empty-string, StringConvertible}>
     */
    public static function types(): iterable
    {
        foreach (Samples::strings() as $label => [$name, $sample]) {
            yield $label => [$name, $sample];
        }
    }

    #[DataProvider('types')]
    public function testTheColumnIsTheMaxLengthOfTheValueObject(string $name, StringConvertible $sample): void
    {
        TypeRegistrar::registerAll();
        $platform = new SQLitePlatform();
        $bound = \constant($sample::class . '::MAX_LENGTH');
        self::assertIsInt($bound);

        $expected = \sprintf('VARCHAR(%d)', $bound);

        self::assertSame($expected, Type::getType($name)->getSQLDeclaration([], $platform));
    }

    public function testEveryOrmTypeHasASample(): void
    {
        $sampled = [];
        foreach (Samples::strings() as [$name]) {
            $sampled[$name] = true;
        }

        self::assertEqualsCanonicalizing(\array_keys(TypeRegistrar::types()), \array_keys($sampled));
    }

    public function testTheRfcColumnCountsCharactersAndHoldsAnEnye(): void
    {
        $rfc = LegalEntityRfc::from('ÑAB010101AB1');

        self::assertSame(12, \mb_strlen((string) $rfc));
        self::assertGreaterThan(12, \strlen((string) $rfc));
        self::assertSame(LegalEntityRfc::MAX_LENGTH, \mb_strlen((string) $rfc));
    }
}
