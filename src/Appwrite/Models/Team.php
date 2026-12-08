<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Team
 *
 * @phpstan-consistent-constructor
 */
readonly class Team
{
    use ArraySerializable;

    /**
     * Team constructor.
     *
     * @param string $id team id.
     * @param string $createdAt team creation date in iso 8601 format.
     * @param string $updatedAt team update date in iso 8601 format.
     * @param string $name team name.
     * @param int $total total number of team members.
     * @param Preferences $prefs team preferences as a key-value object
     * @param bool $ssoRequired whether members on the team's verified domains must reach it through single sign-on. owners are exempt and can always sign in with any method.
     */
    public function __construct(
        public string $id,
        public string $createdAt,
        public string $updatedAt,
        public string $name,
        public int $total,
        public Preferences $prefs,
        public bool $ssoRequired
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
            'name' => "",
            'total' => 0,
            'ssoRequired' => false,
        ];

        if (!array_key_exists('prefs', $data)) {
            throw new \InvalidArgumentException('Missing required field "prefs" for ' . static::class . '.');
        }

        return new static(
            id: $data['$id'],
            createdAt: $data['$createdAt'],
            updatedAt: $data['$updatedAt'],
            name: $data['name'],
            total: $data['total'],
            prefs: static::hydrateTypedValue(Preferences::class, $data['prefs']),
            ssoRequired: $data['ssoRequired']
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
            'name' => static::serializeValue($this->name),
            'total' => static::serializeValue($this->total),
            'prefs' => static::serializeValue($this->prefs),
            'ssoRequired' => static::serializeValue($this->ssoRequired)
        ];
    }
}
