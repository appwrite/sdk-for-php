<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * BillingPlanSupportedAddons
 *
 * @phpstan-consistent-constructor
 */
readonly class BillingPlanSupportedAddons
{
    use ArraySerializable;

    /**
     * BillingPlanSupportedAddons constructor.
     *
     * @param bool $baa whether the plan supports baa (business associate agreement) addon
     * @param bool $premiumGeoDB whether the plan supports premium geo db addon (project-level)
     * @param bool $premiumGeoDBOrg whether the plan supports premium geo db addon (organization-level)
     * @param bool $sso whether the plan supports the single sign-on addon (project-level)
     * @param bool $ssoOrg whether the plan supports the single sign-on addon (organization-level)
     * @param bool $ldap whether the plan supports the ldap addon (project-level)
     */
    public function __construct(
        public bool $baa,
        public bool $premiumGeoDB,
        public bool $premiumGeoDBOrg,
        public bool $sso,
        public bool $ssoOrg,
        public bool $ldap
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function from(array $data): static
    {
        $data += [
            'baa' => false,
            'premiumGeoDB' => false,
            'premiumGeoDBOrg' => false,
            'sso' => false,
            'ssoOrg' => false,
            'ldap' => false,
        ];

        return new static(
            baa: $data['baa'],
            premiumGeoDB: $data['premiumGeoDB'],
            premiumGeoDBOrg: $data['premiumGeoDBOrg'],
            sso: $data['sso'],
            ssoOrg: $data['ssoOrg'],
            ldap: $data['ldap']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'baa' => static::serializeValue($this->baa),
            'premiumGeoDB' => static::serializeValue($this->premiumGeoDB),
            'premiumGeoDBOrg' => static::serializeValue($this->premiumGeoDBOrg),
            'sso' => static::serializeValue($this->sso),
            'ssoOrg' => static::serializeValue($this->ssoOrg),
            'ldap' => static::serializeValue($this->ldap)
        ];
    }
}
