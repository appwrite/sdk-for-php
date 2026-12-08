<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * PoolerConfig
 *
 * @phpstan-consistent-constructor
 */
readonly class DedicatedDatabasePooler
{
    use ArraySerializable;

    /**
     * DedicatedDatabasePooler constructor.
     *
     * @param bool $enabled whether connection pooling is enabled.
     * @param string $mode connection pool mode. possible values: transaction (releases connections back to pool after each transaction), session (holds connections for the entire client session).
     * @param int $maxConnections client-connection ceiling the pooler accepts. enforced on mysql and mariadb; on postgresql the pooler has no client cap, so this reports the database's advertised networkmaxconnections and cannot be set here.
     * @param int $defaultPoolSize default pool size per user.
     * @param int $port pooler listening port.
     * @param bool $readWriteSplitting whether selects are routed to ha replicas while writes and locked reads stay on the primary. active only when ha is enabled.
     */
    public function __construct(
        public bool $enabled,
        public string $mode,
        public int $maxConnections,
        public int $defaultPoolSize,
        public int $port,
        public bool $readWriteSplitting
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'enabled' => false,
            'mode' => "transaction",
            'maxConnections' => 100,
            'defaultPoolSize' => 20,
            'port' => 6432,
            'readWriteSplitting' => false,
        ];

        return new static(
            enabled: $data['enabled'],
            mode: $data['mode'],
            maxConnections: $data['maxConnections'],
            defaultPoolSize: $data['defaultPoolSize'],
            port: $data['port'],
            readWriteSplitting: $data['readWriteSplitting']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'enabled' => static::serializeValue($this->enabled),
            'mode' => static::serializeValue($this->mode),
            'maxConnections' => static::serializeValue($this->maxConnections),
            'defaultPoolSize' => static::serializeValue($this->defaultPoolSize),
            'port' => static::serializeValue($this->port),
            'readWriteSplitting' => static::serializeValue($this->readWriteSplitting)
        ];
    }
}
