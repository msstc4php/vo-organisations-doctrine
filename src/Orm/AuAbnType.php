<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\AU\Abn;
use Override;

final class AuAbnType extends AbstractStringVoType
{
    public const string NAME = 'org_au_abn';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Abn::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return Abn::MAX_LENGTH;
    }
}
