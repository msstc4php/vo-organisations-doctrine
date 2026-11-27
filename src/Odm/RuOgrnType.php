<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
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
}
