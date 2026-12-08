<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Analytics goals list
 *
 * @phpstan-consistent-constructor
 */
readonly class AnalyticsGoalList
{
    use ArraySerializable;

    /**
     * AnalyticsGoalList constructor.
     *
     * @param int $total total number of goals that matched your query.
     * @param list<AnalyticsGoal> $goals list of goals.
     */
    public function __construct(
        public int $total,
        public array $goals
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'total' => 0,
            'goals' => [],
        ];

        return new static(
            total: $data['total'],
            goals: is_array($data['goals'])
                ? array_map(
                    static fn (mixed $item): mixed => static::hydrateTypedValue(AnalyticsGoal::class, $item),
                    $data['goals']
                )
                : $data['goals']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'total' => static::serializeValue($this->total),
            'goals' => static::serializeValue($this->goals)
        ];
    }
}
