<?php

declare(strict_types=1);

namespace Appwrite\Models;

use Appwrite\Enums\SsoDomainStatus;

/**
 * SSODomain
 *
 * @phpstan-consistent-constructor
 */
readonly class SsoDomain
{
    use ArraySerializable;

    /**
     * SsoDomain constructor.
     *
     * @param string $id domain id.
     * @param string $createdAt domain creation time in iso 8601 format.
     * @param string $updatedAt domain update time in iso 8601 format.
     * @param string $teamId id of the team that claimed the domain.
     * @param string $domain domain, for example `example.com`.
     * @param SsoDomainStatus $status whether the txt record proved the team owns the domain: `unverified` or `verified`.
     * @param string $recordName name of the txt record that proves ownership of the domain.
     * @param string $recordValue value of the txt record that proves ownership of the domain.
     */
    public function __construct(
        public string $id,
        public string $createdAt,
        public string $updatedAt,
        public string $teamId,
        public string $domain,
        public SsoDomainStatus $status,
        public string $recordName,
        public string $recordValue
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
            'teamId' => "",
            'domain' => "",
            'status' => "unverified",
            'recordName' => "",
            'recordValue' => "",
        ];

        return new static(
            id: $data['$id'],
            createdAt: $data['$createdAt'],
            updatedAt: $data['$updatedAt'],
            teamId: $data['teamId'],
            domain: $data['domain'],
            status: static::hydrateTypedValue(SsoDomainStatus::class, $data['status']),
            recordName: $data['recordName'],
            recordValue: $data['recordValue']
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
            'teamId' => static::serializeValue($this->teamId),
            'domain' => static::serializeValue($this->domain),
            'status' => static::serializeValue($this->status),
            'recordName' => static::serializeValue($this->recordName),
            'recordValue' => static::serializeValue($this->recordValue)
        ];
    }
}
