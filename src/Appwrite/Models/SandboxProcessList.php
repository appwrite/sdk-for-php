<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Sandbox processes list
 *
 * @phpstan-consistent-constructor
 */
readonly class SandboxProcessList
{
    use ArraySerializable;

    /**
     * SandboxProcessList constructor.
     *
     * @param int $total total number of processes that matched your query.
     * @param list<SandboxProcess> $processes list of processes.
     */
    public function __construct(
        public int $total,
        public array $processes
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'total' => 0,
            'processes' => [],
        ];

        return new static(
            total: $data['total'],
            processes: is_array($data['processes'])
                ? array_map(
                    static fn (mixed $item): mixed => static::hydrateTypedValue(SandboxProcess::class, $item),
                    $data['processes']
                )
                : $data['processes']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'total' => static::serializeValue($this->total),
            'processes' => static::serializeValue($this->processes)
        ];
    }
}
