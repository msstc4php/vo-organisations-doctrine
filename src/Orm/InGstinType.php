<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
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

    #[Override]
    protected function columnLength(): int
    {
        return Gstin::MAX_LENGTH;
    }
}
