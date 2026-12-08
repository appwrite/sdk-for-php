<?php

declare(strict_types=1);

namespace Appwrite\Models;

use Appwrite\Enums\AIRegion;

/**
 * Policy AI Data
 *
 * @phpstan-consistent-constructor
 */
readonly class PolicyAiData
{
    use ArraySerializable;

    /**
     * PolicyAiData constructor.
     *
     * @param string $id policy id.
     * @param bool $retention whether models that may keep the data may be used.
     * @param list<AIRegion> $regions regions models must run in. empty when any region is allowed.
     * @param bool $training whether models that may train on the data may be used.
     */
    public function __construct(
        public string $id,
        public bool $retention,
        public array $regions,
        public bool $training
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            '$id' => "",
            'retention' => true,
            'regions' => [],
            'training' => true,
        ];

        return new static(
            id: $data['$id'],
            retention: $data['retention'],
            regions: is_array($data['regions'])
                ? array_map(
                    static fn (mixed $item): mixed => static::hydrateTypedValue(AIRegion::class, $item),
                    $data['regions']
                )
                : [static::hydrateTypedValue(AIRegion::class, $data['regions'])],
            training: $data['training']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            '$id' => static::serializeValue($this->id),
            'retention' => static::serializeValue($this->retention),
            'regions' => static::serializeValue($this->regions),
            'training' => static::serializeValue($this->training)
        ];
    }
}
