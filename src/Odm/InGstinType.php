<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\IN\Gstin;
use Override;

final class InGstinType extends AbstractStringVoType
{
    public const string NAME = 'org_in_gstin';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Gstin::class;
    }
}
