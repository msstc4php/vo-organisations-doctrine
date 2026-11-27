<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrn;
use Override;

final class RuOgrnType extends AbstractStringVoType
{
    public const string NAME = 'org_ru_ogrn';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Ogrn::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return Ogrn::MAX_LENGTH;
    }
}
