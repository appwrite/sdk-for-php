<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Sandbox execution
 *
 * @phpstan-consistent-constructor
 */
readonly class SandboxExecution
{
    use ArraySerializable;

    /**
     * SandboxExecution constructor.
     *
     * @param int $exitCode exit code of the command. 124 when the timeout killed it.
     * @param string $stdout standard output of the command, up to 1 mib.
     * @param string $stderr standard error of the command, up to 1 mib.
     * @param bool $truncated whether stdout or stderr went past 1 mib and was cut. write large output to a file, or run the command as a process and read its output.
     * @param float $duration how long the command ran, in seconds.
     */
    public function __construct(
        public int $exitCode,
        public string $stdout,
        public string $stderr,
        public bool $truncated,
        public float $duration
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'exitCode' => 0,
            'stdout' => "",
            'stderr' => "",
            'truncated' => false,
            'duration' => 0,
        ];

        return new static(
            exitCode: $data['exitCode'],
            stdout: $data['stdout'],
            stderr: $data['stderr'],
            truncated: $data['truncated'],
            duration: $data['duration']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'exitCode' => static::serializeValue($this->exitCode),
            'stdout' => static::serializeValue($this->stdout),
            'stderr' => static::serializeValue($this->stderr),
            'truncated' => static::serializeValue($this->truncated),
            'duration' => static::serializeValue($this->duration)
        ];
    }
}
