<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * SSO domains list
 *
 * @phpstan-consistent-constructor
 */
readonly class SsoDomainList
{
    use ArraySerializable;

    /**
     * SsoDomainList constructor.
     *
     * @param int $total total number of domains that matched your query.
     * @param list<SsoDomain> $domains list of domains.
     */
    public function __construct(
        public int $total,
        public array $domains
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'total' => 0,
            'domains' => [],
        ];

        return new static(
            total: $data['total'],
            domains: is_array($data['domains'])
                ? array_map(
                    static fn (mixed $item): mixed => static::hydrateTypedValue(SsoDomain::class, $item),
                    $data['domains']
                )
                : $data['domains']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'total' => static::serializeValue($this->total),
            'domains' => static::serializeValue($this->domains)
        ];
    }
}
