<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\RU\Ogrnip;
use Override;

final class RuOgrnipType extends AbstractStringVoType
{
    public const string NAME = 'org_ru_ogrnip';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Ogrnip::class;
    }
}
