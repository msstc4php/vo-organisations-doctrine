<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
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
}
