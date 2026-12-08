<?php

declare(strict_types=1);

namespace Appwrite\Models;

/**
 * Organization
 *
 * @phpstan-consistent-constructor
 */
readonly class Organization
{
    use ArraySerializable;

    /**
     * Organization constructor.
     *
     * @param string $id team id.
     * @param string $createdAt team creation date in iso 8601 format.
     * @param string $updatedAt team update date in iso 8601 format.
     * @param string $name team name.
     * @param int $total total number of team members.
     * @param Preferences $prefs team preferences as a key-value object
     * @param array $budgetAlerts project budget limit
     * @param array $budgetNotify organization roles whose confirmed members are emailed when a budget alert fires.
     * @param array $budgetCritical budget alert percentages whose push notifications are critical.
     * @param bool $reviewCreditsOverage whether code reviews keep running past the included review credits and bill the extra. when false, reviews stop at the allowance and no extra credits are billed.
     * @param string $billingPlan organization's billing plan id.
     * @param string $billingPlanId organization's billing plan id.
     * @param BillingPlan $billingPlanDetails organization's billing plan.
     * @param string $billingEmail billing email set for the organization.
     * @param string $status team status.
     * @param bool $markedForDeletion marked for deletion
     * @param bool $ssoRequired whether members on the organization's verified domains must reach it through single sign-on. owners are exempt and can always sign in with any method.
     * @param string $platform product with which the organization is associated (appwrite or imagine)
     * @param array $projects selected projects
     * @param int|null $billingBudget project budget limit. null when no budget is set.
     * @param string|null $billingStartDate billing cycle start date.
     * @param string|null $billingCurrentInvoiceDate current invoice cycle start date.
     * @param string|null $billingNextInvoiceDate next invoice cycle start date.
     * @param string|null $billingTrialStartDate start date of trial.
     * @param int|null $billingTrialDays number of trial days.
     * @param string|null $billingAggregationId current active aggregation id.
     * @param string|null $billingInvoiceId current active aggregation id.
     * @param string|null $paymentMethodId default payment method.
     * @param string|null $billingAddressId default payment method.
     * @param string|null $backupPaymentMethodId backup payment method.
     * @param string|null $remarks remarks on team status.
     * @param string|null $agreementBAA organization agreements
     * @param string|null $programManagerName program manager's name.
     * @param string|null $programManagerCalendar program manager's calendar link.
     * @param string|null $programDiscordChannelName program's discord channel name.
     * @param string|null $programDiscordChannelUrl program's discord channel url.
     * @param string|null $educationExpiresAt when the education plan ends, for an organization on it.
     * @param BillingLimits|null $billingLimits billing limits reached
     * @param string|null $billingPlanDowngrade billing plan selected for downgrade.
     * @param string|null $billingTaxId tax id
     */
    public function __construct(
        public string $id,
        public string $createdAt,
        public string $updatedAt,
        public string $name,
        public int $total,
        public Preferences $prefs,
        public array $budgetAlerts,
        public array $budgetNotify,
        public array $budgetCritical,
        public bool $reviewCreditsOverage,
        public string $billingPlan,
        public string $billingPlanId,
        public BillingPlan $billingPlanDetails,
        public string $billingEmail,
        public string $status,
        public bool $markedForDeletion,
        public bool $ssoRequired,
        public string $platform,
        public array $projects,
        public ?int $billingBudget = null,
        public ?string $billingStartDate = null,
        public ?string $billingCurrentInvoiceDate = null,
        public ?string $billingNextInvoiceDate = null,
        public ?string $billingTrialStartDate = null,
        public ?int $billingTrialDays = null,
        public ?string $billingAggregationId = null,
        public ?string $billingInvoiceId = null,
        public ?string $paymentMethodId = null,
        public ?string $billingAddressId = null,
        public ?string $backupPaymentMethodId = null,
        public ?string $remarks = null,
        public ?string $agreementBAA = null,
        public ?string $programManagerName = null,
        public ?string $programManagerCalendar = null,
        public ?string $programDiscordChannelName = null,
        public ?string $programDiscordChannelUrl = null,
        public ?string $educationExpiresAt = null,
        public ?BillingLimits $billingLimits = null,
        public ?string $billingPlanDowngrade = null,
        public ?string $billingTaxId = null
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
            'budgetAlerts' => [75],
            'budgetNotify' => ["owner", "billing"],
            'budgetCritical' => [],
            'reviewCreditsOverage' => true,
            'billingPlan' => "tier-0",
            'billingPlanId' => "tier-0",
            'billingEmail' => "",
            'status' => "draft",
            'markedForDeletion' => false,
            'ssoRequired' => false,
            'platform' => "appwrite",
            'projects' => [],
        ];

        if (!array_key_exists('prefs', $data)) {
            throw new \InvalidArgumentException('Missing required field "prefs" for ' . static::class . '.');
        }
        if (!array_key_exists('billingPlanDetails', $data)) {
            throw new \InvalidArgumentException('Missing required field "billingPlanDetails" for ' . static::class . '.');
        }

        return new static(
            id: $data['$id'],
            createdAt: $data['$createdAt'],
            updatedAt: $data['$updatedAt'],
            name: $data['name'],
            total: $data['total'],
            prefs: static::hydrateTypedValue(Preferences::class, $data['prefs']),
            budgetAlerts: $data['budgetAlerts'],
            budgetNotify: $data['budgetNotify'],
            budgetCritical: $data['budgetCritical'],
            reviewCreditsOverage: $data['reviewCreditsOverage'],
            billingPlan: $data['billingPlan'],
            billingPlanId: $data['billingPlanId'],
            billingPlanDetails: static::hydrateTypedValue(BillingPlan::class, $data['billingPlanDetails']),
            billingEmail: $data['billingEmail'],
            status: $data['status'],
            markedForDeletion: $data['markedForDeletion'],
            ssoRequired: $data['ssoRequired'],
            platform: $data['platform'],
            projects: $data['projects'],
            billingBudget: $data['billingBudget'] ?? null,
            billingStartDate: $data['billingStartDate'] ?? null,
            billingCurrentInvoiceDate: $data['billingCurrentInvoiceDate'] ?? null,
            billingNextInvoiceDate: $data['billingNextInvoiceDate'] ?? null,
            billingTrialStartDate: $data['billingTrialStartDate'] ?? null,
            billingTrialDays: $data['billingTrialDays'] ?? null,
            billingAggregationId: $data['billingAggregationId'] ?? null,
            billingInvoiceId: $data['billingInvoiceId'] ?? null,
            paymentMethodId: $data['paymentMethodId'] ?? null,
            billingAddressId: $data['billingAddressId'] ?? null,
            backupPaymentMethodId: $data['backupPaymentMethodId'] ?? null,
            remarks: $data['remarks'] ?? null,
            agreementBAA: $data['agreementBAA'] ?? null,
            programManagerName: $data['programManagerName'] ?? null,
            programManagerCalendar: $data['programManagerCalendar'] ?? null,
            programDiscordChannelName: $data['programDiscordChannelName'] ?? null,
            programDiscordChannelUrl: $data['programDiscordChannelUrl'] ?? null,
            educationExpiresAt: $data['educationExpiresAt'] ?? null,
            billingLimits: array_key_exists('billingLimits', $data) ? static::hydrateTypedValue(BillingLimits::class, $data['billingLimits'], true) : null,
            billingPlanDowngrade: $data['billingPlanDowngrade'] ?? null,
            billingTaxId: $data['billingTaxId'] ?? null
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
            'billingBudget' => static::serializeValue($this->billingBudget),
            'budgetAlerts' => static::serializeValue($this->budgetAlerts),
            'budgetNotify' => static::serializeValue($this->budgetNotify),
            'budgetCritical' => static::serializeValue($this->budgetCritical),
            'reviewCreditsOverage' => static::serializeValue($this->reviewCreditsOverage),
            'billingPlan' => static::serializeValue($this->billingPlan),
            'billingPlanId' => static::serializeValue($this->billingPlanId),
            'billingPlanDetails' => static::serializeValue($this->billingPlanDetails),
            'billingEmail' => static::serializeValue($this->billingEmail),
            'billingStartDate' => static::serializeValue($this->billingStartDate),
            'billingCurrentInvoiceDate' => static::serializeValue($this->billingCurrentInvoiceDate),
            'billingNextInvoiceDate' => static::serializeValue($this->billingNextInvoiceDate),
            'billingTrialStartDate' => static::serializeValue($this->billingTrialStartDate),
            'billingTrialDays' => static::serializeValue($this->billingTrialDays),
            'billingAggregationId' => static::serializeValue($this->billingAggregationId),
            'billingInvoiceId' => static::serializeValue($this->billingInvoiceId),
            'paymentMethodId' => static::serializeValue($this->paymentMethodId),
            'billingAddressId' => static::serializeValue($this->billingAddressId),
            'backupPaymentMethodId' => static::serializeValue($this->backupPaymentMethodId),
            'status' => static::serializeValue($this->status),
            'remarks' => static::serializeValue($this->remarks),
            'agreementBAA' => static::serializeValue($this->agreementBAA),
            'programManagerName' => static::serializeValue($this->programManagerName),
            'programManagerCalendar' => static::serializeValue($this->programManagerCalendar),
            'programDiscordChannelName' => static::serializeValue($this->programDiscordChannelName),
            'programDiscordChannelUrl' => static::serializeValue($this->programDiscordChannelUrl),
            'educationExpiresAt' => static::serializeValue($this->educationExpiresAt),
            'billingLimits' => static::serializeValue($this->billingLimits),
            'billingPlanDowngrade' => static::serializeValue($this->billingPlanDowngrade),
            'billingTaxId' => static::serializeValue($this->billingTaxId),
            'markedForDeletion' => static::serializeValue($this->markedForDeletion),
            'ssoRequired' => static::serializeValue($this->ssoRequired),
            'platform' => static::serializeValue($this->platform),
            'projects' => static::serializeValue($this->projects)
        ];
    }
}
