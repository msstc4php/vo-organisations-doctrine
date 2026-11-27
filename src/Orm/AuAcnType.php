<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\AU\Acn;
use Override;

final class AuAcnType extends AbstractStringVoType
{
    public const string NAME = 'org_au_acn';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Acn::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return Acn::MAX_LENGTH;
    }
}
