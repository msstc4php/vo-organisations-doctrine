<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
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

    #[Override]
    protected function columnLength(): int
    {
        return Nip::MAX_LENGTH;
    }
}
