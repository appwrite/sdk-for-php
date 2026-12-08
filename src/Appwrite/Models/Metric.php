<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Metric
 *
 * @phpstan-consistent-constructor
 */
readonly class Metric
{
    use ArraySerializable;

    /**
     * Metric constructor.
     *
     * @param int $value the value of this metric at the timestamp.
     * @param string $date the date at which this metric was aggregated in iso 8601 format.
     */
    public function __construct(
        public int $value,
        public string $date
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'value' => -1,
            'date' => "",
        ];

        return new static(
            value: $data['value'],
            date: $data['date']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'value' => static::serializeValue($this->value),
            'date' => static::serializeValue($this->date)
        ];
    }
}
