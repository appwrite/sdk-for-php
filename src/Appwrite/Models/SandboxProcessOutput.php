<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Sandbox process output
 *
 * @phpstan-consistent-constructor
 */
readonly class SandboxProcessOutput
{
    use ArraySerializable;

    /**
     * SandboxProcessOutput constructor.
     *
     * @param string $data output written since `offset`, stdout and stderr in the order written. for a terminal, the raw screen output including escape sequences.
     * @param int $offset byte offset `data` starts at. later than the offset asked for when that output is no longer kept: a sandbox keeps the last 1 mib of each process's output.
     * @param int $nextOffset byte offset to read from next.
     * @param bool $running whether the process is still running. once false and `data` is empty, all output has been read.
     * @param int|null $exitCode exit code once the process has exited. null while it runs.
     */
    public function __construct(
        public string $data,
        public int $offset,
        public int $nextOffset,
        public bool $running,
        public ?int $exitCode = null
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'data' => "",
            'offset' => 0,
            'nextOffset' => 0,
            'running' => false,
        ];

        return new static(
            data: $data['data'],
            offset: $data['offset'],
            nextOffset: $data['nextOffset'],
            running: $data['running'],
            exitCode: $data['exitCode'] ?? null
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'data' => static::serializeValue($this->data),
            'offset' => static::serializeValue($this->offset),
            'nextOffset' => static::serializeValue($this->nextOffset),
            'running' => static::serializeValue($this->running),
            'exitCode' => static::serializeValue($this->exitCode)
        ];
    }
}
