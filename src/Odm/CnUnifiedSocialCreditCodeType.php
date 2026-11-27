<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\CN\UnifiedSocialCreditCode;
use Override;

final class CnUnifiedSocialCreditCodeType extends AbstractStringVoType
{
    public const string NAME = 'org_cn_unified_social_credit_code';

    #[Override]
    protected function valueObjectClass(): string
    {
        return UnifiedSocialCreditCode::class;
    }
}
