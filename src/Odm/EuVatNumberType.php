<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\EU\VatNumber as EuVatNumber;
use Override;

final class EuVatNumberType extends AbstractStringVoType
{
    public const string NAME = 'org_eu_vat_number';

    #[Override]
    protected function valueObjectClass(): string
    {
        return EuVatNumber::class;
    }
}
