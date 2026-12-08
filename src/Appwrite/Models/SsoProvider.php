<?php

declare(strict_types=1);

namespace Appwrite\Models;

use Appwrite\Enums\SsoProviderType;

/**
 * SSOProvider
 *
 * @phpstan-consistent-constructor
 */
readonly class SsoProvider
{
    use ArraySerializable;

    /**
     * SsoProvider constructor.
     *
     * @param string $id identity provider id.
     * @param string $createdAt identity provider creation time in iso 8601 format.
     * @param string $updatedAt identity provider update time in iso 8601 format.
     * @param string $teamId id of the team the identity provider signs people in to.
     * @param SsoProviderType $type protocol the identity provider speaks.
     * @param string $name name people see when they choose how to sign in.
     * @param array $roles roles people get when they join the team through this identity provider.
     * @param bool $enabled whether people can sign in through the identity provider.
     * @param string $oidcClientId client id of the openid connect application registered at the identity provider.
     * @param bool $oidcClientSecretSet whether an openid connect client secret is stored. the secret itself is never returned.
     * @param string $oidcWellKnownURL openid connect discovery url.
     * @param string $oidcAuthorizationURL openid connect authorization endpoint, overriding the one from the discovery url.
     * @param string $oidcTokenURL openid connect token endpoint, overriding the one from the discovery url.
     * @param string $oidcUserInfoURL openid connect user info endpoint, overriding the one from the discovery url.
     */
    public function __construct(
        public string $id,
        public string $createdAt,
        public string $updatedAt,
        public string $teamId,
        public SsoProviderType $type,
        public string $name,
        public array $roles,
        public bool $enabled,
        public string $oidcClientId,
        public bool $oidcClientSecretSet,
        public string $oidcWellKnownURL,
        public string $oidcAuthorizationURL,
        public string $oidcTokenURL,
        public string $oidcUserInfoURL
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
            'teamId' => "",
            'type' => "oidc",
            'name' => "",
            'roles' => [],
            'enabled' => false,
            'oidcClientId' => "",
            'oidcClientSecretSet' => false,
            'oidcWellKnownURL' => "",
            'oidcAuthorizationURL' => "",
            'oidcTokenURL' => "",
            'oidcUserInfoURL' => "",
        ];

        return new static(
            id: $data['$id'],
            createdAt: $data['$createdAt'],
            updatedAt: $data['$updatedAt'],
            teamId: $data['teamId'],
            type: static::hydrateTypedValue(SsoProviderType::class, $data['type']),
            name: $data['name'],
            roles: $data['roles'],
            enabled: $data['enabled'],
            oidcClientId: $data['oidcClientId'],
            oidcClientSecretSet: $data['oidcClientSecretSet'],
            oidcWellKnownURL: $data['oidcWellKnownURL'],
            oidcAuthorizationURL: $data['oidcAuthorizationURL'],
            oidcTokenURL: $data['oidcTokenURL'],
            oidcUserInfoURL: $data['oidcUserInfoURL']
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
            'teamId' => static::serializeValue($this->teamId),
            'type' => static::serializeValue($this->type),
            'name' => static::serializeValue($this->name),
            'roles' => static::serializeValue($this->roles),
            'enabled' => static::serializeValue($this->enabled),
            'oidcClientId' => static::serializeValue($this->oidcClientId),
            'oidcClientSecretSet' => static::serializeValue($this->oidcClientSecretSet),
            'oidcWellKnownURL' => static::serializeValue($this->oidcWellKnownURL),
            'oidcAuthorizationURL' => static::serializeValue($this->oidcAuthorizationURL),
            'oidcTokenURL' => static::serializeValue($this->oidcTokenURL),
            'oidcUserInfoURL' => static::serializeValue($this->oidcUserInfoURL)
        ];
    }
}
