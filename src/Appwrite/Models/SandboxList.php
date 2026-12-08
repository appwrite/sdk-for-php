<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Sandboxes list
 *
 * @phpstan-consistent-constructor
 */
readonly class SandboxList
{
    use ArraySerializable;

    /**
     * SandboxList constructor.
     *
     * @param int $total total number of sandboxes that matched your query.
     * @param list<Sandbox> $sandboxes list of sandboxes.
     */
    public function __construct(
        public int $total,
        public array $sandboxes
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'total' => 0,
            'sandboxes' => [],
        ];

        return new static(
            total: $data['total'],
            sandboxes: is_array($data['sandboxes'])
                ? array_map(
                    static fn (mixed $item): mixed => static::hydrateTypedValue(Sandbox::class, $item),
                    $data['sandboxes']
                )
                : $data['sandboxes']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'total' => static::serializeValue($this->total),
            'sandboxes' => static::serializeValue($this->sandboxes)
        ];
    }
}
