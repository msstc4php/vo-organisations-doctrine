<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\PL\Nip;
use Override;

final class PlNipType extends AbstractStringVoType
{
    public const string NAME = 'org_pl_nip';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Nip::class;
    }
}
