<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\CH\Uid;
use Override;

final class ChUidType extends AbstractStringVoType
{
    public const string NAME = 'org_ch_uid';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Uid::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return Uid::MAX_LENGTH;
    }
}
