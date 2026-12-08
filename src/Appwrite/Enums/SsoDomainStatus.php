<?php

declare(strict_types=1);

namespace Appwrite\Enums;

use JsonSerializable;
use Stringable;

class SsoDomainStatus implements JsonSerializable, Stringable
{
    private static SsoDomainStatus $UNVERIFIED;
    private static SsoDomainStatus $VERIFIED;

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

    public static function UNVERIFIED(): SsoDomainStatus
    {
        self::$UNVERIFIED ??= new SsoDomainStatus('unverified');

        return self::$UNVERIFIED;
    }
    public static function VERIFIED(): SsoDomainStatus
    {
        self::$VERIFIED ??= new SsoDomainStatus('verified');

        return self::$VERIFIED;
    }

    public static function from(string $value): self
    {
        return match ($value) {
            'unverified' => self::UNVERIFIED(),
            'verified' => self::VERIFIED(),
            default => throw new \InvalidArgumentException('Unknown SsoDomainStatus value: ' . $value),
        };
    }
}
