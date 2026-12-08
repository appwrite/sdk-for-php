<?php

declare(strict_types=1);

namespace Appwrite\Enums;

use JsonSerializable;
use Stringable;

class SandboxImage implements JsonSerializable, Stringable
{
    private static SandboxImage $NODE22;
    private static SandboxImage $PYTHON312;
    private static SandboxImage $UBUNTU2404;

    private function __construct(private readonly string $value)
    {
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public static function NODE22(): SandboxImage
    {
        self::$NODE22 ??= new SandboxImage('node-22');

        return self::$NODE22;
    }
    public static function PYTHON312(): SandboxImage
    {
        self::$PYTHON312 ??= new SandboxImage('python-3.12');

        return self::$PYTHON312;
    }
    public static function UBUNTU2404(): SandboxImage
    {
        self::$UBUNTU2404 ??= new SandboxImage('ubuntu-24.04');

        return self::$UBUNTU2404;
    }

    public static function from(string $value): self
    {
        return match ($value) {
            'node-22' => self::NODE22(),
            'python-3.12' => self::PYTHON312(),
            'ubuntu-24.04' => self::UBUNTU2404(),
            default => throw new \InvalidArgumentException('Unknown SandboxImage value: ' . $value),
        };
    }
}
