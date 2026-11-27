<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\GB\VatNumber as GbVatNumber;
use Override;

final class GbVatNumberType extends AbstractStringVoType
{
    public const string NAME = 'org_gb_vat_number';

    #[Override]
    protected function valueObjectClass(): string
    {
        return GbVatNumber::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return GbVatNumber::MAX_LENGTH;
    }
}
