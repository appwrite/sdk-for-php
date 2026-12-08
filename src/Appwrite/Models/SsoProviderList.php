<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * SSO providers list
 *
 * @phpstan-consistent-constructor
 */
readonly class SsoProviderList
{
    use ArraySerializable;

    /**
     * SsoProviderList constructor.
     *
     * @param int $total total number of providers that matched your query.
     * @param list<SsoProvider> $providers list of providers.
     */
    public function __construct(
        public int $total,
        public array $providers
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'total' => 0,
            'providers' => [],
        ];

        return new static(
            total: $data['total'],
            providers: is_array($data['providers'])
                ? array_map(
                    static fn (mixed $item): mixed => static::hydrateTypedValue(SsoProvider::class, $item),
                    $data['providers']
                )
                : $data['providers']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'total' => static::serializeValue($this->total),
            'providers' => static::serializeValue($this->providers)
        ];
    }
}
