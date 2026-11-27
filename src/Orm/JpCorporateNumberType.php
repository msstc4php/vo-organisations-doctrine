<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\JP\CorporateNumber;
use Override;

final class JpCorporateNumberType extends AbstractStringVoType
{
    public const string NAME = 'org_jp_corporate_number';

    #[Override]
    protected function valueObjectClass(): string
    {
        return CorporateNumber::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return CorporateNumber::MAX_LENGTH;
    }
}
