<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Organisations\Doctrine\Tests\Integration;

use Doctrine\ODM\MongoDB\Configuration;
use Doctrine\ODM\MongoDB\DocumentManager;
use Doctrine\ODM\MongoDB\Mapping\Driver\AttributeDriver;
use MongoDB\Client;
use MongoDB\Driver\Exception\Exception as MongoException;
use MSSTC4PHP\ValueObject\Organisations\BR\Cnpj;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\BrCnpjType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\MxLegalEntityRfcType;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Odm\TypeRegistrar;
use MSSTC4PHP\ValueObject\Organisations\Doctrine\Tests\Support\Odm\Organisation;
use MSSTC4PHP\ValueObject\Organisations\MX\LegalEntityRfc;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(BrCnpjType::class)]
#[CoversClass(MxLegalEntityRfcType::class)]
#[CoversClass(TypeRegistrar::class)]
final class OdmRoundTripTest extends TestCase
{
    private const string DATABASE = 'vo_organisations_doctrine_test';

    private DocumentManager $documentManager;

    private Client $client;

    private bool $connected = false;

    #[Override]
    protected function setUp(): void
    {
        $uri = \getenv('MONGODB_URI');
        $server = $uri !== false && $uri !== '' ? $uri : 'mongodb://127.0.0.1:27017';
        $this->client = new Client($server, ['serverSelectionTimeoutMS' => 1000]);

        try {
            $this->client->selectDatabase('admin')->command(['ping' => 1]);
        } catch (MongoException) {
            self::markTestSkipped('MongoDB is not reachable; set MONGODB_URI to run the ODM integration test.');
        }

        $this->connected = true;
        TypeRegistrar::registerAll();
        $this->client->dropDatabase(self::DATABASE);

        $config = new Configuration();
        $config->setDefaultDB(self::DATABASE);
        $config->setMetadataDriverImpl(new AttributeDriver([__DIR__ . '/../Support/Odm']));
        $config->setProxyDir(\sys_get_temp_dir() . '/org-proxies');
        $config->setProxyNamespace('OrgProxies');
        $config->setHydratorDir(\sys_get_temp_dir() . '/org-hydrators');
        $config->setHydratorNamespace('OrgHydrators');
        $config->setAutoGenerateProxyClasses(Configuration::AUTOGENERATE_EVAL);
        $config->setAutoGenerateHydratorClasses(Configuration::AUTOGENERATE_EVAL);

        $this->documentManager = DocumentManager::create($this->client, $config);
    }

    #[Override]
    protected function tearDown(): void
    {
        if ($this->connected) {
            $this->client->dropDatabase(self::DATABASE);
        }
    }

    public function testACnpjGivenLowercaseWithPunctuationIsStoredCanonically(): void
    {
        $this->documentManager->persist(new Organisation(Cnpj::from('12.abc.345/01de-35')));
        $this->documentManager->flush();
        $this->documentManager->clear();

        $raw = $this->client->selectCollection(self::DATABASE, 'organisation')->findOne([], ['typeMap' => ['root' => 'array', 'document' => 'array']]);
        $organisation = $this->documentManager->getRepository(Organisation::class)->findOneBy([]);

        self::assertIsArray($raw);
        self::assertSame('12ABC34501DE35', $raw['cnpj']);
        self::assertInstanceOf(Organisation::class, $organisation);
        self::assertSame('12ABC34501DE35', (string) $organisation->cnpj);
        self::assertNull($organisation->rfc);
    }

    public function testARfcWithAnEnyeSurvivesAFlushAndReload(): void
    {
        $rfc = LegalEntityRfc::from('ÑAB010101AB1');
        $this->documentManager->persist(new Organisation(Cnpj::from('11222333000181'), $rfc));
        $this->documentManager->flush();
        $this->documentManager->clear();

        $raw = $this->client->selectCollection(self::DATABASE, 'organisation')->findOne([], ['typeMap' => ['root' => 'array', 'document' => 'array']]);
        $organisation = $this->documentManager->getRepository(Organisation::class)->findOneBy([]);

        self::assertIsArray($raw);
        self::assertSame('ÑAB010101AB1', $raw['rfc']);
        self::assertInstanceOf(Organisation::class, $organisation);
        self::assertNotNull($organisation->rfc);
        self::assertTrue($rfc->equals($organisation->rfc));
    }
}
