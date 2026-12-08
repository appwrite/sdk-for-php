<?php

declare(strict_types=1);

namespace Appwrite\Models;

use Appwrite\Enums\ProxyRuleDeploymentResourceType;
use Appwrite\Enums\ProxyRuleStatus;
use Appwrite\Enums\ProxyRuleProtocol;

/**
 * Rule
 *
 * @phpstan-consistent-constructor
 */
readonly class ProxyRule
{
    use ArraySerializable;

    /**
     * ProxyRule constructor.
     *
     * @param string $id rule id.
     * @param string $createdAt rule creation date in iso 8601 format.
     * @param string $updatedAt rule update date in iso 8601 format.
     * @param string $domain domain name.
     * @param string $type action definition for the rule. possible values are "api", "deployment", or "redirect"
     * @param string $trigger defines how the rule was created. possible values are "manual" or "deployment"
     * @param string $redirectUrl url to redirect to. used if type is "redirect"
     * @param int $redirectStatusCode status code to apply during redirect. used if type is "redirect"
     * @param string $deploymentId id of deployment. used if type is "deployment"
     * @param string $deploymentResourceId id of deployment's resource (site or function id). used if type is "deployment"
     * @param string $deploymentVcsProviderBranch name of git branch that updates rule. used if type is "deployment"
     * @param ProxyRuleStatus $status domain verification status. possible values are "unverified", "verifying", "verified"
     * @param string $logs logs from rule verification or certificate generation. certificate generation logs are prioritized if both are available.
     * @param string $renewAt certificate auto-renewal date in iso 8601 format.
     * @param string $expireAt certificate expiry date in iso 8601 format. empty when unknown or not checked yet.
     * @param string $certificateStatus certificate status, as last reported by the certificate provider. possible values are "pending", "processing", "issued", "renewing", "expiring", "blocked", "failed", or "unknown". "expiring" means the certificate expires soon, or has already expired, and the provider has not renewed it yet, "blocked" means the provider waits on a dns record from the domain owner, and "failed" means the provider stopped trying or the last issuance or renewal attempt failed. empty until the certificate is next checked.
     * @param ProxyRuleProtocol $protocol ingress protocol for the rule.
     * @param ProxyRuleDeploymentResourceType|null $deploymentResourceType type of deployment resource: function, site, or dedicateddatabase.
     * @param list<ProxyRuleRecord>|null $records dns records the domain was last verified against, with what dns returned for each. the caa record, when listed, is required. cname, a and aaaa records are alternatives: the domain is verified when any one of them is. a txt ownership record is listed once another project tried to add the domain: while it is required, the domain verifies only when the txt record also resolves to this project. empty until the domain is first checked.
     */
    public function __construct(
        public string $id,
        public string $createdAt,
        public string $updatedAt,
        public string $domain,
        public string $type,
        public string $trigger,
        public string $redirectUrl,
        public int $redirectStatusCode,
        public string $deploymentId,
        public string $deploymentResourceId,
        public string $deploymentVcsProviderBranch,
        public ProxyRuleStatus $status,
        public string $logs,
        public string $renewAt,
        public string $expireAt,
        public string $certificateStatus,
        public ProxyRuleProtocol $protocol,
        public ?ProxyRuleDeploymentResourceType $deploymentResourceType = null,
        public ?array $records = null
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
            'domain' => "",
            'type' => "",
            'trigger' => "",
            'redirectUrl' => "",
            'redirectStatusCode' => 301,
            'deploymentId' => "",
            'deploymentResourceId' => "",
            'deploymentVcsProviderBranch' => "",
            'status' => "unverified",
            'logs' => "",
            'expireAt' => "",
            'certificateStatus' => "",
            'protocol' => "http",
        ];

        if (!array_key_exists('renewAt', $data)) {
            throw new \InvalidArgumentException('Missing required field "renewAt" for ' . static::class . '.');
        }

        return new static(
            id: $data['$id'],
            createdAt: $data['$createdAt'],
            updatedAt: $data['$updatedAt'],
            domain: $data['domain'],
            type: $data['type'],
            trigger: $data['trigger'],
            redirectUrl: $data['redirectUrl'],
            redirectStatusCode: $data['redirectStatusCode'],
            deploymentId: $data['deploymentId'],
            deploymentResourceId: $data['deploymentResourceId'],
            deploymentVcsProviderBranch: $data['deploymentVcsProviderBranch'],
            status: static::hydrateTypedValue(ProxyRuleStatus::class, $data['status']),
            logs: $data['logs'],
            renewAt: $data['renewAt'],
            expireAt: $data['expireAt'],
            certificateStatus: $data['certificateStatus'],
            protocol: static::hydrateTypedValue(ProxyRuleProtocol::class, $data['protocol']),
            deploymentResourceType: array_key_exists('deploymentResourceType', $data) ? static::hydrateTypedValue(ProxyRuleDeploymentResourceType::class, $data['deploymentResourceType'], true) : null,
            records: array_key_exists('records', $data)
                ? (
                    is_array($data['records'])
                        ? array_map(
                            static fn (mixed $item): mixed => static::hydrateTypedValue(ProxyRuleRecord::class, $item),
                            $data['records']
                        )
                        : $data['records']
                )
                : null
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
            'domain' => static::serializeValue($this->domain),
            'type' => static::serializeValue($this->type),
            'trigger' => static::serializeValue($this->trigger),
            'redirectUrl' => static::serializeValue($this->redirectUrl),
            'redirectStatusCode' => static::serializeValue($this->redirectStatusCode),
            'deploymentId' => static::serializeValue($this->deploymentId),
            'deploymentResourceType' => static::serializeValue($this->deploymentResourceType),
            'deploymentResourceId' => static::serializeValue($this->deploymentResourceId),
            'deploymentVcsProviderBranch' => static::serializeValue($this->deploymentVcsProviderBranch),
            'status' => static::serializeValue($this->status),
            'logs' => static::serializeValue($this->logs),
            'renewAt' => static::serializeValue($this->renewAt),
            'expireAt' => static::serializeValue($this->expireAt),
            'certificateStatus' => static::serializeValue($this->certificateStatus),
            'records' => static::serializeValue($this->records),
            'protocol' => static::serializeValue($this->protocol)
        ];
    }
}
