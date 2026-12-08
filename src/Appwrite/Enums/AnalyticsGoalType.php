<?php

declare(strict_types=1);

namespace Appwrite\Enums;

use JsonSerializable;
use Stringable;

class AnalyticsGoalType implements JsonSerializable, Stringable
{
    private static AnalyticsGoalType $EVENT;
    private static AnalyticsGoalType $PAGE;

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

    public static function EVENT(): AnalyticsGoalType
    {
        self::$EVENT ??= new AnalyticsGoalType('event');

        return self::$EVENT;
    }
    public static function PAGE(): AnalyticsGoalType
    {
        self::$PAGE ??= new AnalyticsGoalType('page');

        return self::$PAGE;
    }

    public static function from(string $value): self
    {
        return match ($value) {
            'event' => self::EVENT(),
            'page' => self::PAGE(),
            default => throw new \InvalidArgumentException('Unknown AnalyticsGoalType value: ' . $value),
        };
    }
}
