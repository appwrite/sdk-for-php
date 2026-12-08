<?php

declare(strict_types=1);

namespace Appwrite\Enums;

use JsonSerializable;
use Stringable;

class UsageRange implements JsonSerializable, Stringable
{
    private static UsageRange $TWENTYFOURHOURS;
    private static UsageRange $THIRTYDAYS;
    private static UsageRange $NINETYDAYS;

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

    public static function TWENTYFOURHOURS(): UsageRange
    {
        self::$TWENTYFOURHOURS ??= new UsageRange('24h');

        return self::$TWENTYFOURHOURS;
    }
    public static function THIRTYDAYS(): UsageRange
    {
        self::$THIRTYDAYS ??= new UsageRange('30d');

        return self::$THIRTYDAYS;
    }
    public static function NINETYDAYS(): UsageRange
    {
        self::$NINETYDAYS ??= new UsageRange('90d');

        return self::$NINETYDAYS;
    }

    public static function from(string $value): self
    {
        return match ($value) {
            '24h' => self::TWENTYFOURHOURS(),
            '30d' => self::THIRTYDAYS(),
            '90d' => self::NINETYDAYS(),
            default => throw new \InvalidArgumentException('Unknown UsageRange value: ' . $value),
        };
    }
}
