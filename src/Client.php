<?php

namespace EmgSystems\SURPASS;

use EmgSystems\SURPASS\Model\Tool;
use EmgSystems\SURPASS\Model\Legislation;
use EmgSystems\SURPASS\Request\CurlException;
use EmgSystems\SURPASS\Request\CurlInterface;
use Exception;
use JsonException;
use JsonMapper;
use JsonMapper_Exception;

/**
 * Client of the SURPASS public API
 *
 * @package emg-systems/surpass-api-client-php
 */
class Client
{
    protected CurlInterface $curl;

    /** @var JsonMapper Service used for mapping JSON responses to objects */
    protected JsonMapper $mapper;

    /** @var string HTTP protocol used for accessing the API endpoints */
    private string $protocol;

    /** @var string Base URL use for creating absolute endpoint URLs */
    private string $baseUrl;

    /**
     * API client constructor.
     *
     * @param CurlInterface $curl
     * @param string|null   $protocol
     * @param string|null   $baseUrl
     */
    public function __construct(CurlInterface $curl, ?string $protocol = null, ?string $baseUrl = null)
    {
        $config = json_decode(file_get_contents("config.json"));
        $this->protocol = $protocol ?? $config->API->protocol;
        $this->baseUrl = $baseUrl ?? $config->API->baseUrl;
        $this->curl = $curl;
        $this->initCurl();
    }

    /**
     * Checks whether the cURL extension is available.
     *
     * @return bool
     */
    public static function isAvailable(): bool
    {
        return extension_loaded('curl');
    }

    /**
     * Returns a filtered tool list based on the given filter criteria.
     *
     * @param string|null $requiredLevelOfExpertise  Level of expertise required to use the tool.
     * @param string|null $method                    Type of resource (e.g. 'tool', 'method', 'other').
     * @param string|null $stateOfAssessment         Filter on middle or late stage of assessment.
     * @param string|null $subscriptionType          Type of subscription
     * @param int         $take                      The amount of tools to retrieve.
     * @param int         $skip                      The amount of tools to skip from retrieval.
     * @param array       $sort                      A list of associative arrays containing 'field'
     *                                               and 'dir' keys to manage sorting.
     *
     * @return Tool[]
     *
     * @throws Exception
     */
    public function getTools(
        ?string $requiredLevelOfExpertise = null,
        ?string $method = null,
        ?string $stateOfAssessment = null,
        ?string $subscriptionType = null,
        int $take = 10,
        int $skip = 0,
        array $sort = [['field' => 'created', 'dir' => 'desc']]
    ): array {
        $filter = [
            'requiredLevelOfExpertise' => $requiredLevelOfExpertise,
            'method'                   => $method,
            'stateOfAssessment'        => $stateOfAssessment,
            'subscriptionType'         => $subscriptionType,
            'take'                     => $take,
            'skip'                     => $skip,
            'sort'                     => $sort
        ];
        $response = $this->execute('GET', 'ssrbd/home/search.json', $filter);
        return $this->getMapper()->mapArray($response, [], Tool::class);
    }

    /**
     * Returns one tool based on its identifier.
     *
     * @param int $ssrbdId
     *
     * @return Tool
     *
     * @throws Exception
     */
    public function getTool(int $ssrbdId): Tool
    {
        $response = $this->execute('GET', "assessments/inventory/{$ssrbdId}.json");
        return $this->getMapper()->map($response, new Tool());
    }

    /**
     * Returns a filtered list of legislation based on the given filter criteria.
     *
     * @param string|null $type            Type of legislation (e.g. 'directive', 'decision').
     * @param string|null $scope           Geographical scope
     * @param int|null    $statusToDateId  Filter on whether the legislation is ongoing, in review, etc.
     * @param int         $take            The amount of legislation to retrieve.
     * @param int         $skip            The amount of legislation to skip from retrieval.
     * @param array       $sort            A list of associative arrays containing 'field'
     *                                     and 'dir' keys to manage sorting.
     *
     * @return Legislation[]
     *
     * @throws Exception
     */
    public function getLegislations(
        ?string $type = null,
        ?string $scope = null,
        ?int $statusToDateId = null,
        int $take = 10,
        int $skip = 0,
        array $sort = [['field' => 'created', 'dir' => 'desc']]
    ): array {
        $filter = [
            'type'            => $type,
            'scope'           => $scope,
            'statusToDateId'  => $statusToDateId,
            'take'            => $take,
            'skip'            => $skip,
            'sort'            => $sort
        ];
        $response = $this->execute('GET', 'legislation/home/search.json', $filter);
        return $this->getMapper()->mapArray($response, [], Legislation::class);
    }

    /**
     * Returns one legislation based on its identifier.
     *
     * @param int $ssrbdId
     *
     * @return Legislation
     *
     * @throws Exception
     */
    public function getLegislation(int $ssrbdId): Legislation
    {
        $response = $this->execute('GET', "legislation/{$ssrbdId}.json");
        return $this->getMapper()->map($response, new Legislation());
    }

    /**
     * Translates relative URI to absolute URL
     *
     * @param $uri string Endpoint URI
     *
     * @return string Absolute URL
     */
    protected function getUrl(string $uri, ?array $filter): string
    {
        $url = "$this->protocol://$this->baseUrl/$uri";
        if (!empty($filter)) {
            $url .= '?' . http_build_query($filter);
        }
        return $url;
    }

    /**
     * Executes an HTTP request and returns the response as an array
     *
     * @param string     $httpMethod
     * @param string     $uri
     * @param array|null $filter
     *
     * @return object|object[]
     *
     * @throws CurlException
     * @throws JsonException
     * @throws Exception
     * @noinspection PhpMultipleClassDeclarationsInspection
     */
    protected function execute(string $httpMethod, string $uri, ?array $filter = null)
    {
        $this->curl->setOptions([
            CURLOPT_URL           => $this->getUrl($uri, $filter),
            CURLOPT_POST          => true,
            CURLOPT_CUSTOMREQUEST => strtoupper($httpMethod)
        ]);
        $this->curl->exec();
        $header = strtolower($this->curl->getHeader());
        if (strpos($header, '200 ok') === false) {
            if (strpos($header, '404 not found') !== false) {
                throw new Exception('Not found!', 404);
            } else {
                throw new Exception('Unknown error!', 500);
            }

        }
        $result = json_decode($this->curl->getBody());
        if (is_null($result)) {
            throw new JsonException('Invalid response returned!');
        }
        return $result;
    }

    /**
     * Initializes curl resource.
     */
    protected function initCurl()
    {
        $this->curl->init();
        $this->curl->setOptions([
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
        ]);
    }

    /**
     * @return JsonMapper
     */
    protected function getMapper(): JsonMapper
    {
        if (!isset($this->mapper) || !($this->mapper instanceof JsonMapper)) {
            $this->mapper = new JsonMapper();
        }
        return $this->mapper;
    }
}
