<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\FR\Siret;
use Override;

final class FrSiretType extends AbstractStringVoType
{
    public const string NAME = 'org_fr_siret';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Siret::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return Siret::MAX_LENGTH;
    }
}
