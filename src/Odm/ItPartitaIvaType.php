<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\IT\PartitaIva;
use Override;

final class ItPartitaIvaType extends AbstractStringVoType
{
    public const string NAME = 'org_it_partita_iva';

    #[Override]
    protected function valueObjectClass(): string
    {
        return PartitaIva::class;
    }
}
