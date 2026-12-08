<?php

declare(strict_types=1);

namespace Appwrite\Models;

use Appwrite\Enums\AnalyticsGoalType;

/**
 * AnalyticsGoal
 *
 * @phpstan-consistent-constructor
 */
readonly class AnalyticsGoal
{
    use ArraySerializable;

    /**
     * AnalyticsGoal constructor.
     *
     * @param string $id goal id.
     * @param string $createdAt goal creation date in iso 8601 format.
     * @param string $updatedAt goal update date in iso 8601 format.
     * @param string $propertyId id of the analytics property the goal belongs to.
     * @param string $name goal name.
     * @param AnalyticsGoalType $type goal type: `event` or `page`.
     * @param string $eventName custom event name an `event` goal completes on. empty for a `page` goal.
     * @param string $pagePath path a `page` goal completes on. empty for an `event` goal.
     * @param array $queries custom prop filters the completing event must also match.
     */
    public function __construct(
        public string $id,
        public string $createdAt,
        public string $updatedAt,
        public string $propertyId,
        public string $name,
        public AnalyticsGoalType $type,
        public string $eventName,
        public string $pagePath,
        public array $queries
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            '$id' => "",
            '$createdAt' => "",
            '$updatedAt' => "",
            'propertyId' => "",
            'name' => "",
            'type' => "event",
            'eventName' => "",
            'pagePath' => "",
            'queries' => [],
        ];

        return new static(
            id: $data['$id'],
            createdAt: $data['$createdAt'],
            updatedAt: $data['$updatedAt'],
            propertyId: $data['propertyId'],
            name: $data['name'],
            type: static::hydrateTypedValue(AnalyticsGoalType::class, $data['type']),
            eventName: $data['eventName'],
            pagePath: $data['pagePath'],
            queries: $data['queries']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            '$id' => static::serializeValue($this->id),
            '$createdAt' => static::serializeValue($this->createdAt),
            '$updatedAt' => static::serializeValue($this->updatedAt),
            'propertyId' => static::serializeValue($this->propertyId),
            'name' => static::serializeValue($this->name),
            'type' => static::serializeValue($this->type),
            'eventName' => static::serializeValue($this->eventName),
            'pagePath' => static::serializeValue($this->pagePath),
            'queries' => static::serializeValue($this->queries)
        ];
    }
}
