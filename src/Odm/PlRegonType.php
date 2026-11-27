<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\PL\Regon;
use Override;

final class PlRegonType extends AbstractStringVoType
{
    public const string NAME = 'org_pl_regon';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Regon::class;
    }
}
