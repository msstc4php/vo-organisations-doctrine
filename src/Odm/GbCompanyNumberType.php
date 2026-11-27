<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\GB\CompanyNumber;
use Override;

final class GbCompanyNumberType extends AbstractStringVoType
{
    public const string NAME = 'org_gb_company_number';

    #[Override]
    protected function valueObjectClass(): string
    {
        return CompanyNumber::class;
    }
}
