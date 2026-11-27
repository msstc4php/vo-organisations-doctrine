<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Tests\Unit\Orm;

use Doctrine\DBAL\Platforms\SQLitePlatform;
use Doctrine\DBAL\Types\Type;
use InvalidArgumentException;
use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\Exception\InvalidValueObjectException;
use MSSTC4PHP\ValueObject\Organisations\AU\Abn;
use MSSTC4PHP\ValueObject\Organisations\AU\Acn;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\AuAbnType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\AuAcnType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\BrCnpjType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\ChUidType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\CnUnifiedSocialCreditCodeType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\EuVatNumberType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\FrSirenType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\FrSiretType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\GbCompanyNumberType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\GbVatNumberType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\InGstinType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\ItPartitaIvaType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\JpCorporateNumberType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\JpQualifiedInvoiceIssuerNumberType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\MxLegalEntityRfcType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\PlNipType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\PlRegonType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\RuKppType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\RuLegalEntityInnType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\RuOgrnipType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\RuOgrnType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\UsEinType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Tests\Support\Samples;
use MSSTC4PHP\ValueObject\Organisations\Exception\InvalidOrganisationIdentifierException;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AuAbnType::class)]
#[CoversClass(AuAcnType::class)]
#[CoversClass(BrCnpjType::class)]
#[CoversClass(ChUidType::class)]
#[CoversClass(CnUnifiedSocialCreditCodeType::class)]
#[CoversClass(EuVatNumberType::class)]
#[CoversClass(FrSirenType::class)]
#[CoversClass(FrSiretType::class)]
#[CoversClass(GbCompanyNumberType::class)]
#[CoversClass(GbVatNumberType::class)]
#[CoversClass(InGstinType::class)]
#[CoversClass(ItPartitaIvaType::class)]
#[CoversClass(JpCorporateNumberType::class)]
#[CoversClass(JpQualifiedInvoiceIssuerNumberType::class)]
#[CoversClass(MxLegalEntityRfcType::class)]
#[CoversClass(PlNipType::class)]
#[CoversClass(PlRegonType::class)]
#[CoversClass(RuOgrnType::class)]
#[CoversClass(RuOgrnipType::class)]
#[CoversClass(RuLegalEntityInnType::class)]
#[CoversClass(RuKppType::class)]
#[CoversClass(UsEinType::class)]
#[UsesClass(TypeRegistrar::class)]
final class StringTypesTest extends TestCase
{
    private SQLitePlatform $platform;

    #[Override]
    protected function setUp(): void
    {
        TypeRegistrar::registerAll();
        $this->platform = new SQLitePlatform();
    }

    #[DataProviderExternal(Samples::class, 'stringPairs')]
    public function testRoundTripsTheCanonicalForm(string $name, StringConvertible $vo): void
    {
        $type = Type::getType($name);

        $stored = $type->convertToDatabaseValue($vo, $this->platform);
        self::assertSame((string) $vo, $stored);

        $restored = $type->convertToPHPValue($stored, $this->platform);
        self::assertInstanceOf($vo::class, $restored);
        self::assertSame((string) $vo, (string) $restored);
    }

    #[DataProviderExternal(Samples::class, 'stringLengths')]
    public function testColumnLengthIsTheCharacterLengthOfTheLongestForm(string $name, StringConvertible $vo, int $length): void
    {
        self::assertSame(
            \sprintf('VARCHAR(%d)', $length),
            Type::getType($name)->getSQLDeclaration([], $this->platform),
        );
        self::assertSame($length, \mb_strlen((string) $vo));
        self::assertSame($length, \constant($vo::class . '::MAX_LENGTH'));
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testNullRoundTrips(string $name): void
    {
        $type = Type::getType($name);

        self::assertNull($type->convertToDatabaseValue(null, $this->platform));
        self::assertNull($type->convertToPHPValue(null, $this->platform));
    }

    #[DataProviderExternal(Samples::class, 'stringInvalids')]
    public function testInvalidStoredValueThrowsWithoutEchoingIt(string $name, string $invalid): void
    {
        try {
            Type::getType($name)->convertToPHPValue($invalid, $this->platform);
            self::fail('An invalid stored value was accepted.');
        } catch (InvalidValueObjectException $exception) {
            self::assertInstanceOf(InvalidOrganisationIdentifierException::class, $exception);
            self::assertStringNotContainsString($invalid, $exception->getMessage());
        }
    }

    #[DataProviderExternal(Samples::class, 'stringPairs')]
    public function testRefusesAValueObjectOfAnotherClassOnWrite(string $name, StringConvertible $vo): void
    {
        $foreign = $vo instanceof Abn ? Acn::from('000000019') : Abn::from('51824753556');

        try {
            Type::getType($name)->convertToDatabaseValue($foreign, $this->platform);
            self::fail('A value object of another class was written.');
        } catch (InvalidArgumentException $exception) {
            self::assertSame(\sprintf('Expected %s, got %s.', $vo::class, $foreign::class), $exception->getMessage());
        }
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesAPlainStringOnWrite(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToDatabaseValue('51824753556', $this->platform);
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesANonStringColumnValue(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToPHPValue(123, $this->platform);
    }
}
