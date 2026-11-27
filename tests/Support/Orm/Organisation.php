<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Tests\Support\Orm;

use Doctrine\ORM\Mapping as ORM;
use MSSTC4PHP\ValueObject\Organisations\BR\Cnpj;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\BrCnpjType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\MxLegalEntityRfcType;
use MSSTC4PHP\ValueObject\Organisations\MX\LegalEntityRfc;

#[ORM\Entity]
#[ORM\Table(name: 'organisation')]
class Organisation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    public function __construct(
        #[ORM\Column(type: BrCnpjType::NAME)]
        public Cnpj $cnpj,
        #[ORM\Column(type: MxLegalEntityRfcType::NAME, nullable: true)]
        public ?LegalEntityRfc $rfc = null,
    ) {
    }
}
