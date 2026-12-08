<?php

declare(strict_types=1);

namespace Appwrite\Services;

use Appwrite\AppwriteException;
use Appwrite\Client;
use Appwrite\Service;
use Appwrite\Enums\ProjectAuthMethodId;
use Appwrite\Enums\ProjectLDAPEncryption;
use Appwrite\Enums\ProjectOAuthProviderId;
use Appwrite\Enums\ProjectPolicyId;
use Appwrite\Enums\ProjectProtocolId;
use Appwrite\Enums\ProjectServiceId;
use Appwrite\Enums\ProjectSMTPSecure;
use Appwrite\Enums\ProjectEmailTemplateId;
use Appwrite\Enums\ProjectEmailTemplateLocale;
use Appwrite\Enums\VideoCodecId;

class Project extends Service
{
    /**
     * Get a project.
     *
     * @throws AppwriteException
     */
    public function get(): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project'
        );

        $apiParams = [];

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Delete a project.
     *
     * @throws AppwriteException
     */
    public function delete(): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/project'
        );

        $apiParams = [];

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

    /**
     * Update properties of a specific auth method. Use this endpoint to enable or
     * disable a method in your project.
     *
     * @throws AppwriteException
     */
    public function updateAuthMethod(ProjectAuthMethodId $methodId, bool $enabled): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            ['{methodId}'],
            [self::encodePath((string) $methodId)],
            '/project/auth-methods/{methodId}'
        );

        $apiParams = [];
        $apiParams['methodId'] = $methodId;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Get a list of all environments of the project. You can use the query params
     * to filter your results. An environment is listed by its ID, the one passed
     * in the `X-Appwrite-Environment` header to act in it.
     *
     * @throws AppwriteException
     */
    public function listEnvironments(?array $queries = null, ?bool $total = null): \Appwrite\Models\EnvironmentList
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/environments'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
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

        return \Appwrite\Models\EnvironmentList::from($response);
    }

    /**
     * Create a new environment of the project. An environment is a separate
     * project in the same organization and region, with its own resources and
     * users. Its usage is billed under the project it belongs to. Requests act in
     * the environment when they carry the project's ID in the
     * `X-Appwrite-Project` header and the environment's ID in the
     * `X-Appwrite-Environment` header; the environment has no project ID of its
     * own to pass.
     *
     * Pass `resources` to copy the project into the environment. The environment
     * is returned at once and the copy runs as a migration of the environment,
     * listed by its migrations routes and announced on its `migrations.*`
     * realtime events; a resource whose ID can be chosen keeps it. Users are
     * copied newest first and at most 90 of them, so the environment keeps room
     * under its limit of 100 users for test accounts, and the memberships of
     * users left behind are not copied.
     *
     * @throws AppwriteException
     */
    public function createEnvironment(string $environmentId, string $name, ?array $resources = null): \Appwrite\Models\Environment
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/environments'
        );

        $apiParams = [];
        $apiParams['environmentId'] = $environmentId;
        $apiParams['name'] = $name;

        if (!is_null($resources)) {
            $apiParams['resources'] = $resources;
        }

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

        return \Appwrite\Models\Environment::from($response);
    }

    /**
     * Get an environment of the project by its ID, the one passed in the
     * `X-Appwrite-Environment` header to act in it.
     *
     * @throws AppwriteException
     */
    public function getEnvironment(string $environmentId): \Appwrite\Models\Environment
    {
        if ($environmentId === '') {
            throw new AppwriteException('Missing required parameter: "environmentId"');
        }

        $apiPath = str_replace(
            ['{environmentId}'],
            [self::encodePath($environmentId)],
            '/project/environments/{environmentId}'
        );

        $apiParams = [];
        $apiParams['environmentId'] = $environmentId;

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

        return \Appwrite\Models\Environment::from($response);
    }

    /**
     * Update the name of an environment of the project. The environment ID cannot
     * be changed.
     *
     * @throws AppwriteException
     */
    public function updateEnvironment(string $environmentId, string $name): \Appwrite\Models\Environment
    {
        if ($environmentId === '') {
            throw new AppwriteException('Missing required parameter: "environmentId"');
        }

        $apiPath = str_replace(
            ['{environmentId}'],
            [self::encodePath($environmentId)],
            '/project/environments/{environmentId}'
        );

        $apiParams = [];
        $apiParams['environmentId'] = $environmentId;
        $apiParams['name'] = $name;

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

        return \Appwrite\Models\Environment::from($response);
    }

    /**
     * Delete an environment of the project, with all of its resources and users.
     *
     * @throws AppwriteException
     */
    public function deleteEnvironment(string $environmentId): string
    {
        if ($environmentId === '') {
            throw new AppwriteException('Missing required parameter: "environmentId"');
        }

        $apiPath = str_replace(
            ['{environmentId}'],
            [self::encodePath($environmentId)],
            '/project/environments/{environmentId}'
        );

        $apiParams = [];
        $apiParams['environmentId'] = $environmentId;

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

    /**
     * Get a list of all API keys from the current project.
     *
     * @throws AppwriteException
     */
    public function listKeys(?array $queries = null, ?bool $total = null): \Appwrite\Models\KeyList
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/keys'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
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

        return \Appwrite\Models\KeyList::from($response);
    }

    /**
     * Create a new ephemeral API key. It's recommended to have multiple API keys
     * with strict scopes for separate functions within your project.
     *
     * You can also create a standard API key if you need a longer-lived key
     * instead.
     *
     * @throws AppwriteException
     */
    public function createEphemeralKey(array $scopes, int $duration): \Appwrite\Models\EphemeralKey
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/keys/ephemeral'
        );

        $apiParams = [];
        $apiParams['scopes'] = $scopes;
        $apiParams['duration'] = $duration;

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

        return \Appwrite\Models\EphemeralKey::from($response);
    }

    /**
     * Get a key by its unique ID.
     *
     * @throws AppwriteException
     */
    public function getKey(string $keyId): \Appwrite\Models\Key
    {
        if ($keyId === '') {
            throw new AppwriteException('Missing required parameter: "keyId"');
        }

        $apiPath = str_replace(
            ['{keyId}'],
            [self::encodePath($keyId)],
            '/project/keys/{keyId}'
        );

        $apiParams = [];
        $apiParams['keyId'] = $keyId;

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

        return \Appwrite\Models\Key::from($response);
    }

    /**
     * Update a key by its unique ID. Use this endpoint to update the name,
     * scopes, or expiration time of an API key.
     *
     * @throws AppwriteException
     */
    public function updateKey(string $keyId, string $name, array $scopes, ?string $expire = null, ?string $description = null): \Appwrite\Models\Key
    {
        if ($keyId === '') {
            throw new AppwriteException('Missing required parameter: "keyId"');
        }

        $apiPath = str_replace(
            ['{keyId}'],
            [self::encodePath($keyId)],
            '/project/keys/{keyId}'
        );

        $apiParams = [];
        $apiParams['keyId'] = $keyId;
        $apiParams['name'] = $name;
        $apiParams['scopes'] = $scopes;
        $apiParams['expire'] = $expire;
        $apiParams['description'] = $description;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\Key::from($response);
    }

    /**
     * Delete a key by its unique ID. Once deleted, the key can no longer be used
     * to authenticate API calls.
     *
     * @throws AppwriteException
     */
    public function deleteKey(string $keyId): string
    {
        if ($keyId === '') {
            throw new AppwriteException('Missing required parameter: "keyId"');
        }

        $apiPath = str_replace(
            ['{keyId}'],
            [self::encodePath($keyId)],
            '/project/keys/{keyId}'
        );

        $apiParams = [];
        $apiParams['keyId'] = $keyId;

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

    /**
     * Update the project labels. Labels can be used to easily filter projects in
     * an organization.
     *
     * @throws AppwriteException
     */
    public function updateLabels(array $labels): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/labels'
        );

        $apiParams = [];
        $apiParams['labels'] = $labels;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Update the LDAP configuration for your project. Use this endpoint to
     * connect your project to an LDAP directory, such as OpenLDAP or Active
     * Directory, so users can sign in with their directory credentials. Omitted
     * parameters keep their stored value. Enabling LDAP connects to the directory
     * and binds as the service account, so a project cannot be left enabled with
     * a configuration that cannot sign anyone in.
     *
     * @throws AppwriteException
     */
    public function updateLDAP(?bool $enabled = null, ?array $hosts = null, ?int $port = null, ?ProjectLDAPEncryption $encryption = null, ?bool $verification = null, ?string $certificate = null, ?int $timeout = null, ?string $baseDn = null, ?string $bindDn = null, ?string $bindPassword = null, ?string $userFilter = null, ?string $requiredGroupDn = null, ?string $idAttribute = null, ?string $emailAttribute = null, ?string $nameAttribute = null, ?string $phoneAttribute = null): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/ldap'
        );

        $apiParams = [];
        $apiParams['enabled'] = $enabled;
        $apiParams['hosts'] = $hosts;
        $apiParams['port'] = $port;
        $apiParams['encryption'] = $encryption;
        $apiParams['verification'] = $verification;
        $apiParams['certificate'] = $certificate;
        $apiParams['timeout'] = $timeout;
        $apiParams['baseDn'] = $baseDn;
        $apiParams['bindDn'] = $bindDn;
        $apiParams['bindPassword'] = $bindPassword;
        $apiParams['userFilter'] = $userFilter;
        $apiParams['requiredGroupDn'] = $requiredGroupDn;
        $apiParams['idAttribute'] = $idAttribute;
        $apiParams['emailAttribute'] = $emailAttribute;
        $apiParams['nameAttribute'] = $nameAttribute;
        $apiParams['phoneAttribute'] = $phoneAttribute;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Test the stored LDAP configuration against the directory without signing
     * anyone in. Connects to the directory, binds as the service account and
     * reads the base DN. Pass a username to also look the user up and check the
     * required group, and a password to also verify it. The error names the step
     * that failed.
     *
     * @throws AppwriteException
     */
    public function createLDAPTest(?string $username = null, ?string $password = null): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/ldap/tests'
        );

        $apiParams = [];

        if (!is_null($username)) {
            $apiParams['username'] = $username;
        }

        if (!is_null($password)) {
            $apiParams['password'] = $password;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Get a list of all mock phones in the project. This endpoint returns an
     * array of all mock phones and their OTPs.
     *
     * @throws AppwriteException
     */
    public function listMockPhones(?array $queries = null, ?bool $total = null): \Appwrite\Models\MockNumberList
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/mock-phones'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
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

        return \Appwrite\Models\MockNumberList::from($response);
    }

    /**
     * Create a new mock phone for your project. Use this endpoint to register a
     * mock phone number and its sign-in OTP for your testers.
     *
     * @throws AppwriteException
     */
    public function createMockPhone(string $number, string $otp): \Appwrite\Models\MockNumber
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/mock-phones'
        );

        $apiParams = [];
        $apiParams['number'] = $number;
        $apiParams['otp'] = $otp;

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

        return \Appwrite\Models\MockNumber::from($response);
    }

    /**
     * Get a mock phone by its unique number. This endpoint returns the mock
     * phone's OTP.
     *
     * @throws AppwriteException
     */
    public function getMockPhone(string $number): \Appwrite\Models\MockNumber
    {
        if ($number === '') {
            throw new AppwriteException('Missing required parameter: "number"');
        }

        $apiPath = str_replace(
            ['{number}'],
            [self::encodePath($number)],
            '/project/mock-phones/{number}'
        );

        $apiParams = [];
        $apiParams['number'] = $number;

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

        return \Appwrite\Models\MockNumber::from($response);
    }

    /**
     * Update a mock phone by its unique number. Use this endpoint to update the
     * mock phone's OTP.
     *
     * @throws AppwriteException
     */
    public function updateMockPhone(string $number, string $otp): \Appwrite\Models\MockNumber
    {
        if ($number === '') {
            throw new AppwriteException('Missing required parameter: "number"');
        }

        $apiPath = str_replace(
            ['{number}'],
            [self::encodePath($number)],
            '/project/mock-phones/{number}'
        );

        $apiParams = [];
        $apiParams['number'] = $number;
        $apiParams['otp'] = $otp;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\MockNumber::from($response);
    }

    /**
     * Delete a mock phone by its unique number. This endpoint removes the mock
     * phone and its OTP configuration from the project.
     *
     * @throws AppwriteException
     */
    public function deleteMockPhone(string $number): string
    {
        if ($number === '') {
            throw new AppwriteException('Missing required parameter: "number"');
        }

        $apiPath = str_replace(
            ['{number}'],
            [self::encodePath($number)],
            '/project/mock-phones/{number}'
        );

        $apiParams = [];
        $apiParams['number'] = $number;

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

    /**
     * Get a list of all OAuth2 providers supported by the server, along with the
     * project's configuration for each. Credential fields are write-only and
     * always returned empty.
     *
     * @throws AppwriteException
     */
    public function listOAuth2Providers(?array $queries = null, ?bool $total = null): \Appwrite\Models\OAuth2ProviderList
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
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

        return \Appwrite\Models\OAuth2ProviderList::from($response);
    }

    /**
     * Update the OAuth2 server (OIDC provider) configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Server(bool $enabled, string $authorizationUrl, ?array $scopes = null, ?array $authorizationDetailsTypes = null, ?int $accessTokenDuration = null, ?int $refreshTokenDuration = null, ?int $publicAccessTokenDuration = null, ?int $publicRefreshTokenDuration = null, ?int $installationAccessTokenDuration = null, ?bool $confidentialPkce = null, ?string $verificationUrl = null, ?int $userCodeLength = null, ?string $userCodeFormat = null, ?int $deviceCodeDuration = null, ?array $defaultScopes = null, ?array $installationScopes = null): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2-server'
        );

        $apiParams = [];
        $apiParams['enabled'] = $enabled;
        $apiParams['authorizationUrl'] = $authorizationUrl;

        if (!is_null($scopes)) {
            $apiParams['scopes'] = $scopes;
        }

        if (!is_null($authorizationDetailsTypes)) {
            $apiParams['authorizationDetailsTypes'] = $authorizationDetailsTypes;
        }
        $apiParams['accessTokenDuration'] = $accessTokenDuration;
        $apiParams['refreshTokenDuration'] = $refreshTokenDuration;
        $apiParams['publicAccessTokenDuration'] = $publicAccessTokenDuration;
        $apiParams['publicRefreshTokenDuration'] = $publicRefreshTokenDuration;
        $apiParams['installationAccessTokenDuration'] = $installationAccessTokenDuration;
        $apiParams['confidentialPkce'] = $confidentialPkce;

        if (!is_null($verificationUrl)) {
            $apiParams['verificationUrl'] = $verificationUrl;
        }
        $apiParams['userCodeLength'] = $userCodeLength;

        if (!is_null($userCodeFormat)) {
            $apiParams['userCodeFormat'] = $userCodeFormat;
        }
        $apiParams['deviceCodeDuration'] = $deviceCodeDuration;

        if (!is_null($defaultScopes)) {
            $apiParams['defaultScopes'] = $defaultScopes;
        }

        if (!is_null($installationScopes)) {
            $apiParams['installationScopes'] = $installationScopes;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Update the project OAuth2 Amazon configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Amazon(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Amazon
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/amazon'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Amazon::from($response);
    }

    /**
     * Update the project OAuth2 Apple configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Apple(?string $serviceId = null, ?string $keyId = null, ?string $teamId = null, ?string $p8File = null, ?bool $enabled = null, ?array $nativeClientIds = null, ?bool $nativeEnabled = null): \Appwrite\Models\OAuth2Apple
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/apple'
        );

        $apiParams = [];
        $apiParams['serviceId'] = $serviceId;
        $apiParams['keyId'] = $keyId;
        $apiParams['teamId'] = $teamId;
        $apiParams['p8File'] = $p8File;
        $apiParams['enabled'] = $enabled;
        $apiParams['nativeClientIds'] = $nativeClientIds;
        $apiParams['nativeEnabled'] = $nativeEnabled;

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

        return \Appwrite\Models\OAuth2Apple::from($response);
    }

    /**
     * Update the project OAuth2 Appwrite configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Appwrite(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Appwrite
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/appwrite'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Appwrite::from($response);
    }

    /**
     * Update the project OAuth2 Atlassian configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Atlassian(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Atlassian
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/atlassian'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Atlassian::from($response);
    }

    /**
     * Update the project OAuth2 Auth0 configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Auth0(?string $clientId = null, ?string $clientSecret = null, ?string $endpoint = null, ?bool $enabled = null, ?array $prompt = null): \Appwrite\Models\OAuth2Auth0
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/auth0'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['endpoint'] = $endpoint;
        $apiParams['enabled'] = $enabled;
        $apiParams['prompt'] = $prompt;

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

        return \Appwrite\Models\OAuth2Auth0::from($response);
    }

    /**
     * Update the project OAuth2 Authentik configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Authentik(?string $clientId = null, ?string $clientSecret = null, ?string $endpoint = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Authentik
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/authentik'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['endpoint'] = $endpoint;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Authentik::from($response);
    }

    /**
     * Update the project OAuth2 Autodesk configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Autodesk(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Autodesk
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/autodesk'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Autodesk::from($response);
    }

    /**
     * Update the project OAuth2 Bird configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Bird(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Bird
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/bird'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Bird::from($response);
    }

    /**
     * Update the project OAuth2 Bitbucket configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Bitbucket(?string $key = null, ?string $secret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Bitbucket
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/bitbucket'
        );

        $apiParams = [];
        $apiParams['key'] = $key;
        $apiParams['secret'] = $secret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Bitbucket::from($response);
    }

    /**
     * Update the project OAuth2 Bitly configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Bitly(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Bitly
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/bitly'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Bitly::from($response);
    }

    /**
     * Update the project OAuth2 Box configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Box(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Box
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/box'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Box::from($response);
    }

    /**
     * Update the project OAuth2 Clerk configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Clerk(?string $clientId = null, ?string $clientSecret = null, ?string $endpoint = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Clerk
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/clerk'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['endpoint'] = $endpoint;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Clerk::from($response);
    }

    /**
     * Update the project OAuth2 Cloudflare configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Cloudflare(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Cloudflare
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/cloudflare'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Cloudflare::from($response);
    }

    /**
     * Update the project OAuth2 Dailymotion configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Dailymotion(?string $apiKey = null, ?string $apiSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Dailymotion
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/dailymotion'
        );

        $apiParams = [];
        $apiParams['apiKey'] = $apiKey;
        $apiParams['apiSecret'] = $apiSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Dailymotion::from($response);
    }

    /**
     * Update the project OAuth2 Discord configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Discord(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null, ?array $prompt = null): \Appwrite\Models\OAuth2Discord
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/discord'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;
        $apiParams['prompt'] = $prompt;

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

        return \Appwrite\Models\OAuth2Discord::from($response);
    }

    /**
     * Update the project OAuth2 Disqus configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Disqus(?string $publicKey = null, ?string $secretKey = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Disqus
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/disqus'
        );

        $apiParams = [];
        $apiParams['publicKey'] = $publicKey;
        $apiParams['secretKey'] = $secretKey;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Disqus::from($response);
    }

    /**
     * Update the project OAuth2 Dropbox configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Dropbox(?string $appKey = null, ?string $appSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Dropbox
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/dropbox'
        );

        $apiParams = [];
        $apiParams['appKey'] = $appKey;
        $apiParams['appSecret'] = $appSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Dropbox::from($response);
    }

    /**
     * Update the project OAuth2 Etsy configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Etsy(?string $keyString = null, ?string $sharedSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Etsy
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/etsy'
        );

        $apiParams = [];
        $apiParams['keyString'] = $keyString;
        $apiParams['sharedSecret'] = $sharedSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Etsy::from($response);
    }

    /**
     * Update the project OAuth2 Facebook configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Facebook(?string $appId = null, ?string $appSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Facebook
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/facebook'
        );

        $apiParams = [];
        $apiParams['appId'] = $appId;
        $apiParams['appSecret'] = $appSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Facebook::from($response);
    }

    /**
     * Update the project OAuth2 Figma configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Figma(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Figma
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/figma'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Figma::from($response);
    }

    /**
     * Update the project OAuth2 FusionAuth configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2FusionAuth(?string $clientId = null, ?string $clientSecret = null, ?string $endpoint = null, ?bool $enabled = null): \Appwrite\Models\OAuth2FusionAuth
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/fusionauth'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['endpoint'] = $endpoint;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2FusionAuth::from($response);
    }

    /**
     * Update the project OAuth2 GitHub configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2GitHub(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null, ?array $prompt = null): \Appwrite\Models\OAuth2Github
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/github'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;
        $apiParams['prompt'] = $prompt;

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

        return \Appwrite\Models\OAuth2Github::from($response);
    }

    /**
     * Update the project OAuth2 Gitlab configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Gitlab(?string $applicationId = null, ?string $secret = null, ?string $endpoint = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Gitlab
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/gitlab'
        );

        $apiParams = [];
        $apiParams['applicationId'] = $applicationId;
        $apiParams['secret'] = $secret;
        $apiParams['endpoint'] = $endpoint;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Gitlab::from($response);
    }

    /**
     * Update the project OAuth2 Google configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Google(?string $clientId = null, ?string $clientSecret = null, ?array $prompt = null, ?bool $enabled = null, ?array $nativeClientIds = null, ?bool $nativeEnabled = null): \Appwrite\Models\OAuth2Google
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/google'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['prompt'] = $prompt;
        $apiParams['enabled'] = $enabled;
        $apiParams['nativeClientIds'] = $nativeClientIds;
        $apiParams['nativeEnabled'] = $nativeEnabled;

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

        return \Appwrite\Models\OAuth2Google::from($response);
    }

    /**
     * Update the project OAuth2 Hugging Face configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2HuggingFace(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2HuggingFace
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/huggingface'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2HuggingFace::from($response);
    }

    /**
     * Update the project OAuth2 Instagram configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Instagram(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Instagram
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/instagram'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Instagram::from($response);
    }

    /**
     * Update the project OAuth2 Kakao configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Kakao(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null, ?array $prompt = null): \Appwrite\Models\OAuth2Kakao
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/kakao'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;
        $apiParams['prompt'] = $prompt;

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

        return \Appwrite\Models\OAuth2Kakao::from($response);
    }

    /**
     * Update the project OAuth2 Keycloak configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Keycloak(?string $clientId = null, ?string $clientSecret = null, ?string $endpoint = null, ?string $realmName = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Keycloak
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/keycloak'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['endpoint'] = $endpoint;
        $apiParams['realmName'] = $realmName;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Keycloak::from($response);
    }

    /**
     * Update the project OAuth2 Kick configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Kick(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Kick
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/kick'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Kick::from($response);
    }

    /**
     * Update the project OAuth2 LINE configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Line(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Line
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/line'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Line::from($response);
    }

    /**
     * Update the project OAuth2 Linear configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Linear(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Linear
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/linear'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Linear::from($response);
    }

    /**
     * Update the project OAuth2 Linkedin configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Linkedin(?string $clientId = null, ?string $primaryClientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Linkedin
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/linkedin'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['primaryClientSecret'] = $primaryClientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Linkedin::from($response);
    }

    /**
     * Update the project OAuth2 Microsoft configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Microsoft(?string $applicationId = null, ?string $applicationSecret = null, ?string $tenant = null, ?bool $enabled = null, ?array $prompt = null): \Appwrite\Models\OAuth2Microsoft
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/microsoft'
        );

        $apiParams = [];
        $apiParams['applicationId'] = $applicationId;
        $apiParams['applicationSecret'] = $applicationSecret;
        $apiParams['tenant'] = $tenant;
        $apiParams['enabled'] = $enabled;
        $apiParams['prompt'] = $prompt;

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

        return \Appwrite\Models\OAuth2Microsoft::from($response);
    }

    /**
     * Update the project OAuth2 Naver configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Naver(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Naver
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/naver'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Naver::from($response);
    }

    /**
     * Update the project OAuth2 Netlify configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Netlify(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Netlify
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/netlify'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Netlify::from($response);
    }

    /**
     * Update the project OAuth2 Notion configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Notion(?string $oauthClientId = null, ?string $oauthClientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Notion
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/notion'
        );

        $apiParams = [];
        $apiParams['oauthClientId'] = $oauthClientId;
        $apiParams['oauthClientSecret'] = $oauthClientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Notion::from($response);
    }

    /**
     * Update the project OAuth2 Oidc configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Oidc(?string $clientId = null, ?string $clientSecret = null, ?string $wellKnownURL = null, ?string $authorizationURL = null, ?string $tokenURL = null, ?string $userInfoURL = null, ?array $prompt = null, ?int $maxAge = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Oidc
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/oidc'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['wellKnownURL'] = $wellKnownURL;
        $apiParams['authorizationURL'] = $authorizationURL;
        $apiParams['tokenURL'] = $tokenURL;
        $apiParams['userInfoURL'] = $userInfoURL;
        $apiParams['prompt'] = $prompt;
        $apiParams['maxAge'] = $maxAge;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Oidc::from($response);
    }

    /**
     * Update the project OAuth2 Okta configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Okta(?string $clientId = null, ?string $clientSecret = null, ?string $domain = null, ?string $authorizationServerId = null, ?bool $enabled = null, ?array $prompt = null): \Appwrite\Models\OAuth2Okta
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/okta'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['domain'] = $domain;
        $apiParams['authorizationServerId'] = $authorizationServerId;
        $apiParams['enabled'] = $enabled;
        $apiParams['prompt'] = $prompt;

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

        return \Appwrite\Models\OAuth2Okta::from($response);
    }

    /**
     * Update the project OAuth2 Patreon configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Patreon(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Patreon
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/patreon'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Patreon::from($response);
    }

    /**
     * Update the project OAuth2 Paypal configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Paypal(?string $clientId = null, ?string $secretKey = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Paypal
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/paypal'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['secretKey'] = $secretKey;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Paypal::from($response);
    }

    /**
     * Update the project OAuth2 PaypalSandbox configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2PaypalSandbox(?string $clientId = null, ?string $secretKey = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Paypal
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/paypalSandbox'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['secretKey'] = $secretKey;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Paypal::from($response);
    }

    /**
     * Update the project OAuth2 Podio configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Podio(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Podio
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/podio'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Podio::from($response);
    }

    /**
     * Update the project OAuth2 Railway configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Railway(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Railway
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/railway'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Railway::from($response);
    }

    /**
     * Update the project OAuth2 Reddit configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Reddit(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Reddit
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/reddit'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Reddit::from($response);
    }

    /**
     * Update the project OAuth2 Resend configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Resend(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Resend
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/resend'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Resend::from($response);
    }

    /**
     * Update the project OAuth2 Roblox configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Roblox(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Roblox
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/roblox'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Roblox::from($response);
    }

    /**
     * Update the project OAuth2 Salesforce configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Salesforce(?string $customerKey = null, ?string $customerSecret = null, ?bool $enabled = null, ?array $prompt = null): \Appwrite\Models\OAuth2Salesforce
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/salesforce'
        );

        $apiParams = [];
        $apiParams['customerKey'] = $customerKey;
        $apiParams['customerSecret'] = $customerSecret;
        $apiParams['enabled'] = $enabled;
        $apiParams['prompt'] = $prompt;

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

        return \Appwrite\Models\OAuth2Salesforce::from($response);
    }

    /**
     * Update the project OAuth2 Slack configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Slack(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Slack
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/slack'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Slack::from($response);
    }

    /**
     * Update the project OAuth2 Spotify configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Spotify(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Spotify
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/spotify'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Spotify::from($response);
    }

    /**
     * Update the project OAuth2 Strava configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Strava(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Strava
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/strava'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Strava::from($response);
    }

    /**
     * Update the project OAuth2 Stripe configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Stripe(?string $clientId = null, ?string $apiSecretKey = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Stripe
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/stripe'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['apiSecretKey'] = $apiSecretKey;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Stripe::from($response);
    }

    /**
     * Update the project OAuth2 Supabase configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Supabase(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Supabase
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/supabase'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Supabase::from($response);
    }

    /**
     * Update the project OAuth2 TikTok configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2TikTok(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2TikTok
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/tiktok'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2TikTok::from($response);
    }

    /**
     * Update the project OAuth2 Tradeshift configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Tradeshift(?string $oauth2ClientId = null, ?string $oauth2ClientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Tradeshift
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/tradeshift'
        );

        $apiParams = [];
        $apiParams['oauth2ClientId'] = $oauth2ClientId;
        $apiParams['oauth2ClientSecret'] = $oauth2ClientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Tradeshift::from($response);
    }

    /**
     * Update the project OAuth2 Tradeshift Sandbox configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2TradeshiftSandbox(?string $oauth2ClientId = null, ?string $oauth2ClientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Tradeshift
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/tradeshiftBox'
        );

        $apiParams = [];
        $apiParams['oauth2ClientId'] = $oauth2ClientId;
        $apiParams['oauth2ClientSecret'] = $oauth2ClientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Tradeshift::from($response);
    }

    /**
     * Update the project OAuth2 Twitch configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Twitch(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Twitch
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/twitch'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Twitch::from($response);
    }

    /**
     * Update the project OAuth2 Vercel configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Vercel(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Vercel
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/vercel'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Vercel::from($response);
    }

    /**
     * Update the project OAuth2 Vipps MobilePay configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Vipps(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Vipps
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/vipps'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Vipps::from($response);
    }

    /**
     * Update the project OAuth2 Vipps MobilePay Sandbox configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2VippsSandbox(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Vipps
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/vippsSandbox'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Vipps::from($response);
    }

    /**
     * Update the project OAuth2 VK configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2VK(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2VK
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/vk'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2VK::from($response);
    }

    /**
     * Update the project OAuth2 Webflow configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Webflow(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Webflow
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/webflow'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Webflow::from($response);
    }

    /**
     * Update the project OAuth2 WordPress configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2WordPress(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2WordPress
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/wordpress'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2WordPress::from($response);
    }

    /**
     * Update the project OAuth2 WorkOS configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2WorkOS(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2WorkOS
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/workos'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2WorkOS::from($response);
    }

    /**
     * Update the project OAuth2 X configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2X(?string $customerKey = null, ?string $secretKey = null, ?bool $enabled = null): \Appwrite\Models\OAuth2X
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/x'
        );

        $apiParams = [];
        $apiParams['customerKey'] = $customerKey;
        $apiParams['secretKey'] = $secretKey;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2X::from($response);
    }

    /**
     * Update the project OAuth2 Yahoo configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Yahoo(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Yahoo
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/yahoo'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Yahoo::from($response);
    }

    /**
     * Update the project OAuth2 Yandex configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Yandex(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Yandex
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/yandex'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Yandex::from($response);
    }

    /**
     * Update the project OAuth2 Zoho configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Zoho(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null, ?array $prompt = null): \Appwrite\Models\OAuth2Zoho
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/zoho'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;
        $apiParams['prompt'] = $prompt;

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

        return \Appwrite\Models\OAuth2Zoho::from($response);
    }

    /**
     * Update the project OAuth2 Zoom configuration.
     *
     * @throws AppwriteException
     */
    public function updateOAuth2Zoom(?string $clientId = null, ?string $clientSecret = null, ?bool $enabled = null): \Appwrite\Models\OAuth2Zoom
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/oauth2/zoom'
        );

        $apiParams = [];
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\OAuth2Zoom::from($response);
    }

    /**
     * Get a single OAuth2 provider configuration. Credential fields (client
     * secret, p8 file, key/team IDs) are write-only and always returned empty.
     *
     * @throws AppwriteException
     */
    public function getOAuth2Provider(ProjectOAuthProviderId $providerId): \Appwrite\Models\OAuth2Github|\Appwrite\Models\OAuth2Discord|\Appwrite\Models\OAuth2Figma|\Appwrite\Models\OAuth2Dropbox|\Appwrite\Models\OAuth2Dailymotion|\Appwrite\Models\OAuth2Bitbucket|\Appwrite\Models\OAuth2Bitly|\Appwrite\Models\OAuth2Box|\Appwrite\Models\OAuth2Autodesk|\Appwrite\Models\OAuth2Google|\Appwrite\Models\OAuth2Zoom|\Appwrite\Models\OAuth2Zoho|\Appwrite\Models\OAuth2Yandex|\Appwrite\Models\OAuth2X|\Appwrite\Models\OAuth2WordPress|\Appwrite\Models\OAuth2Webflow|\Appwrite\Models\OAuth2Twitch|\Appwrite\Models\OAuth2Stripe|\Appwrite\Models\OAuth2Spotify|\Appwrite\Models\OAuth2Slack|\Appwrite\Models\OAuth2Podio|\Appwrite\Models\OAuth2Notion|\Appwrite\Models\OAuth2Salesforce|\Appwrite\Models\OAuth2Yahoo|\Appwrite\Models\OAuth2HuggingFace|\Appwrite\Models\OAuth2Instagram|\Appwrite\Models\OAuth2Patreon|\Appwrite\Models\OAuth2Strava|\Appwrite\Models\OAuth2VK|\Appwrite\Models\OAuth2Netlify|\Appwrite\Models\OAuth2Clerk|\Appwrite\Models\OAuth2Supabase|\Appwrite\Models\OAuth2Railway|\Appwrite\Models\OAuth2Reddit|\Appwrite\Models\OAuth2Vercel|\Appwrite\Models\OAuth2Atlassian|\Appwrite\Models\OAuth2Line|\Appwrite\Models\OAuth2Linear|\Appwrite\Models\OAuth2Roblox|\Appwrite\Models\OAuth2WorkOS|\Appwrite\Models\OAuth2Resend|\Appwrite\Models\OAuth2Bird|\Appwrite\Models\OAuth2Cloudflare|\Appwrite\Models\OAuth2Linkedin|\Appwrite\Models\OAuth2Disqus|\Appwrite\Models\OAuth2Amazon|\Appwrite\Models\OAuth2Etsy|\Appwrite\Models\OAuth2Facebook|\Appwrite\Models\OAuth2Tradeshift|\Appwrite\Models\OAuth2Paypal|\Appwrite\Models\OAuth2Gitlab|\Appwrite\Models\OAuth2Authentik|\Appwrite\Models\OAuth2Auth0|\Appwrite\Models\OAuth2FusionAuth|\Appwrite\Models\OAuth2Keycloak|\Appwrite\Models\OAuth2Oidc|\Appwrite\Models\OAuth2Apple|\Appwrite\Models\OAuth2Okta|\Appwrite\Models\OAuth2Kick|\Appwrite\Models\OAuth2Microsoft|\Appwrite\Models\OAuth2TikTok|\Appwrite\Models\OAuth2Kakao|\Appwrite\Models\OAuth2Naver|\Appwrite\Models\OAuth2Vipps
    {
        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath((string) $providerId)],
            '/project/oauth2/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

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

        if (($response['$id'] ?? null) === 'github') {
            return \Appwrite\Models\OAuth2Github::from($response);
        }

        if (($response['$id'] ?? null) === 'discord') {
            return \Appwrite\Models\OAuth2Discord::from($response);
        }

        if (($response['$id'] ?? null) === 'figma') {
            return \Appwrite\Models\OAuth2Figma::from($response);
        }

        if (($response['$id'] ?? null) === 'dropbox') {
            return \Appwrite\Models\OAuth2Dropbox::from($response);
        }

        if (($response['$id'] ?? null) === 'dailymotion') {
            return \Appwrite\Models\OAuth2Dailymotion::from($response);
        }

        if (($response['$id'] ?? null) === 'bitbucket') {
            return \Appwrite\Models\OAuth2Bitbucket::from($response);
        }

        if (($response['$id'] ?? null) === 'bitly') {
            return \Appwrite\Models\OAuth2Bitly::from($response);
        }

        if (($response['$id'] ?? null) === 'box') {
            return \Appwrite\Models\OAuth2Box::from($response);
        }

        if (($response['$id'] ?? null) === 'autodesk') {
            return \Appwrite\Models\OAuth2Autodesk::from($response);
        }

        if (($response['$id'] ?? null) === 'google') {
            return \Appwrite\Models\OAuth2Google::from($response);
        }

        if (($response['$id'] ?? null) === 'zoom') {
            return \Appwrite\Models\OAuth2Zoom::from($response);
        }

        if (($response['$id'] ?? null) === 'zoho') {
            return \Appwrite\Models\OAuth2Zoho::from($response);
        }

        if (($response['$id'] ?? null) === 'yandex') {
            return \Appwrite\Models\OAuth2Yandex::from($response);
        }

        if (($response['$id'] ?? null) === 'x') {
            return \Appwrite\Models\OAuth2X::from($response);
        }

        if (($response['$id'] ?? null) === 'wordpress') {
            return \Appwrite\Models\OAuth2WordPress::from($response);
        }

        if (($response['$id'] ?? null) === 'webflow') {
            return \Appwrite\Models\OAuth2Webflow::from($response);
        }

        if (($response['$id'] ?? null) === 'twitch') {
            return \Appwrite\Models\OAuth2Twitch::from($response);
        }

        if (($response['$id'] ?? null) === 'stripe') {
            return \Appwrite\Models\OAuth2Stripe::from($response);
        }

        if (($response['$id'] ?? null) === 'spotify') {
            return \Appwrite\Models\OAuth2Spotify::from($response);
        }

        if (($response['$id'] ?? null) === 'slack') {
            return \Appwrite\Models\OAuth2Slack::from($response);
        }

        if (($response['$id'] ?? null) === 'podio') {
            return \Appwrite\Models\OAuth2Podio::from($response);
        }

        if (($response['$id'] ?? null) === 'notion') {
            return \Appwrite\Models\OAuth2Notion::from($response);
        }

        if (($response['$id'] ?? null) === 'salesforce') {
            return \Appwrite\Models\OAuth2Salesforce::from($response);
        }

        if (($response['$id'] ?? null) === 'yahoo') {
            return \Appwrite\Models\OAuth2Yahoo::from($response);
        }

        if (($response['$id'] ?? null) === 'huggingface') {
            return \Appwrite\Models\OAuth2HuggingFace::from($response);
        }

        if (($response['$id'] ?? null) === 'instagram') {
            return \Appwrite\Models\OAuth2Instagram::from($response);
        }

        if (($response['$id'] ?? null) === 'patreon') {
            return \Appwrite\Models\OAuth2Patreon::from($response);
        }

        if (($response['$id'] ?? null) === 'strava') {
            return \Appwrite\Models\OAuth2Strava::from($response);
        }

        if (($response['$id'] ?? null) === 'vk') {
            return \Appwrite\Models\OAuth2VK::from($response);
        }

        if (($response['$id'] ?? null) === 'netlify') {
            return \Appwrite\Models\OAuth2Netlify::from($response);
        }

        if (($response['$id'] ?? null) === 'clerk') {
            return \Appwrite\Models\OAuth2Clerk::from($response);
        }

        if (($response['$id'] ?? null) === 'supabase') {
            return \Appwrite\Models\OAuth2Supabase::from($response);
        }

        if (($response['$id'] ?? null) === 'railway') {
            return \Appwrite\Models\OAuth2Railway::from($response);
        }

        if (($response['$id'] ?? null) === 'reddit') {
            return \Appwrite\Models\OAuth2Reddit::from($response);
        }

        if (($response['$id'] ?? null) === 'vercel') {
            return \Appwrite\Models\OAuth2Vercel::from($response);
        }

        if (($response['$id'] ?? null) === 'atlassian') {
            return \Appwrite\Models\OAuth2Atlassian::from($response);
        }

        if (($response['$id'] ?? null) === 'line') {
            return \Appwrite\Models\OAuth2Line::from($response);
        }

        if (($response['$id'] ?? null) === 'linear') {
            return \Appwrite\Models\OAuth2Linear::from($response);
        }

        if (($response['$id'] ?? null) === 'roblox') {
            return \Appwrite\Models\OAuth2Roblox::from($response);
        }

        if (($response['$id'] ?? null) === 'workos') {
            return \Appwrite\Models\OAuth2WorkOS::from($response);
        }

        if (($response['$id'] ?? null) === 'resend') {
            return \Appwrite\Models\OAuth2Resend::from($response);
        }

        if (($response['$id'] ?? null) === 'bird') {
            return \Appwrite\Models\OAuth2Bird::from($response);
        }

        if (($response['$id'] ?? null) === 'cloudflare') {
            return \Appwrite\Models\OAuth2Cloudflare::from($response);
        }

        if (($response['$id'] ?? null) === 'linkedin') {
            return \Appwrite\Models\OAuth2Linkedin::from($response);
        }

        if (($response['$id'] ?? null) === 'disqus') {
            return \Appwrite\Models\OAuth2Disqus::from($response);
        }

        if (($response['$id'] ?? null) === 'amazon') {
            return \Appwrite\Models\OAuth2Amazon::from($response);
        }

        if (($response['$id'] ?? null) === 'etsy') {
            return \Appwrite\Models\OAuth2Etsy::from($response);
        }

        if (($response['$id'] ?? null) === 'facebook') {
            return \Appwrite\Models\OAuth2Facebook::from($response);
        }

        if (($response['$id'] ?? null) === 'tradeshift') {
            return \Appwrite\Models\OAuth2Tradeshift::from($response);
        }

        if (($response['$id'] ?? null) === 'tradeshiftBox') {
            return \Appwrite\Models\OAuth2Tradeshift::from($response);
        }

        if (($response['$id'] ?? null) === 'paypal') {
            return \Appwrite\Models\OAuth2Paypal::from($response);
        }

        if (($response['$id'] ?? null) === 'paypalSandbox') {
            return \Appwrite\Models\OAuth2Paypal::from($response);
        }

        if (($response['$id'] ?? null) === 'gitlab') {
            return \Appwrite\Models\OAuth2Gitlab::from($response);
        }

        if (($response['$id'] ?? null) === 'authentik') {
            return \Appwrite\Models\OAuth2Authentik::from($response);
        }

        if (($response['$id'] ?? null) === 'auth0') {
            return \Appwrite\Models\OAuth2Auth0::from($response);
        }

        if (($response['$id'] ?? null) === 'fusionauth') {
            return \Appwrite\Models\OAuth2FusionAuth::from($response);
        }

        if (($response['$id'] ?? null) === 'keycloak') {
            return \Appwrite\Models\OAuth2Keycloak::from($response);
        }

        if (($response['$id'] ?? null) === 'oidc') {
            return \Appwrite\Models\OAuth2Oidc::from($response);
        }

        if (($response['$id'] ?? null) === 'apple') {
            return \Appwrite\Models\OAuth2Apple::from($response);
        }

        if (($response['$id'] ?? null) === 'okta') {
            return \Appwrite\Models\OAuth2Okta::from($response);
        }

        if (($response['$id'] ?? null) === 'kick') {
            return \Appwrite\Models\OAuth2Kick::from($response);
        }

        if (($response['$id'] ?? null) === 'microsoft') {
            return \Appwrite\Models\OAuth2Microsoft::from($response);
        }

        if (($response['$id'] ?? null) === 'tiktok') {
            return \Appwrite\Models\OAuth2TikTok::from($response);
        }

        if (($response['$id'] ?? null) === 'kakao') {
            return \Appwrite\Models\OAuth2Kakao::from($response);
        }

        if (($response['$id'] ?? null) === 'naver') {
            return \Appwrite\Models\OAuth2Naver::from($response);
        }

        if (($response['$id'] ?? null) === 'vipps') {
            return \Appwrite\Models\OAuth2Vipps::from($response);
        }

        if (($response['$id'] ?? null) === 'vippsSandbox') {
            return \Appwrite\Models\OAuth2Vipps::from($response);
        }

        throw new \UnexpectedValueException('Unable to match response to any expected response model.');
    }

    /**
     * Delete all passwords in the project, forcing every user to reset their
     * password. Any password set before this request stops working for email and
     * password sign-in immediately: signing in returns a
     * `user_password_reset_required` error until the user sets a new password
     * through password recovery, or until a new password is set for them with the
     * Users API. Existing sessions are not affected; call the delete sessions
     * endpoint to sign users out as well. Users without a password and API keys
     * are not affected by this action.
     *
     * @throws AppwriteException
     */
    public function deletePasswords(): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/passwords'
        );

        $apiParams = [];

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

    /**
     * Get a list of all platforms in the project. This endpoint returns an array
     * of all platforms and their configurations.
     *
     * @throws AppwriteException
     */
    public function listPlatforms(?array $queries = null, ?bool $total = null): \Appwrite\Models\PlatformList
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/platforms'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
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

        return \Appwrite\Models\PlatformList::from($response);
    }

    /**
     * Create a new Android platform for your project. Use this endpoint to
     * register a new Android platform where your users will run your application
     * which will interact with the Appwrite API.
     *
     * @throws AppwriteException
     */
    public function createAndroidPlatform(string $platformId, string $name, string $applicationId, ?array $fingerprints = null): \Appwrite\Models\PlatformAndroid
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/platforms/android'
        );

        $apiParams = [];
        $apiParams['platformId'] = $platformId;
        $apiParams['name'] = $name;
        $apiParams['applicationId'] = $applicationId;

        if (!is_null($fingerprints)) {
            $apiParams['fingerprints'] = $fingerprints;
        }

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

        return \Appwrite\Models\PlatformAndroid::from($response);
    }

    /**
     * Update an Android platform by its unique ID. Use this endpoint to update
     * the platform's name, application ID or signing certificate fingerprints.
     *
     * @throws AppwriteException
     */
    public function updateAndroidPlatform(string $platformId, string $name, string $applicationId, ?array $fingerprints = null): \Appwrite\Models\PlatformAndroid
    {
        if ($platformId === '') {
            throw new AppwriteException('Missing required parameter: "platformId"');
        }

        $apiPath = str_replace(
            ['{platformId}'],
            [self::encodePath($platformId)],
            '/project/platforms/android/{platformId}'
        );

        $apiParams = [];
        $apiParams['platformId'] = $platformId;
        $apiParams['name'] = $name;
        $apiParams['applicationId'] = $applicationId;
        $apiParams['fingerprints'] = $fingerprints;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\PlatformAndroid::from($response);
    }

    /**
     * Create a new Apple platform for your project. Use this endpoint to register
     * a new Apple platform where your users will run your application which will
     * interact with the Appwrite API.
     *
     * @throws AppwriteException
     */
    public function createApplePlatform(string $platformId, string $name, string $bundleIdentifier): \Appwrite\Models\PlatformApple
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/platforms/apple'
        );

        $apiParams = [];
        $apiParams['platformId'] = $platformId;
        $apiParams['name'] = $name;
        $apiParams['bundleIdentifier'] = $bundleIdentifier;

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

        return \Appwrite\Models\PlatformApple::from($response);
    }

    /**
     * Update an Apple platform by its unique ID. Use this endpoint to update the
     * platform's name or bundle identifier.
     *
     * @throws AppwriteException
     */
    public function updateApplePlatform(string $platformId, string $name, string $bundleIdentifier): \Appwrite\Models\PlatformApple
    {
        if ($platformId === '') {
            throw new AppwriteException('Missing required parameter: "platformId"');
        }

        $apiPath = str_replace(
            ['{platformId}'],
            [self::encodePath($platformId)],
            '/project/platforms/apple/{platformId}'
        );

        $apiParams = [];
        $apiParams['platformId'] = $platformId;
        $apiParams['name'] = $name;
        $apiParams['bundleIdentifier'] = $bundleIdentifier;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\PlatformApple::from($response);
    }

    /**
     * Create a new Linux platform for your project. Use this endpoint to register
     * a new Linux platform where your users will run your application which will
     * interact with the Appwrite API.
     *
     * @throws AppwriteException
     */
    public function createLinuxPlatform(string $platformId, string $name, string $packageName): \Appwrite\Models\PlatformLinux
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/platforms/linux'
        );

        $apiParams = [];
        $apiParams['platformId'] = $platformId;
        $apiParams['name'] = $name;
        $apiParams['packageName'] = $packageName;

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

        return \Appwrite\Models\PlatformLinux::from($response);
    }

    /**
     * Update a Linux platform by its unique ID. Use this endpoint to update the
     * platform's name or package name.
     *
     * @throws AppwriteException
     */
    public function updateLinuxPlatform(string $platformId, string $name, string $packageName): \Appwrite\Models\PlatformLinux
    {
        if ($platformId === '') {
            throw new AppwriteException('Missing required parameter: "platformId"');
        }

        $apiPath = str_replace(
            ['{platformId}'],
            [self::encodePath($platformId)],
            '/project/platforms/linux/{platformId}'
        );

        $apiParams = [];
        $apiParams['platformId'] = $platformId;
        $apiParams['name'] = $name;
        $apiParams['packageName'] = $packageName;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\PlatformLinux::from($response);
    }

    /**
     * Create a new web platform for your project. Use this endpoint to register a
     * new platform where your users will run your application which will interact
     * with the Appwrite API.
     *
     * @throws AppwriteException
     */
    public function createWebPlatform(string $platformId, string $name, string $hostname): \Appwrite\Models\PlatformWeb
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/platforms/web'
        );

        $apiParams = [];
        $apiParams['platformId'] = $platformId;
        $apiParams['name'] = $name;
        $apiParams['hostname'] = $hostname;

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

        return \Appwrite\Models\PlatformWeb::from($response);
    }

    /**
     * Update a web platform by its unique ID. Use this endpoint to update the
     * platform's name or hostname.
     *
     * @throws AppwriteException
     */
    public function updateWebPlatform(string $platformId, string $name, string $hostname): \Appwrite\Models\PlatformWeb
    {
        if ($platformId === '') {
            throw new AppwriteException('Missing required parameter: "platformId"');
        }

        $apiPath = str_replace(
            ['{platformId}'],
            [self::encodePath($platformId)],
            '/project/platforms/web/{platformId}'
        );

        $apiParams = [];
        $apiParams['platformId'] = $platformId;
        $apiParams['name'] = $name;
        $apiParams['hostname'] = $hostname;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\PlatformWeb::from($response);
    }

    /**
     * Create a new Windows platform for your project. Use this endpoint to
     * register a new Windows platform where your users will run your application
     * which will interact with the Appwrite API.
     *
     * @throws AppwriteException
     */
    public function createWindowsPlatform(string $platformId, string $name, string $packageIdentifierName): \Appwrite\Models\PlatformWindows
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/platforms/windows'
        );

        $apiParams = [];
        $apiParams['platformId'] = $platformId;
        $apiParams['name'] = $name;
        $apiParams['packageIdentifierName'] = $packageIdentifierName;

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

        return \Appwrite\Models\PlatformWindows::from($response);
    }

    /**
     * Update a Windows platform by its unique ID. Use this endpoint to update the
     * platform's name or package identifier name.
     *
     * @throws AppwriteException
     */
    public function updateWindowsPlatform(string $platformId, string $name, string $packageIdentifierName): \Appwrite\Models\PlatformWindows
    {
        if ($platformId === '') {
            throw new AppwriteException('Missing required parameter: "platformId"');
        }

        $apiPath = str_replace(
            ['{platformId}'],
            [self::encodePath($platformId)],
            '/project/platforms/windows/{platformId}'
        );

        $apiParams = [];
        $apiParams['platformId'] = $platformId;
        $apiParams['name'] = $name;
        $apiParams['packageIdentifierName'] = $packageIdentifierName;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\PlatformWindows::from($response);
    }

    /**
     * Get a platform by its unique ID. This endpoint returns the platform's
     * details, including its name, type, and key configurations.
     *
     * @throws AppwriteException
     */
    public function getPlatform(string $platformId): \Appwrite\Models\PlatformWeb|\Appwrite\Models\PlatformApple|\Appwrite\Models\PlatformAndroid|\Appwrite\Models\PlatformWindows|\Appwrite\Models\PlatformLinux
    {
        if ($platformId === '') {
            throw new AppwriteException('Missing required parameter: "platformId"');
        }

        $apiPath = str_replace(
            ['{platformId}'],
            [self::encodePath($platformId)],
            '/project/platforms/{platformId}'
        );

        $apiParams = [];
        $apiParams['platformId'] = $platformId;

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

        if (($response['type'] ?? null) === 'web') {
            return \Appwrite\Models\PlatformWeb::from($response);
        }

        if (($response['type'] ?? null) === 'apple') {
            return \Appwrite\Models\PlatformApple::from($response);
        }

        if (($response['type'] ?? null) === 'android') {
            return \Appwrite\Models\PlatformAndroid::from($response);
        }

        if (($response['type'] ?? null) === 'windows') {
            return \Appwrite\Models\PlatformWindows::from($response);
        }

        if (($response['type'] ?? null) === 'linux') {
            return \Appwrite\Models\PlatformLinux::from($response);
        }

        throw new \UnexpectedValueException('Unable to match response to any expected response model.');
    }

    /**
     * Delete a platform by its unique ID. This endpoint removes the platform and
     * all its configurations from the project.
     *
     * @throws AppwriteException
     */
    public function deletePlatform(string $platformId): string
    {
        if ($platformId === '') {
            throw new AppwriteException('Missing required parameter: "platformId"');
        }

        $apiPath = str_replace(
            ['{platformId}'],
            [self::encodePath($platformId)],
            '/project/platforms/{platformId}'
        );

        $apiParams = [];
        $apiParams['platformId'] = $platformId;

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

    /**
     * Get a list of all project policies and their current configuration.
     *
     * @throws AppwriteException
     */
    public function listPolicies(?array $queries = null, ?bool $total = null): \Appwrite\Models\PolicyList
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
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

        return \Appwrite\Models\PolicyList::from($response);
    }

    /**
     * Update whether account devices are enabled for the project. When enabled, a
     * browser can create an account device that holds multiple sessions and
     * switch between them. When disabled, account devices can no longer be
     * created, so each browser is limited to a single active session.
     *
     * @throws AppwriteException
     */
    public function updateAccountDevicesPolicy(bool $enabled): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/account-devices'
        );

        $apiParams = [];
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Configures if aliased emails such as subaddresses and emails with suffixes
     * are denied during new users sign-ups and email updates.
     *
     * @throws AppwriteException
     */
    public function updateDenyAliasedEmailPolicy(bool $enabled): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/deny-aliased-email'
        );

        $apiParams = [];
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Configures if only corporate email addresses (non-free and non-disposable
     * domains) are allowed during new user sign-ups and email updates.
     *
     * @throws AppwriteException
     */
    public function updateDenyCorporateEmailPolicy(bool $enabled): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/deny-corporate-email'
        );

        $apiParams = [];
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Configures if disposable emails from known temporary domains are denied
     * during new users sign-ups and email updates.
     *
     * @throws AppwriteException
     */
    public function updateDenyDisposableEmailPolicy(bool $enabled): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/deny-disposable-email'
        );

        $apiParams = [];
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Configures if emails from free providers such as Gmail or Yahoo are denied
     * during new users sign-ups and email updates.
     *
     * @throws AppwriteException
     */
    public function updateDenyFreeEmailPolicy(bool $enabled): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/deny-free-email'
        );

        $apiParams = [];
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Configures if guests, connections without a signed-in user, may subscribe
     * to realtime channels. When enabled, a guest can still connect and sign in
     * over the connection, but cannot subscribe until it does.
     *
     * @throws AppwriteException
     */
    public function updateDenyRealtimeGuestsPolicy(bool $enabled): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/deny-realtime-guests'
        );

        $apiParams = [];
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Updating this policy allows you to control if team members can see other
     * members information. When enabled, all team members can see ID, name,
     * email, phone number, and MFA status of other members..
     *
     * @throws AppwriteException
     */
    public function updateMembershipPrivacyPolicy(?bool $userId = null, ?bool $userEmail = null, ?bool $userPhone = null, ?bool $userName = null, ?bool $userMFA = null, ?bool $userAccessedAt = null): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/membership-privacy'
        );

        $apiParams = [];

        if (!is_null($userId)) {
            $apiParams['userId'] = $userId;
        }

        if (!is_null($userEmail)) {
            $apiParams['userEmail'] = $userEmail;
        }

        if (!is_null($userPhone)) {
            $apiParams['userPhone'] = $userPhone;
        }

        if (!is_null($userName)) {
            $apiParams['userName'] = $userName;
        }

        if (!is_null($userMFA)) {
            $apiParams['userMFA'] = $userMFA;
        }

        if (!is_null($userAccessedAt)) {
            $apiParams['userAccessedAt'] = $userAccessedAt;
        }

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Updating this policy allows you to control which factors users can use to
     * complete an MFA challenge. Disabled factors cannot be used to create a
     * challenge and are reported as unavailable when listing factors. The custom
     * factor is disabled by default; enable it to deliver challenge codes through
     * your own channel. Recovery codes always remain available as a fallback.
     *
     * @throws AppwriteException
     */
    public function updateMFAFactorsPolicy(?bool $totp = null, ?bool $email = null, ?bool $phone = null, ?bool $custom = null): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/mfa-factors'
        );

        $apiParams = [];

        if (!is_null($totp)) {
            $apiParams['totp'] = $totp;
        }

        if (!is_null($email)) {
            $apiParams['email'] = $email;
        }

        if (!is_null($phone)) {
            $apiParams['phone'] = $phone;
        }

        if (!is_null($custom)) {
            $apiParams['custom'] = $custom;
        }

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Set the relying party ID passkeys are bound to: the domain of your
     * application. Passkeys work on the project's web platforms on that domain or
     * its subdomains, and on the domain itself for Apple apps. A localhost web
     * platform enables passkeys for local development without a relying party ID.
     * The relying party ID cannot change while users have passkeys, and any
     * change invalidates ceremonies in progress.
     *
     * @throws AppwriteException
     */
    public function updatePasskeyPolicy(string $rpId): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/passkey'
        );

        $apiParams = [];
        $apiParams['rpId'] = $rpId;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Updating this policy allows you to control if new passwords are checked
     * against most common passwords dictionary. When enabled, and user changes
     * their password, password must not be contained in the dictionary.
     *
     * Custom denyList entries use case-sensitive equality and apply only while
     * this policy is enabled. Omit denyList or pass null to preserve it, pass an
     * array to replace it, or pass [] to clear it. Entries are stored without
     * trimming or deduplication. Existing passwords remain valid for sign-in and
     * password confirmation. The combined serialized project authentication
     * configuration must fit within 16,384 characters, even when each list meets
     * its entry limits.
     *
     * @throws AppwriteException
     */
    public function updatePasswordDictionaryPolicy(bool $enabled, ?array $denyList = null): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/password-dictionary'
        );

        $apiParams = [];
        $apiParams['enabled'] = $enabled;
        $apiParams['denyList'] = $denyList;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Updates one of password strength policies. Based on total length
     * configured, previous password hashes are stored, and users cannot choose a
     * new password that is already stored in the passwird history list, when
     * updating an user password, or setting new one through password recovery.
     *
     * Keep in mind, while password history policy is disabled, the history is not
     * being stored. Enabling the policy will not have any history on existing
     * users, and it will only start to collect and enforce the policy on password
     * changes since the policy is enabled.
     *
     * @throws AppwriteException
     */
    public function updatePasswordHistoryPolicy(?int $total): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/password-history'
        );

        $apiParams = [];
        $apiParams['total'] = $total;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Updating this policy allows you to control if password strength is checked
     * against personal data. When enabled, and user sets or changes their
     * password, the password must not contain user ID, name, email or phone
     * number.
     *
     * Custom denyList entries use case-insensitive substring matching and apply
     * only while this policy is enabled. Omit denyList or pass null to preserve
     * it, pass an array to replace it, or pass [] to clear it. Entries are stored
     * without trimming or deduplication. Existing passwords remain valid for
     * sign-in and password confirmation. The combined serialized project
     * authentication configuration must fit within 16,384 characters, even when
     * each list meets its entry limits.
     * Password recovery also checks the recovered user profile, closing the
     * previous gap in profile-based personal-data validation.
     *
     * @throws AppwriteException
     */
    public function updatePasswordPersonalDataPolicy(bool $enabled, ?array $denyList = null): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/password-personal-data'
        );

        $apiParams = [];
        $apiParams['enabled'] = $enabled;
        $apiParams['denyList'] = $denyList;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Updating this policy allows you to control if passwords are checked against
     * the Have I Been Pwned breach database. When enabled, every password a user
     * signs up, signs in or resets with is checked and the result is recorded on
     * the user as `passwordPwned`. On its own the policy only records. Enable
     * `users` to reject a breached password when a user signs up or sets a new
     * password, and `sessions` to refuse a sign-in with a breached password until
     * it is reset. Only the first five characters of the password hash are ever
     * shared with the service. Options left out keep their current value.
     *
     * @throws AppwriteException
     */
    public function updatePasswordPwnedPolicy(?bool $enabled = null, ?bool $sessions = null, ?bool $users = null): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/password-pwned'
        );

        $apiParams = [];

        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }

        if (!is_null($sessions)) {
            $apiParams['sessions'] = $sessions;
        }

        if (!is_null($users)) {
            $apiParams['users'] = $users;
        }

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Require a password reset when an email/password sign-in uses a password
     * older than the configured maximum age. Options left out keep their current
     * value.
     *
     * @throws AppwriteException
     */
    public function updatePasswordRotationPolicy(?bool $enabled = null, ?int $maxAge = null): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/password-rotation'
        );

        $apiParams = [];

        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }

        if (!is_null($maxAge)) {
            $apiParams['maxAge'] = $maxAge;
        }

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Update the password strength requirements for users in the project.
     *
     * @throws AppwriteException
     */
    public function updatePasswordStrengthPolicy(?int $min = null, ?bool $uppercase = null, ?bool $lowercase = null, ?bool $number = null, ?bool $symbols = null): \Appwrite\Models\PolicyPasswordStrength
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/password-strength'
        );

        $apiParams = [];

        if (!is_null($min)) {
            $apiParams['min'] = $min;
        }

        if (!is_null($uppercase)) {
            $apiParams['uppercase'] = $uppercase;
        }

        if (!is_null($lowercase)) {
            $apiParams['lowercase'] = $lowercase;
        }

        if (!is_null($number)) {
            $apiParams['number'] = $number;
        }

        if (!is_null($symbols)) {
            $apiParams['symbols'] = $symbols;
        }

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

        return \Appwrite\Models\PolicyPasswordStrength::from($response);
    }

    /**
     * Updating this policy allows you to control if email alert is sent upon
     * session creation. When enabled, and user signs into their account, they
     * will be sent an email notification. There is an exception, the first
     * session after a new sign up does not trigger an alert, even if the policy
     * is enabled.
     *
     * @throws AppwriteException
     */
    public function updateSessionAlertPolicy(bool $enabled): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/session-alert'
        );

        $apiParams = [];
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Update maximum duration how long sessions created within a project should
     * stay active for.
     *
     * @throws AppwriteException
     */
    public function updateSessionDurationPolicy(int $duration): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/session-duration'
        );

        $apiParams = [];
        $apiParams['duration'] = $duration;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Updating this policy allows you to control if existing sessions should be
     * invalidated when a password of a user is changed. When enabled, and user
     * changes their password, they will be logged out of all their devices.
     *
     * @throws AppwriteException
     */
    public function updateSessionInvalidationPolicy(bool $enabled): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/session-invalidation'
        );

        $apiParams = [];
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Update the maximum number of sessions allowed per user. When the limit is
     * hit, the oldest session will be deleted to make room for new one.
     *
     * @throws AppwriteException
     */
    public function updateSessionLimitPolicy(int $total): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/session-limit'
        );

        $apiParams = [];
        $apiParams['total'] = $total;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Update the maximum number of users in the project. When the limit is hit or
     * amount of existing users already exceeded the limit, all users remain
     * active, but new user sign up will be prohibited.
     *
     * @throws AppwriteException
     */
    public function updateUserLimitPolicy(?int $total): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/policies/user-limit'
        );

        $apiParams = [];
        $apiParams['total'] = $total;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Get a policy by its unique ID. This endpoint returns the current
     * configuration for the requested project policy.
     *
     * @throws AppwriteException
     */
    public function getPolicy(ProjectPolicyId $policyId): \Appwrite\Models\PolicyPasswordDictionary|\Appwrite\Models\PolicyPasswordHistory|\Appwrite\Models\PolicyPasswordStrength|\Appwrite\Models\PolicyPasswordPersonalData|\Appwrite\Models\PolicyPasswordPwned|\Appwrite\Models\PolicyPasswordRotation|\Appwrite\Models\PolicySessionAlert|\Appwrite\Models\PolicySessionDuration|\Appwrite\Models\PolicySessionInvalidation|\Appwrite\Models\PolicySessionLimit|\Appwrite\Models\PolicyUserLimit|\Appwrite\Models\PolicyMembershipPrivacy|\Appwrite\Models\PolicyMfaFactors|\Appwrite\Models\PolicyDenyAliasedEmail|\Appwrite\Models\PolicyDenyDisposableEmail|\Appwrite\Models\PolicyDenyFreeEmail|\Appwrite\Models\PolicyDenyCorporateEmail|\Appwrite\Models\PolicyDenyRealtimeGuests|\Appwrite\Models\PolicyPasskey|\Appwrite\Models\PolicyAccountDevices|\Appwrite\Models\PolicyAiData
    {
        $apiPath = str_replace(
            ['{policyId}'],
            [self::encodePath((string) $policyId)],
            '/project/policies/{policyId}'
        );

        $apiParams = [];
        $apiParams['policyId'] = $policyId;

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

        if (($response['$id'] ?? null) === 'password-dictionary') {
            return \Appwrite\Models\PolicyPasswordDictionary::from($response);
        }

        if (($response['$id'] ?? null) === 'password-history') {
            return \Appwrite\Models\PolicyPasswordHistory::from($response);
        }

        if (($response['$id'] ?? null) === 'password-strength') {
            return \Appwrite\Models\PolicyPasswordStrength::from($response);
        }

        if (($response['$id'] ?? null) === 'password-personal-data') {
            return \Appwrite\Models\PolicyPasswordPersonalData::from($response);
        }

        if (($response['$id'] ?? null) === 'password-pwned') {
            return \Appwrite\Models\PolicyPasswordPwned::from($response);
        }

        if (($response['$id'] ?? null) === 'password-rotation') {
            return \Appwrite\Models\PolicyPasswordRotation::from($response);
        }

        if (($response['$id'] ?? null) === 'session-alert') {
            return \Appwrite\Models\PolicySessionAlert::from($response);
        }

        if (($response['$id'] ?? null) === 'session-duration') {
            return \Appwrite\Models\PolicySessionDuration::from($response);
        }

        if (($response['$id'] ?? null) === 'session-invalidation') {
            return \Appwrite\Models\PolicySessionInvalidation::from($response);
        }

        if (($response['$id'] ?? null) === 'session-limit') {
            return \Appwrite\Models\PolicySessionLimit::from($response);
        }

        if (($response['$id'] ?? null) === 'user-limit') {
            return \Appwrite\Models\PolicyUserLimit::from($response);
        }

        if (($response['$id'] ?? null) === 'membership-privacy') {
            return \Appwrite\Models\PolicyMembershipPrivacy::from($response);
        }

        if (($response['$id'] ?? null) === 'mfa-factors') {
            return \Appwrite\Models\PolicyMfaFactors::from($response);
        }

        if (($response['$id'] ?? null) === 'deny-aliased-email') {
            return \Appwrite\Models\PolicyDenyAliasedEmail::from($response);
        }

        if (($response['$id'] ?? null) === 'deny-disposable-email') {
            return \Appwrite\Models\PolicyDenyDisposableEmail::from($response);
        }

        if (($response['$id'] ?? null) === 'deny-free-email') {
            return \Appwrite\Models\PolicyDenyFreeEmail::from($response);
        }

        if (($response['$id'] ?? null) === 'deny-corporate-email') {
            return \Appwrite\Models\PolicyDenyCorporateEmail::from($response);
        }

        if (($response['$id'] ?? null) === 'deny-realtime-guests') {
            return \Appwrite\Models\PolicyDenyRealtimeGuests::from($response);
        }

        if (($response['$id'] ?? null) === 'passkey') {
            return \Appwrite\Models\PolicyPasskey::from($response);
        }

        if (($response['$id'] ?? null) === 'account-devices') {
            return \Appwrite\Models\PolicyAccountDevices::from($response);
        }

        if (($response['$id'] ?? null) === 'ai-data') {
            return \Appwrite\Models\PolicyAiData::from($response);
        }

        throw new \UnexpectedValueException('Unable to match response to any expected response model.');
    }

    /**
     * Get the project preferences. Preferences are a key-value object stored on
     * the project for anyone working on it.
     *
     * @throws AppwriteException
     */
    public function getPrefs(): \Appwrite\Models\Preferences
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/prefs'
        );

        $apiParams = [];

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

        return \Appwrite\Models\Preferences::from($response);
    }

    /**
     * Update the project preferences. The object you pass is stored as is and
     * replaces any previous value. The maximum allowed prefs size is 64kB and
     * throws an error if exceeded.
     *
     * @throws AppwriteException
     */
    public function updatePrefs(array $prefs): \Appwrite\Models\Preferences
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/prefs'
        );

        $apiParams = [];
        $apiParams['prefs'] = $prefs;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\Preferences::from($response);
    }

    /**
     * Update properties of a specific protocol. Use this endpoint to enable or
     * disable a protocol in your project.
     *
     * @throws AppwriteException
     */
    public function updateProtocol(ProjectProtocolId $protocolId, bool $enabled): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            ['{protocolId}'],
            [self::encodePath((string) $protocolId)],
            '/project/protocols/{protocolId}'
        );

        $apiParams = [];
        $apiParams['protocolId'] = $protocolId;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Update properties of a specific service. Use this endpoint to enable or
     * disable a service in your project.
     *
     * @throws AppwriteException
     */
    public function updateService(ProjectServiceId $serviceId, bool $enabled): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            ['{serviceId}'],
            [self::encodePath((string) $serviceId)],
            '/project/services/{serviceId}'
        );

        $apiParams = [];
        $apiParams['serviceId'] = $serviceId;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Delete all sessions in the project. Any session created before this request
     * will be invalidated immediately: users will be signed out of every active
     * client (web, mobile, server SDKs, JWTs), and will be able to sign in again
     * afterwards. API keys are not affected by this action.
     *
     * @throws AppwriteException
     */
    public function deleteSessions(): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/sessions'
        );

        $apiParams = [];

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

    /**
     * Update the SMTP configuration for your project. Use this endpoint to
     * configure your project's SMTP provider with your custom settings for
     * sending transactional emails.
     *
     * @throws AppwriteException
     */
    public function updateSMTP(?string $host = null, ?int $port = null, ?string $username = null, ?string $password = null, ?string $senderEmail = null, ?string $senderName = null, ?string $replyToEmail = null, ?string $replyToName = null, ?ProjectSMTPSecure $secure = null, ?bool $enabled = null): \Appwrite\Models\Project
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/smtp'
        );

        $apiParams = [];
        $apiParams['host'] = $host;
        $apiParams['port'] = $port;
        $apiParams['username'] = $username;
        $apiParams['password'] = $password;
        $apiParams['senderEmail'] = $senderEmail;
        $apiParams['senderName'] = $senderName;
        $apiParams['replyToEmail'] = $replyToEmail;
        $apiParams['replyToName'] = $replyToName;
        $apiParams['secure'] = $secure;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Project::from($response);
    }

    /**
     * Send a test email to verify SMTP configuration.
     *
     * @throws AppwriteException
     */
    public function createSMTPTest(array $emails): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/smtp/tests'
        );

        $apiParams = [];
        $apiParams['emails'] = $emails;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Get a list of all custom email templates configured for the project. This
     * endpoint returns an array of all configured email templates and their
     * locales.
     *
     * @throws AppwriteException
     */
    public function listEmailTemplates(?array $queries = null, ?bool $total = null): \Appwrite\Models\EmailTemplateList
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/templates/email'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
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

        return \Appwrite\Models\EmailTemplateList::from($response);
    }

    /**
     * Update a custom email template for the specified locale and type. Use this
     * endpoint to modify the content of your email templates.
     *
     * @throws AppwriteException
     */
    public function updateEmailTemplate(ProjectEmailTemplateId $templateId, ?ProjectEmailTemplateLocale $locale = null, ?string $subject = null, ?string $message = null, ?string $senderName = null, ?string $senderEmail = null, ?string $replyToEmail = null, ?string $replyToName = null): \Appwrite\Models\EmailTemplate
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/templates/email'
        );

        $apiParams = [];
        $apiParams['templateId'] = $templateId;

        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }
        $apiParams['subject'] = $subject;
        $apiParams['message'] = $message;
        $apiParams['senderName'] = $senderName;
        $apiParams['senderEmail'] = $senderEmail;
        $apiParams['replyToEmail'] = $replyToEmail;
        $apiParams['replyToName'] = $replyToName;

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

        return \Appwrite\Models\EmailTemplate::from($response);
    }

    /**
     * Get a custom email template for the specified locale and type. This
     * endpoint returns the template content, subject, and other configuration
     * details.
     *
     * @throws AppwriteException
     */
    public function getEmailTemplate(ProjectEmailTemplateId $templateId, ?ProjectEmailTemplateLocale $locale = null): \Appwrite\Models\EmailTemplate
    {
        $apiPath = str_replace(
            ['{templateId}'],
            [self::encodePath((string) $templateId)],
            '/project/templates/email/{templateId}'
        );

        $apiParams = [];
        $apiParams['templateId'] = $templateId;

        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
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

        return \Appwrite\Models\EmailTemplate::from($response);
    }

    /**
     * Get a list of all project environment variables.
     *
     * @throws AppwriteException
     */
    public function listVariables(?array $queries = null, ?bool $total = null): \Appwrite\Models\VariableList
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/variables'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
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

        return \Appwrite\Models\VariableList::from($response);
    }

    /**
     * Create a new project environment variable. These variables can be accessed
     * by all functions and sites in the project.
     *
     * @throws AppwriteException
     */
    public function createVariable(string $variableId, string $key, string $value, ?bool $secret = null, ?string $description = null): \Appwrite\Models\Variable
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/variables'
        );

        $apiParams = [];
        $apiParams['variableId'] = $variableId;
        $apiParams['key'] = $key;
        $apiParams['value'] = $value;

        if (!is_null($secret)) {
            $apiParams['secret'] = $secret;
        }

        if (!is_null($description)) {
            $apiParams['description'] = $description;
        }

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

        return \Appwrite\Models\Variable::from($response);
    }

    /**
     * Get a variable by its unique ID.
     *
     * @throws AppwriteException
     */
    public function getVariable(string $variableId): \Appwrite\Models\Variable
    {
        if ($variableId === '') {
            throw new AppwriteException('Missing required parameter: "variableId"');
        }

        $apiPath = str_replace(
            ['{variableId}'],
            [self::encodePath($variableId)],
            '/project/variables/{variableId}'
        );

        $apiParams = [];
        $apiParams['variableId'] = $variableId;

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

        return \Appwrite\Models\Variable::from($response);
    }

    /**
     * Update variable by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateVariable(string $variableId, ?string $key = null, ?string $value = null, ?bool $secret = null, ?string $description = null): \Appwrite\Models\Variable
    {
        if ($variableId === '') {
            throw new AppwriteException('Missing required parameter: "variableId"');
        }

        $apiPath = str_replace(
            ['{variableId}'],
            [self::encodePath($variableId)],
            '/project/variables/{variableId}'
        );

        $apiParams = [];
        $apiParams['variableId'] = $variableId;
        $apiParams['key'] = $key;
        $apiParams['value'] = $value;
        $apiParams['secret'] = $secret;
        $apiParams['description'] = $description;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\Variable::from($response);
    }

    /**
     * Delete a variable by its unique ID.
     *
     * @throws AppwriteException
     */
    public function deleteVariable(string $variableId): string
    {
        if ($variableId === '') {
            throw new AppwriteException('Missing required parameter: "variableId"');
        }

        $apiPath = str_replace(
            ['{variableId}'],
            [self::encodePath($variableId)],
            '/project/variables/{variableId}'
        );

        $apiParams = [];
        $apiParams['variableId'] = $variableId;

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

    /**
     * Get a list of video profiles in the current project (`GET
     * /v1/project/videos/profiles`). Every profile is returned regardless of
     * codec. Filter with `queries`, for example `Query.equal('codec', ['h264'])`
     * for one encode ladder, or on `name`, `width`, `height`, `videoBitRate` and
     * `audioBitRate`. Search with `Query.search()` on the `search` attribute.
     *
     * @throws AppwriteException
     */
    public function listVideoProfiles(?array $queries = null, ?bool $total = null): \Appwrite\Models\VideoProfileList
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/videos/profiles'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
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

        return \Appwrite\Models\VideoProfileList::from($response);
    }

    /**
     * Create a video profile (`POST /v1/project/videos/profiles`) describing an
     * encoding target: output dimensions, video/audio bitrates, and encode codec.
     * Only codecs enabled on this instance are accepted; the default is `h264`. A
     * disabled codec is rejected. Creating a profile with the same width, height,
     * bitrates, and codec fails with `video_profile_already_exists`. Bitrates are
     * in bits per second and must be multiples of 1000. Renditions are encoded
     * against a profile.
     *
     * @throws AppwriteException
     */
    public function createVideoProfile(string $profileId, string $name, int $videoBitRate, int $audioBitRate, int $width, int $height, ?VideoCodecId $codec = null): \Appwrite\Models\VideoProfile
    {
        $apiPath = str_replace(
            [],
            [],
            '/project/videos/profiles'
        );

        $apiParams = [];
        $apiParams['profileId'] = $profileId;
        $apiParams['name'] = $name;
        $apiParams['videoBitRate'] = $videoBitRate;
        $apiParams['audioBitRate'] = $audioBitRate;
        $apiParams['width'] = $width;
        $apiParams['height'] = $height;

        if (!is_null($codec)) {
            $apiParams['codec'] = $codec;
        }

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

        return \Appwrite\Models\VideoProfile::from($response);
    }

    /**
     * Get a video profile by its unique ID (`GET
     * /v1/project/videos/profiles/:profileId`).
     *
     * @throws AppwriteException
     */
    public function getVideoProfile(string $profileId): \Appwrite\Models\VideoProfile
    {
        if ($profileId === '') {
            throw new AppwriteException('Missing required parameter: "profileId"');
        }

        $apiPath = str_replace(
            ['{profileId}'],
            [self::encodePath($profileId)],
            '/project/videos/profiles/{profileId}'
        );

        $apiParams = [];
        $apiParams['profileId'] = $profileId;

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

        return \Appwrite\Models\VideoProfile::from($response);
    }

    /**
     * Update a video profile by its unique ID (`PATCH
     * /v1/project/videos/profiles/:profileId`). Existing renditions are not
     * re-encoded. Changing the profile onto the same width, height, bitrates, and
     * codec as another profile fails with `video_profile_already_exists`.
     *
     * @throws AppwriteException
     */
    public function updateVideoProfile(string $profileId, ?string $name = null, ?int $videoBitRate = null, ?int $audioBitRate = null, ?int $width = null, ?int $height = null): \Appwrite\Models\VideoProfile
    {
        if ($profileId === '') {
            throw new AppwriteException('Missing required parameter: "profileId"');
        }

        $apiPath = str_replace(
            ['{profileId}'],
            [self::encodePath($profileId)],
            '/project/videos/profiles/{profileId}'
        );

        $apiParams = [];
        $apiParams['profileId'] = $profileId;
        $apiParams['name'] = $name;
        $apiParams['videoBitRate'] = $videoBitRate;
        $apiParams['audioBitRate'] = $audioBitRate;
        $apiParams['width'] = $width;
        $apiParams['height'] = $height;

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

        return \Appwrite\Models\VideoProfile::from($response);
    }

    /**
     * Delete a video profile by its unique ID (`DELETE
     * /v1/project/videos/profiles/:profileId`). Renditions already encoded
     * against it are left in place.
     *
     * @throws AppwriteException
     */
    public function deleteVideoProfile(string $profileId): string
    {
        if ($profileId === '') {
            throw new AppwriteException('Missing required parameter: "profileId"');
        }

        $apiPath = str_replace(
            ['{profileId}'],
            [self::encodePath($profileId)],
            '/project/videos/profiles/{profileId}'
        );

        $apiParams = [];
        $apiParams['profileId'] = $profileId;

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
