<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * RuleRecord
 *
 * @phpstan-consistent-constructor
 */
readonly class ProxyRuleRecord
{
    use ArraySerializable;

    /**
     * ProxyRuleRecord constructor.
     *
     * @param string $id record check id.
     * @param string $createdAt record check creation date in iso 8601 format. the date the record type was first checked for the rule.
     * @param string $updatedAt record check update date in iso 8601 format. the date dns was last checked for this record.
     * @param string $type dns record type. possible values are "cname", "a", "aaaa", "caa", or "txt". a txt record is the domain's ownership proof: it lives at `_appwrite.<name>` and holds the id of the project the domain belongs to.
     * @param string $name hostname the record was looked up for. a caa record that blocks the certificate names the parent it was found on. a txt record names the domain, and is looked up at `_appwrite.<name>`.
     * @param string $expected value the record is expected to have.
     * @param array $current values dns returned for the record type when last checked, at most 10. empty when none were found.
     * @param string $status check status. possible values are "verified" when the expected value was found, "missing" when no record of the type exists yet, "mismatch" when records exist but none has the expected value, "misplaced" when no record exists but one was found at the domain followed by its zone, as dns providers do when the full domain is entered as the host, or "failed" when the lookup itself failed.
     * @param string $message why the check did not pass. empty when verified.
     * @param bool $required whether the record must be verified on its own. records that are not required are alternatives: the domain passes when any one of them is verified.
     * @param list<ProxyRuleRecordRegion>|null $regions what each region saw, when the record was checked from several. a record some regions see and others do not yet is still propagating. empty when it was checked from one region only.
     */
    public function __construct(
        public string $id,
        public string $createdAt,
        public string $updatedAt,
        public string $type,
        public string $name,
        public string $expected,
        public array $current,
        public string $status,
        public string $message,
        public bool $required,
        public ?array $regions = null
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
            'type' => "",
            'name' => "",
            'expected' => "",
            'current' => [],
            'status' => "",
            'message' => "",
            'required' => false,
        ];

        return new static(
            id: $data['$id'],
            createdAt: $data['$createdAt'],
            updatedAt: $data['$updatedAt'],
            type: $data['type'],
            name: $data['name'],
            expected: $data['expected'],
            current: $data['current'],
            status: $data['status'],
            message: $data['message'],
            required: $data['required'],
            regions: array_key_exists('regions', $data)
                ? (
                    is_array($data['regions'])
                        ? array_map(
                            static fn (mixed $item): mixed => static::hydrateTypedValue(ProxyRuleRecordRegion::class, $item),
                            $data['regions']
                        )
                        : $data['regions']
                )
                : null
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
            'type' => static::serializeValue($this->type),
            'name' => static::serializeValue($this->name),
            'expected' => static::serializeValue($this->expected),
            'current' => static::serializeValue($this->current),
            'regions' => static::serializeValue($this->regions),
            'status' => static::serializeValue($this->status),
            'message' => static::serializeValue($this->message),
            'required' => static::serializeValue($this->required)
        ];
    }
}
