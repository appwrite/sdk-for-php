<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * RuntimeLog
 *
 * @phpstan-consistent-constructor
 */
readonly class RuntimeLog
{
    use ArraySerializable;

    /**
     * RuntimeLog constructor.
     *
     * @param string $id log id.
     * @param string $resourceType resource type: functions, sites or databases.
     * @param string $resourceId resource id.
     * @param string $resourceInternalId resource internal id.
     * @param string $deploymentId deployment id. empty for databases, which have no deployments.
     * @param string $region region the runtime ran in when it wrote the log.
     * @param string $timestamp log timestamp.
     * @param string $stream log stream.
     * @param string $message log message.
     */
    public function __construct(
        public string $id,
        public string $resourceType,
        public string $resourceId,
        public string $resourceInternalId,
        public string $deploymentId,
        public string $region,
        public string $timestamp,
        public string $stream,
        public string $message
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            '$id' => "",
            'resourceType' => "",
            'resourceId' => "",
            'resourceInternalId' => "",
            'deploymentId' => "",
            'region' => "",
            'timestamp' => "",
            'stream' => "",
            'message' => "",
        ];

        return new static(
            id: $data['$id'],
            resourceType: $data['resourceType'],
            resourceId: $data['resourceId'],
            resourceInternalId: $data['resourceInternalId'],
            deploymentId: $data['deploymentId'],
            region: $data['region'],
            timestamp: $data['timestamp'],
            stream: $data['stream'],
            message: $data['message']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            '$id' => static::serializeValue($this->id),
            'resourceType' => static::serializeValue($this->resourceType),
            'resourceId' => static::serializeValue($this->resourceId),
            'resourceInternalId' => static::serializeValue($this->resourceInternalId),
            'deploymentId' => static::serializeValue($this->deploymentId),
            'region' => static::serializeValue($this->region),
            'timestamp' => static::serializeValue($this->timestamp),
            'stream' => static::serializeValue($this->stream),
            'message' => static::serializeValue($this->message)
        ];
    }
}
