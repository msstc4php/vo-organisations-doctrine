<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Tests\Integration;

use Composer\InstalledVersions;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\Configuration;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping\Driver\AttributeDriver;
use Doctrine\ORM\Tools\SchemaTool;
use MSSTC4PHP\ValueObject\Organisations\BR\Cnpj;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\BrCnpjType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\MxLegalEntityRfcType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Orm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Tests\Support\Orm\Organisation;
use MSSTC4PHP\ValueObject\Organisations\MX\LegalEntityRfc;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(BrCnpjType::class)]
#[CoversClass(MxLegalEntityRfcType::class)]
#[CoversClass(TypeRegistrar::class)]
final class OrmRoundTripTest extends TestCase
{
    private Connection $connection;

    private EntityManager $entityManager;

    #[Override]
    protected function setUp(): void
    {
        TypeRegistrar::registerAll();

        $this->connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
        $config = new Configuration();
        $config->setMetadataDriverImpl(new AttributeDriver([__DIR__ . '/../Support/Orm']));
        $config->setProxyDir(\sys_get_temp_dir() . '/org-proxies');
        $config->setProxyNamespace('OrgProxies');
        // ORM 3.3 (the lowest supported) has no native lazy objects and falls back to its own proxies.
        if (\version_compare(InstalledVersions::getVersion('doctrine/orm') ?? '0', '3.4.0', '>=')) {
            $config->enableNativeLazyObjects(true);
        }

        $this->entityManager = new EntityManager($this->connection, $config);
        new SchemaTool($this->entityManager)->createSchema([$this->entityManager->getClassMetadata(Organisation::class)]);
    }

    public function testSchemaDeclaresTheColumnLengthsOfTheClasses(): void
    {
        $sql = \implode("\n", new SchemaTool($this->entityManager)->getCreateSchemaSql(
            [$this->entityManager->getClassMetadata(Organisation::class)],
        ));

        self::assertStringContainsString('cnpj VARCHAR(14) NOT NULL', $sql);
        self::assertStringContainsString('rfc VARCHAR(12) DEFAULT NULL', $sql);
    }

    public function testACnpjGivenLowercaseWithPunctuationIsStoredCanonically(): void
    {
        $this->entityManager->persist(new Organisation(Cnpj::from('12.abc.345/01de-35')));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $stored = $this->connection->fetchOne('SELECT cnpj FROM organisation');
        $organisation = $this->entityManager->getRepository(Organisation::class)->findOneBy([]);

        self::assertSame('12ABC34501DE35', $stored);
        self::assertInstanceOf(Organisation::class, $organisation);
        self::assertSame('12ABC34501DE35', (string) $organisation->cnpj);
        self::assertSame('12.ABC.345/01DE-35', $organisation->cnpj->formatted());
        self::assertNull($organisation->rfc);
    }

    public function testARfcWithAnEnyeSurvivesAFlushAndReload(): void
    {
        $rfc = LegalEntityRfc::from('ÑAB010101AB1');
        $this->entityManager->persist(new Organisation(Cnpj::from('11222333000181'), $rfc));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $organisation = $this->entityManager->getRepository(Organisation::class)->findOneBy([]);

        self::assertSame('ÑAB010101AB1', $this->connection->fetchOne('SELECT rfc FROM organisation'));
        self::assertInstanceOf(Organisation::class, $organisation);
        self::assertNotNull($organisation->rfc);
        self::assertTrue($rfc->equals($organisation->rfc));
    }
}
