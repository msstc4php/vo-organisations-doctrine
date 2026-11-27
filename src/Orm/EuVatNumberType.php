<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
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

    #[Override]
    protected function columnLength(): int
    {
        return EuVatNumber::MAX_LENGTH;
    }
}
