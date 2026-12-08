<?php

declare(strict_types=1);

namespace Appwrite\Services;

use Appwrite\AppwriteException;
use Appwrite\Client;
use Appwrite\Service;

class Waf extends Service
{
    /**
     * List WAF rules for the current project.
     *
     * @throws AppwriteException
     */
    public function listRules(?array $queries = null, ?string $search = null, ?bool $total = null): \Appwrite\Models\WafRuleList
    {
        $apiPath = str_replace(
            [],
            [],
            '/waf/rules'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
        }

        if (!is_null($search)) {
            $apiParams['search'] = $search;
        }

        if (!is_null($total)) {
            $apiParams['total'] = $total;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\WafRuleList::from($response);
    }

    /**
     * Create a bypass WAF rule. Conditions can match request attributes including
     * `ip` (plain IPs or CIDR blocks like `10.0.0.0/8`), `method`, `path`,
     * `host`, `country`, `continent`, `headers.<name>`, `query.<key>`,
     * `queryKeys`, `accept`, `acceptLanguage`, `cookie`, `userAgent`, `os`,
     * `osVersion`, `browser`, and `browserVersion`. Conditions on `city` and
     * `state` require the premium Geo DB addon.
     *
     * @throws AppwriteException
     */
    public function createBypassRule(string $ruleId, string $resourceType, string $name, ?string $resourceId = null, ?string $description = null, ?int $priority = null, ?bool $enabled = null, ?array $conditions = null, ?array $schedule = null): \Appwrite\Models\WafRuleBypass
    {
        $apiPath = str_replace(
            [],
            [],
            '/waf/rules/bypass'
        );

        $apiParams = [];
        $apiParams['ruleId'] = $ruleId;
        $apiParams['resourceType'] = $resourceType;
        $apiParams['name'] = $name;
        $apiParams['resourceId'] = $resourceId;

        if (!is_null($description)) {
            $apiParams['description'] = $description;
        }

        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }

        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }

