<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\RU\LegalEntityInn;
use Override;

final class RuLegalEntityInnType extends AbstractStringVoType
{
    public const string NAME = 'org_ru_legal_entity_inn';

    #[Override]
    protected function valueObjectClass(): string
    {
        return LegalEntityInn::class;
    }
}
