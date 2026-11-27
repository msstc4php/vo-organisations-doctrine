<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\RU\Kpp;
use Override;

final class RuKppType extends AbstractStringVoType
{
    public const string NAME = 'org_ru_kpp';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Kpp::class;
    }
}
