<?php

declare(strict_types=1);

namespace Appwrite\Enums;

use JsonSerializable;
use Stringable;

class SsoProviderType implements JsonSerializable, Stringable
{
    private static SsoProviderType $OIDC;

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

    public static function OIDC(): SsoProviderType
    {
        self::$OIDC ??= new SsoProviderType('oidc');

        return self::$OIDC;
    }

    public static function from(string $value): self
    {
        return match ($value) {
            'oidc' => self::OIDC(),
            default => throw new \InvalidArgumentException('Unknown SsoProviderType value: ' . $value),
        };
    }
}
