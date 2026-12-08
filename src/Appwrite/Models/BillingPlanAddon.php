<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Addon
 *
 * @phpstan-consistent-constructor
 */
readonly class BillingPlanAddon
{
    use ArraySerializable;

    /**
     * BillingPlanAddon constructor.
     *
     * @param BillingPlanAddonDetails|null $seats addon seats
     * @param BillingPlanAddonDetails|null $projects addon projects
     * @param BillingPlanAddonDetails|null $probes addon synthetic checks
     * @param BillingPlanAddonDetails|null $responders addon on-call responders
     */
    public function __construct(
        public ?BillingPlanAddonDetails $seats = null,
        public ?BillingPlanAddonDetails $projects = null,
        public ?BillingPlanAddonDetails $probes = null,
        public ?BillingPlanAddonDetails $responders = null
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {

        return new static(
            seats: array_key_exists('seats', $data) ? static::hydrateTypedValue(BillingPlanAddonDetails::class, $data['seats'], true) : null,
            projects: array_key_exists('projects', $data) ? static::hydrateTypedValue(BillingPlanAddonDetails::class, $data['projects'], true) : null,
            probes: array_key_exists('probes', $data) ? static::hydrateTypedValue(BillingPlanAddonDetails::class, $data['probes'], true) : null,
            responders: array_key_exists('responders', $data) ? static::hydrateTypedValue(BillingPlanAddonDetails::class, $data['responders'], true) : null
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'seats' => static::serializeValue($this->seats),
            'projects' => static::serializeValue($this->projects),
            'probes' => static::serializeValue($this->probes),
            'responders' => static::serializeValue($this->responders)
        ];
    }
}
