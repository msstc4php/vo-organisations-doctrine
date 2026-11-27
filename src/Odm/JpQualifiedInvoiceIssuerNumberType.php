<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Organisations\JP\QualifiedInvoiceIssuerNumber;
use Override;

final class JpQualifiedInvoiceIssuerNumberType extends AbstractStringVoType
{
    public const string NAME = 'org_jp_qualified_invoice_issuer_number';

    #[Override]
    protected function valueObjectClass(): string
    {
        return QualifiedInvoiceIssuerNumber::class;
    }
}
