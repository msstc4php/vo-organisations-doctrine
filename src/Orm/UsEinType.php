<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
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

    #[Override]
    protected function columnLength(): int
    {
        return Ein::MAX_LENGTH;
    }
}
