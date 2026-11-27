<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Tests\Unit\Odm;

use Doctrine\ODM\MongoDB\Types\Type;
use InvalidArgumentException;
use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\Exception\InvalidValueObjectException;
use MSSTC4PHP\ValueObject\Organisations\AU\Abn;
use MSSTC4PHP\ValueObject\Organisations\AU\Acn;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\AuAbnType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\AuAcnType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\BrCnpjType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\ChUidType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\CnUnifiedSocialCreditCodeType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\EuVatNumberType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\FrSirenType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\FrSiretType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\GbCompanyNumberType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\GbVatNumberType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\InGstinType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\ItPartitaIvaType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\JpCorporateNumberType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\JpQualifiedInvoiceIssuerNumberType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\MxLegalEntityRfcType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\PlNipType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\PlRegonType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\RuKppType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\RuLegalEntityInnType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\RuOgrnipType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\RuOgrnType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\UsEinType;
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
    #[Override]
    protected function setUp(): void
    {
        TypeRegistrar::registerAll();
    }

    #[DataProviderExternal(Samples::class, 'stringPairs')]
    public function testRoundTripsTheCanonicalForm(string $name, StringConvertible $vo): void
    {
        $type = Type::getType($name);

        $stored = $type->convertToDatabaseValue($vo);
        self::assertSame((string) $vo, $stored);

        $restored = $type->convertToPHPValue($stored);
        self::assertInstanceOf($vo::class, $restored);
        self::assertSame((string) $vo, (string) $restored);
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testNullRoundTrips(string $name): void
    {
        $type = Type::getType($name);

        self::assertNull($type->convertToDatabaseValue(null));
        self::assertNull($type->convertToPHPValue(null));
    }

    #[DataProviderExternal(Samples::class, 'stringInvalids')]
    public function testInvalidStoredValueThrowsWithoutEchoingIt(string $name, string $invalid): void
    {
        try {
            Type::getType($name)->convertToPHPValue($invalid);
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
            Type::getType($name)->convertToDatabaseValue($foreign);
            self::fail('A value object of another class was written.');
        } catch (InvalidArgumentException $exception) {
            self::assertSame(\sprintf('Expected %s, got %s.', $vo::class, $foreign::class), $exception->getMessage());
        }
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesAPlainStringOnWrite(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToDatabaseValue('51824753556');
    }

    #[DataProviderExternal(Samples::class, 'stringNames')]
    public function testRefusesANonStringColumnValue(string $name): void
    {
        $this->expectException(InvalidArgumentException::class);

        Type::getType($name)->convertToPHPValue(123);
    }
}
