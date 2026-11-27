<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Tests\Support;

use MSSTC4PHP\ValueObject\Contract\StringConvertible;
use MSSTC4PHP\ValueObject\Organisations\AU\Abn;
use MSSTC4PHP\ValueObject\Organisations\AU\Acn;
use MSSTC4PHP\ValueObject\Organisations\BR\Cnpj;
use MSSTC4PHP\ValueObject\Organisations\CH\Uid;
use MSSTC4PHP\ValueObject\Organisations\CN\UnifiedSocialCreditCode;
use MSSTC4PHP\ValueObject\Organisations\EU\VatNumber as EuVatNumber;
use MSSTC4PHP\ValueObject\Organisations\FR\Siren;
use MSSTC4PHP\ValueObject\Organisations\FR\Siret;
use MSSTC4PHP\ValueObject\Organisations\GB\CompanyNumber;
use MSSTC4PHP\ValueObject\Organisations\GB\VatNumber as GbVatNumber;
use MSSTC4PHP\ValueObject\Organisations\IN\Gstin;
use MSSTC4PHP\ValueObject\Organisations\IT\PartitaIva;
use MSSTC4PHP\ValueObject\Organisations\JP\CorporateNumber;
use MSSTC4PHP\ValueObject\Organisations\JP\QualifiedInvoiceIssuerNumber;
use MSSTC4PHP\ValueObject\Organisations\MX\LegalEntityRfc;
use MSSTC4PHP\ValueObject\Organisations\PL\Nip;
use MSSTC4PHP\ValueObject\Organisations\PL\Regon;
use MSSTC4PHP\ValueObject\Organisations\RU\Kpp;
use MSSTC4PHP\ValueObject\Organisations\RU\LegalEntityInn;
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrn;
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrnip;
use MSSTC4PHP\ValueObject\Organisations\US\Ein;

/**
 * Per type: the name, a canonical sample, the column length as a literal, a stored value that must be refused and
 * whether the sample has the longest accepted length (then one more character must be refused).
 */
final class Samples
{
    public const string BAD_STORED = 'zz9qq!';

    /**
     * @return iterable<string, array{non-empty-string, StringConvertible, positive-int, non-empty-string, bool}>
     */
    public static function strings(): iterable
    {
        yield 'au abn' => ['org_au_abn', Abn::from('51824753556'), 11, self::BAD_STORED, true];
        yield 'au acn' => ['org_au_acn', Acn::from('000000019'), 9, self::BAD_STORED, true];
        yield 'br cnpj' => ['org_br_cnpj', Cnpj::from('12ABC34501DE35'), 14, self::BAD_STORED, true];
        yield 'ch uid' => ['org_ch_uid', Uid::from('CHE109322551'), 12, self::BAD_STORED, true];
        yield 'cn unified_social_credit_code' => ['org_cn_unified_social_credit_code', UnifiedSocialCreditCode::from('91350100M000100Y43'), 18, self::BAD_STORED, true];
        yield 'eu vat_number' => ['org_eu_vat_number', EuVatNumber::from('NL123456789B01'), 14, self::BAD_STORED, true];
        yield 'fr siren' => ['org_fr_siren', Siren::from('732829320'), 9, self::BAD_STORED, true];
        yield 'fr siret' => ['org_fr_siret', Siret::from('73282932000074'), 14, self::BAD_STORED, true];
        yield 'gb company_number' => ['org_gb_company_number', CompanyNumber::from('00445790'), 8, self::BAD_STORED, true];
        yield 'gb vat_number' => ['org_gb_vat_number', GbVatNumber::from('123456789001'), 12, self::BAD_STORED, true];
        yield 'in gstin' => ['org_in_gstin', Gstin::from('27AAPFU0939F1ZV'), 15, self::BAD_STORED, true];
        yield 'it partita_iva' => ['org_it_partita_iva', PartitaIva::from('00743110157'), 11, self::BAD_STORED, true];
        yield 'jp corporate_number' => ['org_jp_corporate_number', CorporateNumber::from('7000012050002'), 13, self::BAD_STORED, true];
        yield 'jp qualified_invoice_issuer_number' => ['org_jp_qualified_invoice_issuer_number', QualifiedInvoiceIssuerNumber::from('T7000012050002'), 14, self::BAD_STORED, true];
        yield 'mx legal_entity_rfc' => ['org_mx_legal_entity_rfc', LegalEntityRfc::from('ÑAB010101AB1'), 12, self::BAD_STORED, true];
        yield 'pl nip' => ['org_pl_nip', Nip::from('1234563218'), 10, self::BAD_STORED, true];
        yield 'pl regon' => ['org_pl_regon', Regon::from('12345678512347'), 14, self::BAD_STORED, true];
        yield 'ru ogrn' => ['org_ru_ogrn', Ogrn::from('1027700132195'), 13, self::BAD_STORED, true];
        yield 'ru ogrnip' => ['org_ru_ogrnip', Ogrnip::from('304500116000157'), 15, self::BAD_STORED, true];
        yield 'ru legal_entity_inn' => ['org_ru_legal_entity_inn', LegalEntityInn::from('7707083893'), 10, self::BAD_STORED, true];
        yield 'ru kpp' => ['org_ru_kpp', Kpp::from('773601001'), 9, self::BAD_STORED, true];
        yield 'us ein' => ['org_us_ein', Ein::from('123456789'), 9, self::BAD_STORED, true];
    }

    /**
     * @return iterable<string, array{non-empty-string}>
     */
    public static function stringNames(): iterable
    {
        foreach (self::strings() as $label => [$name]) {
            yield $label => [$name];
        }
    }

    /**
     * @return iterable<string, array{non-empty-string, StringConvertible}>
     */
    public static function stringPairs(): iterable
    {
        foreach (self::strings() as $label => [$name, $vo]) {
            yield $label => [$name, $vo];
        }
    }

    /**
     * @return iterable<string, array{non-empty-string, StringConvertible, positive-int, bool}>
     */
    public static function stringLengths(): iterable
    {
        foreach (self::strings() as $label => [$name, $vo, $length, , $atMax]) {
            yield $label => [$name, $vo, $length, $atMax];
        }
    }

    /**
     * @return iterable<string, array{non-empty-string, non-empty-string}>
     */
    public static function stringInvalids(): iterable
    {
        foreach (self::strings() as $label => [$name, , , $invalid]) {
            yield $label => [$name, $invalid];
        }
    }
}
