<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use Doctrine\ODM\MongoDB\Types\Type;

/**
 * Registers every organisation value-object type. Call once at bootstrap for bare Doctrine; under Symfony map {@see
 * types()} under the top-level `doctrine_mongodb.types` instead. Registration is idempotent, so it is safe in
 * long-running workers.
 */
final class TypeRegistrar
{
    /**
     * @var array<non-empty-string, class-string<Type>>
     */
    private const array TYPES = [
        AuAbnType::NAME => AuAbnType::class,
        AuAcnType::NAME => AuAcnType::class,
        BrCnpjType::NAME => BrCnpjType::class,
        ChUidType::NAME => ChUidType::class,
        CnUnifiedSocialCreditCodeType::NAME => CnUnifiedSocialCreditCodeType::class,
        EuVatNumberType::NAME => EuVatNumberType::class,
        FrSirenType::NAME => FrSirenType::class,
        FrSiretType::NAME => FrSiretType::class,
        GbCompanyNumberType::NAME => GbCompanyNumberType::class,
        GbVatNumberType::NAME => GbVatNumberType::class,
        InGstinType::NAME => InGstinType::class,
        ItPartitaIvaType::NAME => ItPartitaIvaType::class,
        JpCorporateNumberType::NAME => JpCorporateNumberType::class,
        JpQualifiedInvoiceIssuerNumberType::NAME => JpQualifiedInvoiceIssuerNumberType::class,
        MxLegalEntityRfcType::NAME => MxLegalEntityRfcType::class,
        PlNipType::NAME => PlNipType::class,
        PlRegonType::NAME => PlRegonType::class,
        RuOgrnType::NAME => RuOgrnType::class,
        RuOgrnipType::NAME => RuOgrnipType::class,
        RuLegalEntityInnType::NAME => RuLegalEntityInnType::class,
        RuKppType::NAME => RuKppType::class,
        UsEinType::NAME => UsEinType::class,
    ];

    public static function registerAll(): void
    {
        foreach (self::types() as $name => $class) {
            if (!Type::hasType($name)) {
                Type::addType($name, $class);
            }
        }
    }

    /**
     * @return array<non-empty-string, class-string<Type>>
     */
    public static function types(): array
    {
        return self::TYPES;
    }
}
