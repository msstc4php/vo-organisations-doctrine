<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\MX\LegalEntityRfc;
use Override;

final class MxLegalEntityRfcType extends AbstractStringVoType
{
    public const string NAME = 'org_mx_legal_entity_rfc';

    #[Override]
    protected function valueObjectClass(): string
    {
        return LegalEntityRfc::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return LegalEntityRfc::MAX_LENGTH;
    }
}
