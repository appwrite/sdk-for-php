<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Sandbox
 *
 * @phpstan-consistent-constructor
 */
readonly class Sandbox
{
    use ArraySerializable;

    /**
     * Sandbox constructor.
     *
     * @param string $id sandbox id.
     * @param string $createdAt sandbox creation date in iso 8601 format.
     * @param string $updatedAt sandbox update date in iso 8601 format.
     * @param string $image image the sandbox runs.
     * @param string $specification cpu and memory size of the sandbox.
     * @param string $status sandbox status. possible values: creating, ready, failed, deleting.
     * @param string $url url the sandbox serves its own exec, files and processes api on, for direct access without going through appwrite. anyone holding it can run commands in the sandbox, so treat it as a secret. empty in lists, and until the sandbox is ready.
     * @param int $timeout maximum duration of one request to the sandbox url, in seconds. 0 means no limit.
     * @param int $idleTimeout seconds without traffic after which the sandbox is deleted.
     */
    public function __construct(
        public string $id,
        public string $createdAt,
        public string $updatedAt,
        public string $image,
        public string $specification,
        public string $status,
        public string $url,
        public int $timeout,
        public int $idleTimeout
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            '$id' => "",
            '$createdAt' => "",
            '$updatedAt' => "",
            'image' => "",
            'specification' => "",
            'status' => "",
            'url' => "",
            'timeout' => 0,
            'idleTimeout' => 0,
        ];

        return new static(
            id: $data['$id'],
            createdAt: $data['$createdAt'],
            updatedAt: $data['$updatedAt'],
            image: $data['image'],
            specification: $data['specification'],
            status: $data['status'],
            url: $data['url'],
            timeout: $data['timeout'],
            idleTimeout: $data['idleTimeout']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            '$id' => static::serializeValue($this->id),
            '$createdAt' => static::serializeValue($this->createdAt),
            '$updatedAt' => static::serializeValue($this->updatedAt),
            'image' => static::serializeValue($this->image),
            'specification' => static::serializeValue($this->specification),
            'status' => static::serializeValue($this->status),
            'url' => static::serializeValue($this->url),
            'timeout' => static::serializeValue($this->timeout),
            'idleTimeout' => static::serializeValue($this->idleTimeout)
        ];
    }
}
