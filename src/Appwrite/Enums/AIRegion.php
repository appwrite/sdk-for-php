<?php

declare(strict_types=1);

namespace Appwrite\Enums;

use JsonSerializable;
use Stringable;

class AIRegion implements JsonSerializable, Stringable
{
    private static AIRegion $EU;
    private static AIRegion $US;
    private static AIRegion $UK;
    private static AIRegion $CA;
    private static AIRegion $AU;
    private static AIRegion $JP;
    private static AIRegion $SG;
    private static AIRegion $IN;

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

    public static function EU(): AIRegion
    {
        self::$EU ??= new AIRegion('eu');

        return self::$EU;
    }
    public static function US(): AIRegion
    {
        self::$US ??= new AIRegion('us');

        return self::$US;
    }
    public static function UK(): AIRegion
    {
        self::$UK ??= new AIRegion('uk');

        return self::$UK;
    }
    public static function CA(): AIRegion
    {
        self::$CA ??= new AIRegion('ca');

        return self::$CA;
    }
    public static function AU(): AIRegion
    {
        self::$AU ??= new AIRegion('au');

        return self::$AU;
    }
    public static function JP(): AIRegion
    {
        self::$JP ??= new AIRegion('jp');

        return self::$JP;
    }
    public static function SG(): AIRegion
    {
        self::$SG ??= new AIRegion('sg');

        return self::$SG;
    }
    public static function IN(): AIRegion
    {
        self::$IN ??= new AIRegion('in');

        return self::$IN;
    }

    public static function from(string $value): self
    {
        return match ($value) {
            'eu' => self::EU(),
            'us' => self::US(),
            'uk' => self::UK(),
            'ca' => self::CA(),
            'au' => self::AU(),
            'jp' => self::JP(),
            'sg' => self::SG(),
            'in' => self::IN(),
            default => throw new \InvalidArgumentException('Unknown AIRegion value: ' . $value),
        };
    }
}