        if (!is_null($conditions)) {
            $apiParams['conditions'] = $conditions;
        }
        $apiParams['schedule'] = $schedule;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\WafRuleBypass::from($response);
    }

    /**
     * Update a bypass WAF rule. Conditions can match request attributes including
     * `ip` (plain IPs or CIDR blocks like `10.0.0.0/8`), `method`, `path`,
     * `host`, `country`, `continent`, `headers.<name>`, `query.<key>`,
     * `queryKeys`, `accept`, `acceptLanguage`, `cookie`, `userAgent`, `os`,
     * `osVersion`, `browser`, and `browserVersion`. Conditions on `city` and
     * `state` require the premium Geo DB addon.
     *
     * @throws AppwriteException
     */
    public function updateBypassRule(string $ruleId, ?string $resourceType = null, ?string $resourceId = null, ?string $name = null, ?string $description = null, ?int $priority = null, ?bool $enabled = null, ?array $conditions = null, ?array $schedule = null): \Appwrite\Models\WafRuleBypass
    {
        if ($ruleId === '') {
            throw new AppwriteException('Missing required parameter: "ruleId"');
        }

        $apiPath = str_replace(
            ['{ruleId}'],
            [self::encodePath($ruleId)],
            '/waf/rules/bypass/{ruleId}'
        );

        $apiParams = [];
        $apiParams['ruleId'] = $ruleId;
        $apiParams['resourceType'] = $resourceType;
        $apiParams['resourceId'] = $resourceId;
        $apiParams['name'] = $name;
        $apiParams['description'] = $description;
        $apiParams['priority'] = $priority;
        $apiParams['enabled'] = $enabled;
        $apiParams['conditions'] = $conditions;
        $apiParams['schedule'] = $schedule;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PATCH,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\WafRuleBypass::from($response);
    }

    /**
     * Create a challenge WAF rule. Use `difficulty` (1 easiest to 5 hardest) to
     * tune the client-side proof-of-work cost, and `ttl` to control how long, in
     * seconds, a visitor stays cleared after passing the challenge before being
     * challenged again. Set `challengeType` to `password` and pass `password` (8
     * to 256 characters) to ask visitors for a password instead. On a password
     * challenge, `attempts` (1 to 100) sets how many wrong passwords one visitor
     * (per IP) may try before waiting, and `attemptsInterval` (60 to 86400) sets
     * the window, in seconds, those attempts are counted over. They default to 10
     * attempts per 300 seconds. Password challenges apply to sites and functions
     * only, not the API. Only a hash of the password is stored, and responses
     * never include it. Conditions can match request attributes including `ip`
     * (plain IPs or CIDR blocks like `10.0.0.0/8`), `method`, `path`, `host`,
     * `country`, `continent`, `headers.<name>`, `query.<key>`, `queryKeys`,
     * `accept`, `acceptLanguage`, `cookie`, `userAgent`, `os`, `osVersion`,
     * `browser`, and `browserVersion`. Conditions on `city` and `state` require
     * the premium Geo DB addon.
     *
     * @throws AppwriteException
     */
    public function createChallengeRule(string $ruleId, string $resourceType, string $name, ?string $resourceId = null, ?string $description = null, ?string $challengeType = null, ?int $priority = null, ?bool $enabled = null, ?array $conditions = null, ?int $difficulty = null, ?int $ttl = null, ?string $password = null, ?int $attempts = null, ?int $attemptsInterval = null, ?array $schedule = null): \Appwrite\Models\WafRuleChallenge
    {
        $apiPath = str_replace(
            [],
            [],
            '/waf/rules/challenge'
        );

        $apiParams = [];
        $apiParams['ruleId'] = $ruleId;
        $apiParams['resourceType'] = $resourceType;
        $apiParams['name'] = $name;
        $apiParams['resourceId'] = $resourceId;

        if (!is_null($description)) {
            $apiParams['description'] = $description;
        }

        if (!is_null($challengeType)) {
            $apiParams['challengeType'] = $challengeType;
        }

        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }

        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }

        if (!is_null($conditions)) {
            $apiParams['conditions'] = $conditions;
        }

        if (!is_null($difficulty)) {
            $apiParams['difficulty'] = $difficulty;
        }

        if (!is_null($ttl)) {
            $apiParams['ttl'] = $ttl;
        }
        $apiParams['password'] = $password;
        $apiParams['attempts'] = $attempts;
        $apiParams['attemptsInterval'] = $attemptsInterval;
        $apiParams['schedule'] = $schedule;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\WafRuleChallenge::from($response);
    }

    /**
     * Update a challenge WAF rule. Use `difficulty` (1 easiest to 5 hardest) to
     * tune the client-side proof-of-work cost, and `ttl` to control how long, in
     * seconds, a visitor stays cleared after passing the challenge before being
     * challenged again. Set `challengeType` to `password` and pass `password` (8
     * to 256 characters) to ask visitors for a password instead. On a password
     * challenge, leave `password` out to keep the current one or send a new one
     * to replace it. `attempts` (1 to 100) sets how many wrong passwords one
     * visitor (per IP) may try before waiting, and `attemptsInterval` (60 to
     * 86400) sets the window, in seconds, those attempts are counted over. Leave
     * them out to keep the current values; a rule switched to `password` without
     * them gets 10 attempts per 300 seconds. Password challenges apply to sites
     * and functions only, not the API. Only a hash of the password is stored, and
     * responses never include it. Conditions can match request attributes
     * including `ip` (plain IPs or CIDR blocks like `10.0.0.0/8`), `method`,
     * `path`, `host`, `country`, `continent`, `headers.<name>`, `query.<key>`,
     * `queryKeys`, `accept`, `acceptLanguage`, `cookie`, `userAgent`, `os`,
     * `osVersion`, `browser`, and `browserVersion`. Conditions on `city` and
     * `state` require the premium Geo DB addon.
     *
     * @throws AppwriteException
     */
    public function updateChallengeRule(string $ruleId, ?string $resourceType = null, ?string $resourceId = null, ?string $name = null, ?string $description = null, ?string $challengeType = null, ?int $priority = null, ?bool $enabled = null, ?array $conditions = null, ?int $difficulty = null, ?int $ttl = null, ?string $password = null, ?int $attempts = null, ?int $attemptsInterval = null, ?array $schedule = null): \Appwrite\Models\WafRuleChallenge
    {
        if ($ruleId === '') {
            throw new AppwriteException('Missing required parameter: "ruleId"');
        }

        $apiPath = str_replace(
            ['{ruleId}'],
            [self::encodePath($ruleId)],
            '/waf/rules/challenge/{ruleId}'
        );

        $apiParams = [];
        $apiParams['ruleId'] = $ruleId;
        $apiParams['resourceType'] = $resourceType;
        $apiParams['resourceId'] = $resourceId;
        $apiParams['name'] = $name;
        $apiParams['description'] = $description;
        $apiParams['challengeType'] = $challengeType;
        $apiParams['priority'] = $priority;
        $apiParams['enabled'] = $enabled;
        $apiParams['conditions'] = $conditions;
        $apiParams['difficulty'] = $difficulty;
        $apiParams['ttl'] = $ttl;
        $apiParams['password'] = $password;
        $apiParams['attempts'] = $attempts;
        $apiParams['attemptsInterval'] = $attemptsInterval;
        $apiParams['schedule'] = $schedule;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PATCH,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\WafRuleChallenge::from($response);
    }

    /**
     * Create a deny WAF rule. Conditions can match request attributes including
     * `ip` (plain IPs or CIDR blocks like `10.0.0.0/8`), `method`, `path`,
     * `host`, `country`, `continent`, `headers.<name>`, `query.<key>`,
     * `queryKeys`, `accept`, `acceptLanguage`, `cookie`, `userAgent`, `os`,
     * `osVersion`, `browser`, and `browserVersion`. Conditions on `city` and
     * `state` require the premium Geo DB addon. `sessionAge` and `mfaAge` hold
     * the seconds since the request's session was created and since its last MFA
     * challenge. Both are null for requests without a session, such as guests and
     * API keys, while a request authenticated with the `x-appwrite-jwt` header
     * carries the age of the session its token is bound to; on `functions` rules
     * the session comes from the `x-appwrite-user-jwt` header, and `mfaAge` is
     * null when the session never completed MFA. A deny matching on `mfaAge`
     * returns `user_challenge_required` and one matching on `sessionAge` returns
     * `user_reauthentication_required`, both with status 401, so the user can
     * sign in again and retry. To also deny requests without a session, combine
     * `isNull` and `greaterThan` in an `or` condition.
     *
     * @throws AppwriteException
     */
    public function createDenyRule(string $ruleId, string $resourceType, string $name, ?string $resourceId = null, ?string $description = null, ?int $priority = null, ?bool $enabled = null, ?array $conditions = null, ?array $schedule = null): \Appwrite\Models\WafRuleDeny
    {
        $apiPath = str_replace(
            [],
            [],
            '/waf/rules/deny'
        );

        $apiParams = [];
        $apiParams['ruleId'] = $ruleId;
        $apiParams['resourceType'] = $resourceType;
        $apiParams['name'] = $name;
        $apiParams['resourceId'] = $resourceId;

        if (!is_null($description)) {
            $apiParams['description'] = $description;
        }

        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }

        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }

        if (!is_null($conditions)) {
            $apiParams['conditions'] = $conditions;
        }
        $apiParams['schedule'] = $schedule;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\WafRuleDeny::from($response);
    }

    /**
     * Update a deny WAF rule. Conditions can match request attributes including
     * `ip` (plain IPs or CIDR blocks like `10.0.0.0/8`), `method`, `path`,
     * `host`, `country`, `continent`, `headers.<name>`, `query.<key>`,
     * `queryKeys`, `accept`, `acceptLanguage`, `cookie`, `userAgent`, `os`,
     * `osVersion`, `browser`, and `browserVersion`. Conditions on `city` and
     * `state` require the premium Geo DB addon. `sessionAge` and `mfaAge` hold
     * the seconds since the request's session was created and since its last MFA
     * challenge. Both are null for requests without a session, such as guests and
     * API keys, while a request authenticated with the `x-appwrite-jwt` header
     * carries the age of the session its token is bound to; on `functions` rules
     * the session comes from the `x-appwrite-user-jwt` header, and `mfaAge` is
     * null when the session never completed MFA. A deny matching on `mfaAge`
     * returns `user_challenge_required` and one matching on `sessionAge` returns
     * `user_reauthentication_required`, both with status 401, so the user can
     * sign in again and retry. To also deny requests without a session, combine
     * `isNull` and `greaterThan` in an `or` condition.
     *
     * @throws AppwriteException
     */
    public function updateDenyRule(string $ruleId, ?string $resourceType = null, ?string $resourceId = null, ?string $name = null, ?string $description = null, ?int $priority = null, ?bool $enabled = null, ?array $conditions = null, ?array $schedule = null): \Appwrite\Models\WafRuleDeny
    {
        if ($ruleId === '') {
            throw new AppwriteException('Missing required parameter: "ruleId"');
        }

        $apiPath = str_replace(
            ['{ruleId}'],
            [self::encodePath($ruleId)],
            '/waf/rules/deny/{ruleId}'
        );

        $apiParams = [];
        $apiParams['ruleId'] = $ruleId;
        $apiParams['resourceType'] = $resourceType;
        $apiParams['resourceId'] = $resourceId;
        $apiParams['name'] = $name;
        $apiParams['description'] = $description;
        $apiParams['priority'] = $priority;
        $apiParams['enabled'] = $enabled;
        $apiParams['conditions'] = $conditions;
        $apiParams['schedule'] = $schedule;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PATCH,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\WafRuleDeny::from($response);
    }

    /**
     * Create a rate limit WAF rule. Use `key` to choose the counter: `ip` limits
     * per client IP, while `userId` limits per authenticated user (requests
     * without an authenticated user skip `userId` rules). Conditions can match
     * request attributes including `ip` (plain IPs or CIDR blocks like
     * `10.0.0.0/8`), `method`, `path`, `host`, `country`, `continent`,
     * `headers.<name>`, `query.<key>`, `queryKeys`, `accept`, `acceptLanguage`,
     * `cookie`, `userAgent`, `os`, `osVersion`, `browser`, and `browserVersion`.
     * Conditions on `city` and `state` require the premium Geo DB addon.
     *
     * @throws AppwriteException
     */
    public function createRateLimitRule(string $ruleId, string $resourceType, string $name, int $limit, int $interval, ?string $resourceId = null, ?string $description = null, ?string $key = null, ?string $strategy = null, ?int $maxBucketSize = null, ?int $priority = null, ?bool $enabled = null, ?array $conditions = null, ?array $schedule = null): \Appwrite\Models\WafRuleRateLimit
    {
        $apiPath = str_replace(
            [],
            [],
            '/waf/rules/rate-limit'
        );

        $apiParams = [];
        $apiParams['ruleId'] = $ruleId;
        $apiParams['resourceType'] = $resourceType;
        $apiParams['name'] = $name;
        $apiParams['limit'] = $limit;
        $apiParams['interval'] = $interval;
        $apiParams['resourceId'] = $resourceId;

        if (!is_null($description)) {
            $apiParams['description'] = $description;
        }

        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }

        if (!is_null($strategy)) {
            $apiParams['strategy'] = $strategy;
        }
        $apiParams['maxBucketSize'] = $maxBucketSize;

        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }

        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }

        if (!is_null($conditions)) {
            $apiParams['conditions'] = $conditions;
        }
        $apiParams['schedule'] = $schedule;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\WafRuleRateLimit::from($response);
    }

    /**
     * Update a rate limit WAF rule. Use `key` to choose the counter: `ip` limits
     * per client IP, while `userId` limits per authenticated user (requests
     * without an authenticated user skip `userId` rules). Conditions can match
     * request attributes including `ip` (plain IPs or CIDR blocks like
     * `10.0.0.0/8`), `method`, `path`, `host`, `country`, `continent`,
     * `headers.<name>`, `query.<key>`, `queryKeys`, `accept`, `acceptLanguage`,
     * `cookie`, `userAgent`, `os`, `osVersion`, `browser`, and `browserVersion`.
     * Conditions on `city` and `state` require the premium Geo DB addon.
     *
     * @throws AppwriteException
     */
    public function updateRateLimitRule(string $ruleId, ?string $resourceType = null, ?string $resourceId = null, ?string $name = null, ?string $description = null, ?int $limit = null, ?int $interval = null, ?string $key = null, ?int $maxBucketSize = null, ?int $priority = null, ?bool $enabled = null, ?array $conditions = null, ?array $schedule = null): \Appwrite\Models\WafRuleRateLimit
    {
        if ($ruleId === '') {
            throw new AppwriteException('Missing required parameter: "ruleId"');
        }

        $apiPath = str_replace(
            ['{ruleId}'],
            [self::encodePath($ruleId)],
            '/waf/rules/rate-limit/{ruleId}'
        );

        $apiParams = [];
        $apiParams['ruleId'] = $ruleId;
        $apiParams['resourceType'] = $resourceType;
        $apiParams['resourceId'] = $resourceId;
        $apiParams['name'] = $name;
        $apiParams['description'] = $description;
        $apiParams['limit'] = $limit;
        $apiParams['interval'] = $interval;
        $apiParams['key'] = $key;
        $apiParams['maxBucketSize'] = $maxBucketSize;
        $apiParams['priority'] = $priority;
        $apiParams['enabled'] = $enabled;
        $apiParams['conditions'] = $conditions;
        $apiParams['schedule'] = $schedule;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PATCH,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\WafRuleRateLimit::from($response);
    }

    /**
     * Create a redirect WAF rule. Conditions can match request attributes
     * including `ip` (plain IPs or CIDR blocks like `10.0.0.0/8`), `method`,
     * `path`, `host`, `country`, `continent`, `headers.<name>`, `query.<key>`,
     * `queryKeys`, `accept`, `acceptLanguage`, `cookie`, `userAgent`, `os`,
     * `osVersion`, `browser`, and `browserVersion`. Conditions on `city` and
     * `state` require the premium Geo DB addon.
     *
     * @throws AppwriteException
     */
    public function createRedirectRule(string $ruleId, string $resourceType, string $name, string $location, int $statusCode, ?string $resourceId = null, ?string $description = null, ?int $priority = null, ?bool $enabled = null, ?array $conditions = null, ?array $schedule = null): \Appwrite\Models\WafRuleRedirect
    {
        $apiPath = str_replace(
            [],
            [],
            '/waf/rules/redirect'
        );

        $apiParams = [];
        $apiParams['ruleId'] = $ruleId;
        $apiParams['resourceType'] = $resourceType;
        $apiParams['name'] = $name;
        $apiParams['location'] = $location;
        $apiParams['statusCode'] = $statusCode;
        $apiParams['resourceId'] = $resourceId;

        if (!is_null($description)) {
            $apiParams['description'] = $description;
        }

        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }

        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }

        if (!is_null($conditions)) {
            $apiParams['conditions'] = $conditions;
        }
        $apiParams['schedule'] = $schedule;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\WafRuleRedirect::from($response);
    }

    /**
     * Update a redirect WAF rule. Conditions can match request attributes
     * including `ip` (plain IPs or CIDR blocks like `10.0.0.0/8`), `method`,
     * `path`, `host`, `country`, `continent`, `headers.<name>`, `query.<key>`,
     * `queryKeys`, `accept`, `acceptLanguage`, `cookie`, `userAgent`, `os`,
     * `osVersion`, `browser`, and `browserVersion`. Conditions on `city` and
     * `state` require the premium Geo DB addon.
     *
     * @throws AppwriteException
     */
    public function updateRedirectRule(string $ruleId, ?string $resourceType = null, ?string $resourceId = null, ?string $name = null, ?string $description = null, ?string $location = null, ?int $statusCode = null, ?int $priority = null, ?bool $enabled = null, ?array $conditions = null, ?array $schedule = null): \Appwrite\Models\WafRuleRedirect
    {
        if ($ruleId === '') {
            throw new AppwriteException('Missing required parameter: "ruleId"');
        }

        $apiPath = str_replace(
            ['{ruleId}'],
            [self::encodePath($ruleId)],
            '/waf/rules/redirect/{ruleId}'
        );

        $apiParams = [];
        $apiParams['ruleId'] = $ruleId;
        $apiParams['resourceType'] = $resourceType;
        $apiParams['resourceId'] = $resourceId;
        $apiParams['name'] = $name;
        $apiParams['description'] = $description;
        $apiParams['location'] = $location;
        $apiParams['statusCode'] = $statusCode;
        $apiParams['priority'] = $priority;
        $apiParams['enabled'] = $enabled;
        $apiParams['conditions'] = $conditions;
        $apiParams['schedule'] = $schedule;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PATCH,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\WafRuleRedirect::from($response);
    }

    /**
     * Get a WAF rule by its ID.
     *
     * @throws AppwriteException
     */
    public function getRule(string $ruleId): \Appwrite\Models\WafRuleBypass|\Appwrite\Models\WafRuleDeny|\Appwrite\Models\WafRuleChallenge|\Appwrite\Models\WafRuleRateLimit|\Appwrite\Models\WafRuleRedirect
    {
        if ($ruleId === '') {
            throw new AppwriteException('Missing required parameter: "ruleId"');
        }

        $apiPath = str_replace(
            ['{ruleId}'],
            [self::encodePath($ruleId)],
            '/waf/rules/{ruleId}'
        );

        $apiParams = [];
        $apiParams['ruleId'] = $ruleId;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        if (($response['action'] ?? null) === 'bypass') {
            return \Appwrite\Models\WafRuleBypass::from($response);
        }

        if (($response['action'] ?? null) === 'deny') {
            return \Appwrite\Models\WafRuleDeny::from($response);
        }

        if (($response['action'] ?? null) === 'challenge') {
            return \Appwrite\Models\WafRuleChallenge::from($response);
        }

        if (($response['action'] ?? null) === 'rateLimit') {
            return \Appwrite\Models\WafRuleRateLimit::from($response);
        }

        if (($response['action'] ?? null) === 'redirect') {
            return \Appwrite\Models\WafRuleRedirect::from($response);
        }

        throw new \UnexpectedValueException('Unable to match response to any expected response model.');
    }

    /**
     * Delete a WAF rule.
     *
     * @throws AppwriteException
     */
    public function deleteRule(string $ruleId): string
    {
        if ($ruleId === '') {
            throw new AppwriteException('Missing required parameter: "ruleId"');
        }

        $apiPath = str_replace(
            ['{ruleId}'],
            [self::encodePath($ruleId)],
            '/waf/rules/{ruleId}'
        );

        $apiParams = [];
        $apiParams['ruleId'] = $ruleId;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
