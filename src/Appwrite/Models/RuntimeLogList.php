<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Runtime log list
 *
 * @phpstan-consistent-constructor
 */
readonly class RuntimeLogList
{
    use ArraySerializable;

    /**
     * RuntimeLogList constructor.
     *
     * @param int $total total number of logs that matched your query.
     * @param list<RuntimeLog> $logs list of logs.
     */
    public function __construct(
        public int $total,
        public array $logs
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'total' => 0,
            'logs' => [],
        ];

        return new static(
            total: $data['total'],
            logs: is_array($data['logs'])
                ? array_map(
                    static fn (mixed $item): mixed => static::hydrateTypedValue(RuntimeLog::class, $item),
                    $data['logs']
                )
                : $data['logs']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'total' => static::serializeValue($this->total),
            'logs' => static::serializeValue($this->logs)
        ];
    }
}
