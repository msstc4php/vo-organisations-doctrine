<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\FR\Siren;
use Override;

final class FrSirenType extends AbstractStringVoType
{
    public const string NAME = 'org_fr_siren';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Siren::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return Siren::MAX_LENGTH;
    }
}
