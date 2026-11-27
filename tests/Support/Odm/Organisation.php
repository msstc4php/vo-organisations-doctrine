<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Tests\Support\Odm;

use Doctrine\ODM\MongoDB\Mapping\Annotations as ODM;
use MSSTC4PHP\ValueObject\Organisations\BR\Cnpj;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\BrCnpjType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\MxLegalEntityRfcType;
use MSSTC4PHP\ValueObject\Organisations\MX\LegalEntityRfc;

#[ODM\Document(collection: 'organisation')]
class Organisation
{
    #[ODM\Id]
    public ?string $id = null;

    public function __construct(
        #[ODM\Field(type: BrCnpjType::NAME)]
        public Cnpj $cnpj,
        #[ODM\Field(type: MxLegalEntityRfcType::NAME, nullable: true)]
        public ?LegalEntityRfc $rfc = null,
    ) {
    }
}
