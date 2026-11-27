<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\US\Ein;
use Override;

final class UsEinType extends AbstractStringVoType
{
    public const string NAME = 'org_us_ein';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Ein::class;
    }
}
