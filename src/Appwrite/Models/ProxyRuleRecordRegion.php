<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * RuleRecordRegion
 *
 * @phpstan-consistent-constructor
 */
readonly class ProxyRuleRecordRegion
{
    use ArraySerializable;

    /**
     * ProxyRuleRecordRegion constructor.
     *
     * @param string $id region id.
     * @param string $name region name.
     * @param string $status what the region saw. possible values are "verified" when it found the expected value, "missing" when it found no record of the type, "mismatch" when it found records without the expected value, or "failed" when its lookup failed.
     * @param array $current values the region found for the record type, at most 10. empty when it found none.
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $status,
        public array $current
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'id' => "",
            'name' => "",
            'status' => "",
            'current' => [],
        ];

        return new static(
            id: $data['id'],
            name: $data['name'],
            status: $data['status'],
            current: $data['current']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => static::serializeValue($this->id),
            'name' => static::serializeValue($this->name),
            'status' => static::serializeValue($this->status),
            'current' => static::serializeValue($this->current)
        ];
    }
}
