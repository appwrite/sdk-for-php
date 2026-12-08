<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * UsageApp
 *
 * @phpstan-consistent-constructor
 */
readonly class UsageApp
{
    use ArraySerializable;

    /**
     * UsageApp constructor.
     *
     * @param string $range time range of the usage stats.
     * @param int $installationsTotal current number of teams that have the application installed.
     * @param int $usersTotal current number of users who have authorized the application.
     * @param list<Metric> $installations number of installations at the end of each period.
     * @param list<Metric> $users number of authorized users at the end of each period.
     */
    public function __construct(
        public string $range,
        public int $installationsTotal,
        public int $usersTotal,
        public array $installations,
        public array $users
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'range' => "",
            'installationsTotal' => 0,
            'usersTotal' => 0,
            'installations' => [],
            'users' => [],
        ];

        return new static(
            range: $data['range'],
            installationsTotal: $data['installationsTotal'],
            usersTotal: $data['usersTotal'],
            installations: is_array($data['installations'])
                ? array_map(
                    static fn (mixed $item): mixed => static::hydrateTypedValue(Metric::class, $item),
                    $data['installations']
                )
                : $data['installations'],
            users: is_array($data['users'])
                ? array_map(
                    static fn (mixed $item): mixed => static::hydrateTypedValue(Metric::class, $item),
                    $data['users']
                )
                : $data['users']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'range' => static::serializeValue($this->range),
            'installationsTotal' => static::serializeValue($this->installationsTotal),
            'usersTotal' => static::serializeValue($this->usersTotal),
            'installations' => static::serializeValue($this->installations),
            'users' => static::serializeValue($this->users)
        ];
    }
}
