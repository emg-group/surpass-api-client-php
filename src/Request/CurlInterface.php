<?php

namespace EmgSystems\SURPASS\Request;

/**
 * Curl interface
 */
interface CurlInterface
{
    /**
     * Indicates whether the cURL extension is available.
     * @return bool
     */
    public static function isAvailable(): bool;

    /**
     * Initialises the cURL resource.
     * @param string|null $url
     */
    public function init(string $url = null): void;

    /**
     * Sets a cURL option as a key/value pair.
     * @param int    $option
     * @param string $value   The option value. Provide '' or '1' for boolean values.
     * @return bool
     */
    public function setOption(int $option, string $value): bool;

    /**
     * Sets multiple cURL options as an array.
     * @param array $options
     * @return bool
     */
    public function setOptions(array $options): bool;

    /**
     * Executes the cURL request.
     * @return void
     * @throws CurlException
     */
    public function exec(): void;

    /**
     * Gets the error number of the last cURL operation.
     * @return int
     */
    public function errorNumber(): int;

    /**
     * Gets the error message of the last cURL operation.
     * @return string
     */
    public function errorMessage(): string;

    /**
     * Retrieves information about the last transfer.
     * @param int $option
     * @return string|null
     */
    public function getInfo(int $option): ?string;

    /**
     * Retrieves all available information about the last transfer.
     * @return array
     */
    public function getAllInfo(): array;

    /**
     * Retrieves the raw response header.
     * @return string|null
     */
    public function getHeader(): ?string;

    /**
     * Retrieves the raw response body.
     * @return string|null
     */
    public function getBody(): ?string;

    /**
     * Frees up the curl resource.
     */
    public function close(): void;
}
