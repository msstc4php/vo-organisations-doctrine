<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\BR\Cnpj;
use Override;

final class BrCnpjType extends AbstractStringVoType
{
    public const string NAME = 'org_br_cnpj';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Cnpj::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return Cnpj::MAX_LENGTH;
    }
}
