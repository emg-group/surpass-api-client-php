<?php
declare(strict_types=1);

namespace EmgSystems\SURPASS\test;

use DateTime;
use EmgSystems\SURPASS\Client;
use EmgSystems\SURPASS\Model\Tool;
use EmgSystems\SURPASS\Model\Legislation;
use EmgSystems\SURPASS\Request\CurlException;
use EmgSystems\SURPASS\Request\CurlInterface;
use Exception;
use JsonException;
use JsonMapper_Exception;
use PHPUnit\Framework\MockObject\Builder\InvocationMocker;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Unit test for the API client
 *
 * @package emg-systems/surpass-api-client-php
 * @covers  \EmgSystems\SURPASS\Client
 * @uses \EmgSystems\SURPASS\Model\Tool
 */
final class ClientTest extends TestCase
{
    protected Client $client;


    protected CurlInterface $curlMock;

    protected array $tools;
    protected array $legislations;

    /**
     * Setting up test resources
     */
    public function setUp(): void
    {
        $this->curlMock = $this->getMockForAbstractClass(CurlInterface::class);
    }

    public function testInstantiation()
    {
        $this->curlMock->expects(self::once())->method('init');
        $this->curlMock->expects(self::once())->method('setOptions')
            ->with($this->equalTo([
                CURLOPT_HTTPHEADER      => [
                    'Accept: application/json'
                ],
                CURLOPT_RETURNTRANSFER  => true,
                CURLOPT_AUTOREFERER     => true,
                CURLOPT_FOLLOWLOCATION  => false,
                CURLOPT_MAXREDIRS       => 20,
                CURLOPT_HEADER          => true,
                CURLOPT_PROTOCOLS       => CURLPROTO_HTTP | CURLPROTO_HTTPS,
                CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
                CURLOPT_USERAGENT       => 'SURPASS API Client (Curl)',
                CURLOPT_CONNECTTIMEOUT  => 30,
                CURLOPT_TIMEOUT         => 30
            ]));
        $this->setUpClient();
        $this->assertInstanceOf(Client::class, $this->client);
    }

    public function testIsAvailableTrue()
    {
        $this->assertTrue(Client::isAvailable());
    }

    /**
     * @throws Exception
     */
    public function testGetToolsAllDefault()
    {
        $this->setUpTools();
        $filter = [
            'take'           => 10,
            'skip'           => 0,
            'sort'           => [
                [
                    'field' => 'name',
                    'dir'   => 'desc'
                ]
            ]
        ];
        $client = $this->getMockBuilder(Client::class)->disableOriginalConstructor()->onlyMethods(['execute'])->getMock();
        $this->setUpExecute($client, 'expert/find.json', $filter)->willReturn($this->experts);
        $result = $client->getExperts();

        $this->assertIsArray($result);
        $this->assertContainsOnlyInstancesOf(Expert::class, $result);
        $this->assertEquals(21, $result[0]->expertId);
        $this->assertIsString($result[0]->name);
        $this->assertIsString($result[0]->shortProfile);
        $this->assertNull($result[0]->country);
        $this->assertEquals('Hungary', $result[2]->country);

        $this->assertNull($result[0]->profession);
        $this->assertContainsOnlyInstancesOf(Profession::class, $result[1]->profession);
        $this->assertCount(5, $result[1]->profession);
        $this->assertNotEmpty($result[1]->profession[0]->code);
        $this->assertNotEmpty($result[1]->profession[0]->name);
        $this->assertIsString($result[1]->profession[0]->code);
        $this->assertIsString($result[1]->profession[0]->name);

        $this->assertNull($result[0]->expertise);
        $this->assertContainsOnlyInstancesOf(Expertise::class, $result[1]->expertise);
        $this->assertCount(1, $result[1]->expertise);
        $this->assertNotEmpty($result[1]->expertise[0]->code);
        $this->assertNotEmpty($result[1]->expertise[0]->name);
        $this->assertNotEmpty($result[1]->expertise[0]->dimension);
        $this->assertNotEmpty($result[1]->expertise[0]->score);
        $this->assertIsString($result[1]->expertise[0]->code);
        $this->assertIsString($result[1]->expertise[0]->name);
        $this->assertIsString($result[1]->expertise[0]->dimension);
        $this->assertIsInt($result[1]->expertise[0]->score);

        $this->assertInstanceOf(DateTime::class, $result[0]->created);
        $this->assertIsString($result[0]->alpha3);
    }

    /**
     * @return Client
     */
    protected function setUpClient(): Client
    {
        $this->client = new Client($this->curlMock, 'https', 'surpass.geonardo.com');
        return $this->client;
    }

    /**
     * @param Client|MockObject $clientMock
     * @param string            $expectedUri
     * @param array|null        $params
     *
     * @return InvocationMocker
     */
    protected function setUpExecute(Client $clientMock, string $expectedUri, ?array $params = null): InvocationMocker
    {
        return $clientMock->expects(self::once())->method('execute')->with('GET', $expectedUri, $params);
    }

    /**
     * @return array
     */
    protected function setUpTools(): array
    {
        $this->tools = json_decode('[
        ]');

        return $this->tools;
    }
}
