<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Sandbox process
 *
 * @phpstan-consistent-constructor
 */
readonly class SandboxProcess
{
    use ArraySerializable;

    /**
     * SandboxProcess constructor.
     *
     * @param string $id process id, unique within its sandbox.
     * @param string $command command the process runs. empty for a terminal running an interactive shell.
     * @param bool $pty whether the process runs on a terminal.
     * @param bool $running whether the process is still running.
     * @param int $cols terminal width in columns. 0 without a terminal.
     * @param int $rows terminal height in rows. 0 without a terminal.
     * @param string $startedAt process start date in iso 8601 format.
     * @param int|null $exitCode exit code once the process has exited, 128 plus the signal number when a signal killed it. null while it runs.
     * @param string|null $endedAt process exit date in iso 8601 format. null while it runs.
     */
    public function __construct(
        public string $id,
        public string $command,
        public bool $pty,
        public bool $running,
        public int $cols,
        public int $rows,
        public string $startedAt,
        public ?int $exitCode = null,
        public ?string $endedAt = null
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            '$id' => "",
            'command' => "",
            'pty' => false,
            'running' => false,
            'cols' => 0,
            'rows' => 0,
            'startedAt' => "",
        ];

        return new static(
            id: $data['$id'],
            command: $data['command'],
            pty: $data['pty'],
            running: $data['running'],
            cols: $data['cols'],
            rows: $data['rows'],
            startedAt: $data['startedAt'],
            exitCode: $data['exitCode'] ?? null,
            endedAt: $data['endedAt'] ?? null
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            '$id' => static::serializeValue($this->id),
            'command' => static::serializeValue($this->command),
            'pty' => static::serializeValue($this->pty),
            'running' => static::serializeValue($this->running),
            'exitCode' => static::serializeValue($this->exitCode),
            'cols' => static::serializeValue($this->cols),
            'rows' => static::serializeValue($this->rows),
            'startedAt' => static::serializeValue($this->startedAt),
            'endedAt' => static::serializeValue($this->endedAt)
        ];
    }
}
