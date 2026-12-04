<?php

declare(strict_types=1);

namespace Appwrite\Services;

use Appwrite\AppwriteException;
use Appwrite\Client;
use Appwrite\Service;
use Appwrite\Enums\AuthenticatorType;
use Appwrite\Enums\AuthenticationFactor;
use Appwrite\Enums\IdTokenProvider;
use Appwrite\Enums\OAuthProvider;

class Account extends Service
{
    /**
     * Get the currently logged in user.
     *
     * @throws AppwriteException
     */
    public function get(): \Appwrite\Models\User
    {
        $apiPath = str_replace(
            [],
            [],
            '/account'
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

        return \Appwrite\Models\User::from($response);
    }

    /**
     * Use this endpoint to allow a new user to register a new account in your
     * project. After the user registration completes successfully, you can use
     * the
     * [/account/verfication](https://appwrite.io/docs/references/cloud/client-web/account#createVerification)
     * route to start verifying the user email address. To allow the new user to
     * login to their new account, you need to create a new [account
     * session](https://appwrite.io/docs/references/cloud/client-web/account#createEmailSession).
     *
     * @throws AppwriteException
     */
    public function create(string $userId, string $email, string $password, ?string $name = null): \Appwrite\Models\User
    {
        $apiPath = str_replace(
            [],
            [],
            '/account'
        );

        $apiParams = [];
        $apiParams['userId'] = $userId;
        $apiParams['email'] = $email;
        $apiParams['password'] = $password;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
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

        return \Appwrite\Models\User::from($response);
    }

    /**
     * Get a list of the OAuth2 consents the current user has given to third-party
     * apps.
     *
     * @throws AppwriteException
     */
    public function listConsents(?array $queries = null, ?bool $total = null): \Appwrite\Models\Oauth2ConsentList
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/consents'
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

        return \Appwrite\Models\Oauth2ConsentList::from($response);
    }

    /**
     * Get an OAuth2 consent the current user has given to a third-party app by
     * its unique ID.
     *
     * @throws AppwriteException
     */
    public function getConsent(string $consentId): \Appwrite\Models\Oauth2Consent
    {
        if ($consentId === '') {
            throw new AppwriteException('Missing required parameter: "consentId"');
        }

        $apiPath = str_replace(
            ['{consentId}'],
            [self::encodePath($consentId)],
            '/account/consents/{consentId}'
        );

        $apiParams = [];
        $apiParams['consentId'] = $consentId;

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

        return \Appwrite\Models\Oauth2Consent::from($response);
    }

    /**
     * Delete an OAuth2 consent by its unique ID. All token families issued under
     * the consent are revoked, and the app must ask for consent again to regain
     * access.
     *
     * @throws AppwriteException
     */
    public function deleteConsent(string $consentId): string
    {
        if ($consentId === '') {
            throw new AppwriteException('Missing required parameter: "consentId"');
        }

        $apiPath = str_replace(
            ['{consentId}'],
            [self::encodePath($consentId)],
            '/account/consents/{consentId}'
        );

        $apiParams = [];
        $apiParams['consentId'] = $consentId;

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
     * Get a list of the token families issued under an OAuth2 consent. Each entry
     * represents one authorized device or session; the token secrets themselves
     * are never returned.
     *
     * @throws AppwriteException
     */
    public function listConsentTokens(string $consentId, ?array $queries = null, ?bool $total = null): \Appwrite\Models\Oauth2ConsentTokenList
    {
        if ($consentId === '') {
            throw new AppwriteException('Missing required parameter: "consentId"');
        }

        $apiPath = str_replace(
            ['{consentId}'],
            [self::encodePath($consentId)],
            '/account/consents/{consentId}/tokens'
        );

        $apiParams = [];
        $apiParams['consentId'] = $consentId;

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

        return \Appwrite\Models\Oauth2ConsentTokenList::from($response);
    }

    /**
     * Get a token family issued under an OAuth2 consent by its unique ID. The
     * token secrets themselves are never returned.
     *
     * @throws AppwriteException
     */
    public function getConsentToken(string $consentId, string $tokenId): \Appwrite\Models\Oauth2ConsentToken
    {
        if ($consentId === '') {
            throw new AppwriteException('Missing required parameter: "consentId"');
        }

        if ($tokenId === '') {
            throw new AppwriteException('Missing required parameter: "tokenId"');
        }

        $apiPath = str_replace(
            ['{consentId}', '{tokenId}'],
            [self::encodePath($consentId), self::encodePath($tokenId)],
            '/account/consents/{consentId}/tokens/{tokenId}'
        );

        $apiParams = [];
        $apiParams['consentId'] = $consentId;
        $apiParams['tokenId'] = $tokenId;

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

        return \Appwrite\Models\Oauth2ConsentToken::from($response);
    }

    /**
     * Delete a token family issued under an OAuth2 consent by its unique ID. The
     * access and refresh tokens of the family stop working immediately; other
     * token families and the consent itself are unaffected.
     *
     * @throws AppwriteException
     */
    public function deleteConsentToken(string $consentId, string $tokenId): string
    {
        if ($consentId === '') {
            throw new AppwriteException('Missing required parameter: "consentId"');
        }

        if ($tokenId === '') {
            throw new AppwriteException('Missing required parameter: "tokenId"');
        }

        $apiPath = str_replace(
            ['{consentId}', '{tokenId}'],
            [self::encodePath($consentId), self::encodePath($tokenId)],
            '/account/consents/{consentId}/tokens/{tokenId}'
        );

        $apiParams = [];
        $apiParams['consentId'] = $consentId;
        $apiParams['tokenId'] = $tokenId;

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
     * Create an account switching device. A device is a container, scoped to one
     * browser or app install, that holds multiple sessions and tracks which one
     * is active. Once a device exists, session creation endpoints attach the new
     * session to it automatically, so a single browser can stay signed in to
     * several accounts and switch between them. A device holds at most one
     * session per user: signing in again as a user it already holds replaces that
     * user's session. The device lives as long as its newest session.
     *
     * The device secret is returned in a cookie. Run this on app start: if the
     * browser already has a valid device, the existing one is returned with the
     * same status code instead of an error, so it is always safe to call.
     *
     * Every session that joins the device rotates the device secret and re-issues
     * the cookie, so an earlier copy of the secret stops working. A client that
     * keeps the secret itself, rather than relying on the cookie, must replace it
     * from each session response.
     *
     * @throws AppwriteException
     */
    public function createDevice(): \Appwrite\Models\Device
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/devices'
        );

        $apiParams = [];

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

        return \Appwrite\Models\Device::from($response);
    }

    /**
     * Get the account switching device for the current browser, including every
     * session it holds, the name of the user each session belongs to, and the ID
     * of the active session. Use the string 'current' to reference the current
     * browser's device.
     *
     * @throws AppwriteException
     */
    public function getDevice(string $deviceId): \Appwrite\Models\Device
    {
        if ($deviceId === '') {
            throw new AppwriteException('Missing required parameter: "deviceId"');
        }

        $apiPath = str_replace(
            ['{deviceId}'],
            [self::encodePath($deviceId)],
            '/account/devices/{deviceId}'
        );

        $apiParams = [];
        $apiParams['deviceId'] = $deviceId;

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

        return \Appwrite\Models\Device::from($response);
    }

    /**
     * Delete the account switching device for the current browser. Every session
     * the device holds is signed out, each firing its own session delete event,
     * the device is removed, and both the device and session cookies are cleared.
     * Use the string 'current' to reference the current browser's device.
     *
     * @throws AppwriteException
     */
    public function deleteDevice(string $deviceId): string
    {
        if ($deviceId === '') {
            throw new AppwriteException('Missing required parameter: "deviceId"');
        }

        $apiPath = str_replace(
            ['{deviceId}'],
            [self::encodePath($deviceId)],
            '/account/devices/{deviceId}'
        );

        $apiParams = [];
        $apiParams['deviceId'] = $deviceId;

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
     * Switch the active account on an account switching device to one of the
     * sessions it holds. The chosen session becomes active and its secret is
     * written to the browser's session cookie, so subsequent requests
     * authenticate as that account. Use the string 'current' to reference the
     * current browser's device.
     *
     * Switching rotates the chosen session's secret. Any other holder of that
     * session, such as a copy kept elsewhere, stops working, so a session should
     * not be shared across devices.
     *
     * @throws AppwriteException
     */
    public function updateDeviceSession(string $deviceId, string $sessionId): \Appwrite\Models\Session
    {
        if ($deviceId === '') {
            throw new AppwriteException('Missing required parameter: "deviceId"');
        }

        $apiPath = str_replace(
            ['{deviceId}'],
            [self::encodePath($deviceId)],
            '/account/devices/{deviceId}/session'
        );

        $apiParams = [];
        $apiParams['deviceId'] = $deviceId;
        $apiParams['sessionId'] = $sessionId;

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

        return \Appwrite\Models\Session::from($response);
    }

    /**
     * Update currently logged in user account email address. After changing user
     * address, the user confirmation status will get reset. A new confirmation
     * email is not sent automatically however you can use the send confirmation
     * email endpoint again to send the confirmation email. For security measures,
     * user password is required to complete this request.
     * This endpoint can also be used to convert an anonymous account to a normal
     * one, by passing an email address and a new password.
     *
     * @throws AppwriteException
     */
    public function updateEmail(string $email, string $password): \Appwrite\Models\User
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/email'
        );

        $apiParams = [];
        $apiParams['email'] = $email;
        $apiParams['password'] = $password;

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

        return \Appwrite\Models\User::from($response);
    }

    /**
     * Get the list of identities for the currently logged in user.
     *
     * @throws AppwriteException
     */
    public function listIdentities(?array $queries = null, ?bool $total = null): \Appwrite\Models\IdentityList
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/identities'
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

        return \Appwrite\Models\IdentityList::from($response);
    }

    /**
     * Delete an identity by its unique ID.
     *
     * @throws AppwriteException
     */
    public function deleteIdentity(string $identityId): string
    {
        if ($identityId === '') {
            throw new AppwriteException('Missing required parameter: "identityId"');
        }

        $apiPath = str_replace(
            ['{identityId}'],
            [self::encodePath($identityId)],
            '/account/identities/{identityId}'
        );

        $apiParams = [];
        $apiParams['identityId'] = $identityId;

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
     * Get the team memberships of the currently logged in user.
     *
     * @throws AppwriteException
     */
    public function listMemberships(?array $queries = null, ?bool $total = null): \Appwrite\Models\MembershipList
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/memberships'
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

        return \Appwrite\Models\MembershipList::from($response);
    }

    /**
     * Enable or disable MFA on an account.
     *
     * @throws AppwriteException
     */
    public function updateMFA(bool $mfa): \Appwrite\Models\User
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/mfa'
        );

        $apiParams = [];
        $apiParams['mfa'] = $mfa;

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

        return \Appwrite\Models\User::from($response);
    }

    /**
     * Add an authenticator app to be used as an MFA factor. Verify the
     * authenticator using the [verify
     * authenticator](/docs/references/cloud/client-web/account#updateMfaAuthenticator)
     * method.
     *
     * @throws AppwriteException
     */
    public function createMFAAuthenticator(AuthenticatorType $type): \Appwrite\Models\MfaType
    {
        $apiPath = str_replace(
            ['{type}'],
            [self::encodePath((string) $type)],
            '/account/mfa/authenticators/{type}'
        );

        $apiParams = [];
        $apiParams['type'] = $type;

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

        return \Appwrite\Models\MfaType::from($response);
    }

    /**
     * Verify an authenticator app after adding it using the [add
     * authenticator](/docs/references/cloud/client-web/account#createMfaAuthenticator)
     * method.
     *
     * @throws AppwriteException
     */
    public function updateMFAAuthenticator(AuthenticatorType $type, string $otp): \Appwrite\Models\User
    {
        $apiPath = str_replace(
            ['{type}'],
            [self::encodePath((string) $type)],
            '/account/mfa/authenticators/{type}'
        );

        $apiParams = [];
        $apiParams['type'] = $type;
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

        return \Appwrite\Models\User::from($response);
    }

    /**
     * Delete an authenticator for a user by ID.
     *
     * @throws AppwriteException
     */
    public function deleteMFAAuthenticator(AuthenticatorType $type): string
    {
        $apiPath = str_replace(
            ['{type}'],
            [self::encodePath((string) $type)],
            '/account/mfa/authenticators/{type}'
        );

        $apiParams = [];
        $apiParams['type'] = $type;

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
     * Begin the process of MFA verification after sign-in. Finish the flow with
     * [updateMfaChallenge](/docs/references/cloud/client-web/account#updateMfaChallenge)
     * method.
     *
     * @throws AppwriteException
     */
    public function createMFAChallenge(AuthenticationFactor $factor): \Appwrite\Models\MfaChallenge
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/mfa/challenges'
        );

        $apiParams = [];
        $apiParams['factor'] = $factor;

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

        return \Appwrite\Models\MfaChallenge::from($response);
    }

    /**
     * Complete the MFA challenge by providing the one-time password. Finish the
     * process of MFA verification by providing the one-time password. To begin
     * the flow, use
     * [createMfaChallenge](/docs/references/cloud/client-web/account#createMfaChallenge)
     * method.
     *
     * @throws AppwriteException
     */
    public function updateMFAChallenge(string $challengeId, string $otp): \Appwrite\Models\Session
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/mfa/challenges'
        );

        $apiParams = [];
        $apiParams['challengeId'] = $challengeId;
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

        return \Appwrite\Models\Session::from($response);
    }

    /**
     * List the factors available on the account to be used as a MFA challange.
     *
     * @throws AppwriteException
     */
    public function listMFAFactors(): \Appwrite\Models\MfaFactors
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/mfa/factors'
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

        return \Appwrite\Models\MfaFactors::from($response);
    }

    /**
     * Get recovery codes that can be used as backup for MFA flow. Before getting
     * codes, they must be generated using
     * [createMfaRecoveryCodes](/docs/references/cloud/client-web/account#createMfaRecoveryCodes)
     * method. An OTP challenge is required to read recovery codes.
     *
     * @throws AppwriteException
     */
    public function getMFARecoveryCodes(): \Appwrite\Models\MfaRecoveryCodes
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/mfa/recovery-codes'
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

        return \Appwrite\Models\MfaRecoveryCodes::from($response);
    }

    /**
     * Generate recovery codes as backup for MFA flow. It's recommended to
     * generate and show then immediately after user successfully adds their
     * authehticator. Recovery codes can be used as a MFA verification type in
     * [createMfaChallenge](/docs/references/cloud/client-web/account#createMfaChallenge)
     * method.
     *
     * @throws AppwriteException
     */
    public function createMFARecoveryCodes(): \Appwrite\Models\MfaRecoveryCodes
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/mfa/recovery-codes'
        );

        $apiParams = [];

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

        return \Appwrite\Models\MfaRecoveryCodes::from($response);
    }

    /**
     * Regenerate recovery codes that can be used as backup for MFA flow. Before
     * regenerating codes, they must be first generated using
     * [createMfaRecoveryCodes](/docs/references/cloud/client-web/account#createMfaRecoveryCodes)
     * method. An OTP challenge is required to regenreate recovery codes.
     *
     * @throws AppwriteException
     */
    public function updateMFARecoveryCodes(): \Appwrite\Models\MfaRecoveryCodes
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/mfa/recovery-codes'
        );

        $apiParams = [];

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

        return \Appwrite\Models\MfaRecoveryCodes::from($response);
    }

    /**
     * Update currently logged in user account name.
     *
     * @throws AppwriteException
     */
    public function updateName(string $name): \Appwrite\Models\User
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/name'
        );

        $apiParams = [];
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

        return \Appwrite\Models\User::from($response);
    }

    /**
     * Get the list of verified passkeys registered by the currently logged in
     * user.
     *
     * @throws AppwriteException
     */
    public function listPasskeys(?array $queries = null, ?bool $total = null): \Appwrite\Models\PasskeyList
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/passkeys'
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

        return \Appwrite\Models\PasskeyList::from($response);
    }

    /**
     * Start registering a passkey for the currently logged in user. The session
     * must have signed in or completed an MFA challenge within the last 10
     * minutes. Pass the returned `publicKey` options to
     * `navigator.credentials.create()`, then complete the registration with
     * [Update passkey
     * verification](/docs/references/cloud/client-web/account#updatePasskeyVerification).
     * The passkey stays pending until verified, and the challenge expires after 5
     * minutes.
     *
     * @throws AppwriteException
     */
    public function createPasskey(?string $passkeyId = null, ?string $name = null): \Appwrite\Models\PasskeyChallenge
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/passkeys'
        );

        $apiParams = [];

        if (!is_null($passkeyId)) {
            $apiParams['passkeyId'] = $passkeyId;
        }

        if (!is_null($name)) {
            $apiParams['name'] = $name;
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

        return \Appwrite\Models\PasskeyChallenge::from($response);
    }

    /**
     * Get a verified passkey of the currently logged in user by its unique ID.
     *
     * @throws AppwriteException
     */
    public function getPasskey(string $passkeyId): \Appwrite\Models\Passkey
    {
        if ($passkeyId === '') {
            throw new AppwriteException('Missing required parameter: "passkeyId"');
        }

        $apiPath = str_replace(
            ['{passkeyId}'],
            [self::encodePath($passkeyId)],
            '/account/passkeys/{passkeyId}'
        );

        $apiParams = [];
        $apiParams['passkeyId'] = $passkeyId;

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

        return \Appwrite\Models\Passkey::from($response);
    }

    /**
     * Rename a passkey of the currently logged in user.
     *
     * @throws AppwriteException
     */
    public function updatePasskey(string $passkeyId, string $name): \Appwrite\Models\Passkey
    {
        if ($passkeyId === '') {
            throw new AppwriteException('Missing required parameter: "passkeyId"');
        }

        $apiPath = str_replace(
            ['{passkeyId}'],
            [self::encodePath($passkeyId)],
            '/account/passkeys/{passkeyId}'
        );

        $apiParams = [];
        $apiParams['passkeyId'] = $passkeyId;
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

        return \Appwrite\Models\Passkey::from($response);
    }

    /**
     * Delete a passkey from the currently logged in user. The passkey can no
     * longer be used to sign in, although it may remain stored on the user's
     * device. The session must have signed in or completed an MFA challenge
     * within the last 10 minutes.
     *
     * @throws AppwriteException
     */
    public function deletePasskey(string $passkeyId): string
    {
        if ($passkeyId === '') {
            throw new AppwriteException('Missing required parameter: "passkeyId"');
        }

        $apiPath = str_replace(
            ['{passkeyId}'],
            [self::encodePath($passkeyId)],
            '/account/passkeys/{passkeyId}'
        );

        $apiParams = [];
        $apiParams['passkeyId'] = $passkeyId;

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
     * Complete a passkey registration started with [Create
     * passkey](/docs/references/cloud/client-web/account#createPasskey). Pass the
     * JSON form of the credential returned by `navigator.credentials.create()`,
     * for example `credential.toJSON()`. Each registration can be verified once;
     * a failed attempt requires starting it again.
     *
     * @throws AppwriteException
     */
    public function updatePasskeyVerification(string $passkeyId, array $credential): \Appwrite\Models\Passkey
    {
        if ($passkeyId === '') {
            throw new AppwriteException('Missing required parameter: "passkeyId"');
        }

        $apiPath = str_replace(
            ['{passkeyId}'],
            [self::encodePath($passkeyId)],
            '/account/passkeys/{passkeyId}/verification'
        );

        $apiParams = [];
        $apiParams['passkeyId'] = $passkeyId;
        $apiParams['credential'] = $credential;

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

        return \Appwrite\Models\Passkey::from($response);
    }

    /**
     * Update currently logged in user password. For validation, user is required
     * to pass in the new password, and the old password. For users created with
     * OAuth, Team Invites and Magic URL, oldPassword is optional.
     *
     * @throws AppwriteException
     */
    public function updatePassword(string $password, ?string $oldPassword = null): \Appwrite\Models\User
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/password'
        );

        $apiParams = [];
        $apiParams['password'] = $password;

        if (!is_null($oldPassword)) {
            $apiParams['oldPassword'] = $oldPassword;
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

        return \Appwrite\Models\User::from($response);
    }

    /**
     * Update the currently logged in user's phone number. After updating the
     * phone number, the phone verification status will be reset. A confirmation
     * SMS is not sent automatically, however you can use the [POST
     * /account/verification/phone](https://appwrite.io/docs/references/cloud/client-web/account#createPhoneVerification)
     * endpoint to send a confirmation SMS.
     *
     * @throws AppwriteException
     */
    public function updatePhone(string $phone, string $password): \Appwrite\Models\User
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/phone'
        );

        $apiParams = [];
        $apiParams['phone'] = $phone;
        $apiParams['password'] = $password;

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

        return \Appwrite\Models\User::from($response);
    }

    /**
     * Get the preferences as a key-value object for the currently logged in user.
     *
     * @throws AppwriteException
     */
    public function getPrefs(): \Appwrite\Models\Preferences
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/prefs'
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
     * Update currently logged in user account preferences. The object you pass is
     * stored as is, and replaces any previous value. The maximum allowed prefs
     * size is 64kB and throws error if exceeded.
     *
     * @throws AppwriteException
     */
    public function updatePrefs(array $prefs): \Appwrite\Models\User
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/prefs'
        );

        $apiParams = [];
        $apiParams['prefs'] = $prefs;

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

        return \Appwrite\Models\User::from($response);
    }

    /**
     * Sends the user an email with a temporary secret key for password reset.
     * When the user clicks the confirmation link he is redirected back to your
     * app password reset URL with the secret key and email address values
     * attached to the URL query string. Use the query string params to submit a
     * request to the [PUT
     * /account/recovery](https://appwrite.io/docs/references/cloud/client-web/account#updateRecovery)
     * endpoint to complete the process. The verification link sent to the user's
     * email address is valid for 1 hour.
     *
     * @throws AppwriteException
     */
    public function createRecovery(string $email, string $url): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/recovery'
        );

        $apiParams = [];
        $apiParams['email'] = $email;
        $apiParams['url'] = $url;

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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Use this endpoint to complete the user account password reset. Both the
     * **userId** and **secret** arguments will be passed as query parameters to
     * the redirect URL you have provided when sending your request to the [POST
     * /account/recovery](https://appwrite.io/docs/references/cloud/client-web/account#createRecovery)
     * endpoint.
     *
     * Please note that in order to avoid a [Redirect
     * Attack](https://github.com/OWASP/CheatSheetSeries/blob/master/cheatsheets/Unvalidated_Redirects_and_Forwards_Cheat_Sheet.md)
     * the only valid redirect URLs are the ones from domains you have set when
     * adding your platforms in the console interface.
     *
     * The new password must satisfy the project's enabled password policies,
     * including custom deny lists. Dictionary entries match the entire password
     * case-sensitively; personal-data terms match substrings case-insensitively.
     * Personal-data validation runs after token verification against the
     * recovered user's ID, name, email, and phone, closing the previous recovery
     * gap for profile-based checks. A rejected password leaves the existing
     * credentials unchanged and the recovery token usable.
     *
     * @throws AppwriteException
     */
    public function updateRecovery(string $userId, string $secret, string $password): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/recovery'
        );

        $apiParams = [];
        $apiParams['userId'] = $userId;
        $apiParams['secret'] = $secret;
        $apiParams['password'] = $password;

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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Use this endpoint to send a 6-digit password recovery code to the user's
     * email address. Unlike
     * [createRecovery](https://appwrite.io/docs/references/cloud/client-web/account#createRecovery),
     * this method requires no redirect URL, which makes it suitable for mobile
     * and desktop apps that cannot host a recovery page. Learn more about how to
     * [complete the recovery
     * process](https://appwrite.io/docs/references/cloud/client-web/account#updateRecoveryOTP).
     * The code sent to the user's email address is valid for 15 minutes.
     *
     * Enable the **phrase** parameter to include a randomly generated security
     * phrase in both the email and the response. Showing that phrase in your app
     * lets the user confirm the email genuinely came from your request, which
     * helps protect against phishing.
     *
     * @throws AppwriteException
     */
    public function createRecoveryOTP(string $email, ?bool $phrase = null): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/recovery/otp'
        );

        $apiParams = [];
        $apiParams['email'] = $email;

        if (!is_null($phrase)) {
            $apiParams['phrase'] = $phrase;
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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Use this endpoint to complete the user password recovery process using the
     * 6-digit code that was emailed by
     * [createRecoveryOTP](https://appwrite.io/docs/references/cloud/client-web/account#createRecoveryOTP).
     * Pass the token's `$id` that createRecoveryOTP returned as **tokenId**,
     * along with the **secret** code from the email and the new **password** to
     * set. If confirmed, this route will return a 200 status code, the code is
     * consumed and the user's password is updated.
     *
     * The new password must satisfy the project's enabled password policies,
     * including custom deny lists. Dictionary entries match the entire password
     * case-sensitively; personal-data terms match substrings case-insensitively.
     * Personal-data validation runs after token verification against the
     * recovered user's ID, name, email, and phone, closing the previous recovery
     * gap for profile-based checks. A rejected password leaves the existing
     * credentials unchanged and the recovery token usable.
     *
     * @throws AppwriteException
     */
    public function updateRecoveryOTP(string $tokenId, string $secret, string $password): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/recovery/otp'
        );

        $apiParams = [];
        $apiParams['tokenId'] = $tokenId;
        $apiParams['secret'] = $secret;
        $apiParams['password'] = $password;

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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Get the list of active sessions across different devices for the currently
     * logged in user.
     *
     * @throws AppwriteException
     */
    public function listSessions(?bool $total = null): \Appwrite\Models\SessionList
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/sessions'
        );

        $apiParams = [];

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

        return \Appwrite\Models\SessionList::from($response);
    }

    /**
     * Delete all sessions from the user account and remove any sessions cookies
     * from the end client. Pass `current` as false to keep the session making the
     * request and sign out of every other session.
     *
     * @throws AppwriteException
     */
    public function deleteSessions(?bool $current = null): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/sessions'
        );

        $apiParams = [];

        if (!is_null($current)) {
            $apiParams['current'] = $current;
        }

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
     * Use this endpoint to allow a new user to register an anonymous account in
     * your project. This route will also create a new session for the user. To
     * allow the new user to convert an anonymous account to a normal account, you
     * need to update its [email and
     * password](https://appwrite.io/docs/references/cloud/client-web/account#updateEmail)
     * or create an [OAuth2
     * session](https://appwrite.io/docs/references/cloud/client-web/account#CreateOAuth2Session).
     *
     * @throws AppwriteException
     */
    public function createAnonymousSession(): \Appwrite\Models\Session
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/sessions/anonymous'
        );

        $apiParams = [];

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

        return \Appwrite\Models\Session::from($response);
    }

    /**
     * Allow the user to login into their account by providing a valid email and
     * password combination. This route will create a new session for the user.
     * Use the optional `duration` parameter to create a shorter session, for
     * example when the user doesn't choose "remember me". It must be at least 60
     * seconds and cannot exceed the project maximum session length.
     *
     * A user is limited to 10 active sessions at a time by default. [Learn more
     * about session
     * limits](https://appwrite.io/docs/authentication-security#limits).
     *
     * @throws AppwriteException
     */
    public function createEmailPasswordSession(string $email, string $password, ?int $duration = null): \Appwrite\Models\Session
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/sessions/email'
        );

        $apiParams = [];
        $apiParams['email'] = $email;
        $apiParams['password'] = $password;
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

        return \Appwrite\Models\Session::from($response);
    }

    /**
     * Allow the user to login to their account using an OpenID Connect ID token
     * obtained natively from the OAuth2 provider, for example via Google
     * Credential Manager on Android or Sign in with Apple on iOS. No browser or
     * redirect is involved: the ID token is verified against the provider's
     * published signing keys and a session is created in a single request.
     *
     * Native sign-in is switched on per provider with its nativeEnabled setting.
     * It is independent of the browser-based flow's enabled setting, which has no
     * effect on this endpoint. The token's audience must match the provider's
     * configured client ID or one of its native client IDs; tokens issued for any
     * other client ID are rejected. For Sign in with Apple, register your app's
     * bundle ID as a native client ID. For Google, the web client ID used by
     * Credential Manager is usually the configured client ID; add your Android
     * and iOS client IDs as native client IDs if your app requests tokens for
     * them.
     *
     * Pass the raw nonce used when requesting the ID token so it can be validated
     * against the token's nonce claim. When signing in with Apple, the nonce is
     * required: hash it with SHA-256 before passing it to the Apple SDK, and send
     * the raw value here - Apple tokens requested without a nonce are rejected.
     * For Google the nonce is optional: it is validated whenever the token
     * carries one, and ignored when the provider issued the token without one.
     * Apple only returns the user's name on the first authorization, and never
     * inside the ID token - capture it on the client and pass it via the name
     * parameter.
     *
     * If there is already an active session, the new session will be attached to
     * the logged-in account. If there are no active sessions, the server will
     * attempt to look for a user with the same email address as the verified
     * email received from the provider and attach the new session to the existing
     * user. If no matching user is found - the server will create a new user.
     *
     * This flow does not return provider refresh tokens. You may pass an access
     * token the provider handed your client, along with its lifetime, to store it
     * on the session - but Appwrite cannot renew it once it expires. If your app
     * needs long-lived access to provider APIs, use the browser-based OAuth2 flow
     * instead.
     *
     * A user is limited to 10 active sessions at a time by default. [Learn more
     * about session
     * limits](https://appwrite.io/docs/authentication-security#limits).
     *
     * @throws AppwriteException
     */
    public function createIdTokenSession(IdTokenProvider $provider, string $idToken, ?string $nonce = null, ?string $accessToken = null, ?int $accessTokenExpiry = null, ?string $name = null): \Appwrite\Models\Session
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/sessions/id-token'
        );

        $apiParams = [];
        $apiParams['provider'] = $provider;
        $apiParams['idToken'] = $idToken;

        if (!is_null($nonce)) {
            $apiParams['nonce'] = $nonce;
        }

        if (!is_null($accessToken)) {
            $apiParams['accessToken'] = $accessToken;
        }

        if (!is_null($accessTokenExpiry)) {
            $apiParams['accessTokenExpiry'] = $accessTokenExpiry;
        }

        if (!is_null($name)) {
            $apiParams['name'] = $name;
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

        return \Appwrite\Models\Session::from($response);
    }

    /**
     * Allow the user to login into their account by providing the username and
     * password they use in the project's LDAP directory. The directory verifies
     * the password; on the first sign-in an account is created from the directory
     * entry, and on later sign-ins the name, email and phone follow the
     * directory. This endpoint requires LDAP to be configured and enabled for the
     * project. A user is limited to 10 active sessions at a time by default.
     * [Learn more about session
     * limits](https://appwrite.io/docs/authentication-security#limits).
     *
     * @throws AppwriteException
     */
    public function createLDAPSession(string $username, string $password, ?int $duration = null): \Appwrite\Models\Session
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/sessions/ldap'
        );

        $apiParams = [];
        $apiParams['username'] = $username;
        $apiParams['password'] = $password;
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

        return \Appwrite\Models\Session::from($response);
    }

    /**
     * Use this endpoint to create a session from token. Provide the **tokenId**
     * and **secret** parameters from authentication flows initiated by token
     * creation: the token's `$id` from email and phone token creation, or the
     * `tokenId` and `secret` query parameters a magic URL or OAuth2 token
     * redirect adds. A secret only works with its own token. **tokenId** replaces
     * the earlier **userId** parameter, which the API still accepts in its place.
     *
     * @throws AppwriteException
     *
     * @deprecated This API has been deprecated since 1.6.0. Please use `createSession` instead.
     * @see Account::createSession
     */
    public function updateMagicURLSession(string $userId, string $secret): \Appwrite\Models\Session
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/sessions/magic-url'
        );

        $apiParams = [];
        $apiParams['userId'] = $userId;
        $apiParams['secret'] = $secret;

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

        return \Appwrite\Models\Session::from($response);
    }

    /**
     * Use this endpoint to create a session from token. Provide the **tokenId**
     * and **secret** parameters from authentication flows initiated by token
     * creation: the token's `$id` from email and phone token creation, or the
     * `tokenId` and `secret` query parameters a magic URL or OAuth2 token
     * redirect adds. A secret only works with its own token. **tokenId** replaces
     * the earlier **userId** parameter, which the API still accepts in its place.
     *
     * @throws AppwriteException
     *
     * @deprecated This API has been deprecated since 1.6.0. Please use `createSession` instead.
     * @see Account::createSession
     */
    public function updatePhoneSession(string $userId, string $secret): \Appwrite\Models\Session
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/sessions/phone'
        );

        $apiParams = [];
        $apiParams['userId'] = $userId;
        $apiParams['secret'] = $secret;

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

        return \Appwrite\Models\Session::from($response);
    }

    /**
     * Use this endpoint to create a session from token. Provide the **tokenId**
     * and **secret** parameters from authentication flows initiated by token
     * creation: the token's `$id` from email and phone token creation, or the
     * `tokenId` and `secret` query parameters a magic URL or OAuth2 token
     * redirect adds. A secret only works with its own token. **tokenId** replaces
     * the earlier **userId** parameter, which the API still accepts in its place.
     *
     * @throws AppwriteException
     */
    public function createSession(string $tokenId, string $secret): \Appwrite\Models\Session
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/sessions/token'
        );

        $apiParams = [];
        $apiParams['tokenId'] = $tokenId;
        $apiParams['secret'] = $secret;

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

        return \Appwrite\Models\Session::from($response);
    }

    /**
     * Use this endpoint to get a logged in user's session using a Session ID.
     * Inputting 'current' will return the current session being used.
     *
     * @throws AppwriteException
     */
    public function getSession(string $sessionId): \Appwrite\Models\Session
    {
        if ($sessionId === '') {
            throw new AppwriteException('Missing required parameter: "sessionId"');
        }

        $apiPath = str_replace(
            ['{sessionId}'],
            [self::encodePath($sessionId)],
            '/account/sessions/{sessionId}'
        );

        $apiParams = [];
        $apiParams['sessionId'] = $sessionId;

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

        return \Appwrite\Models\Session::from($response);
    }

    /**
     * Use this endpoint to extend a session's length. Extending a session is
     * useful when session expiry is short. If the session was created using an
     * OAuth provider, this endpoint refreshes the access token from the provider.
     *
     * @throws AppwriteException
     */
    public function updateSession(string $sessionId): \Appwrite\Models\Session
    {
        if ($sessionId === '') {
            throw new AppwriteException('Missing required parameter: "sessionId"');
        }

        $apiPath = str_replace(
            ['{sessionId}'],
            [self::encodePath($sessionId)],
            '/account/sessions/{sessionId}'
        );

        $apiParams = [];
        $apiParams['sessionId'] = $sessionId;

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

        return \Appwrite\Models\Session::from($response);
    }

    /**
     * Logout the user. Use 'current' as the session ID to logout on this device,
     * use a session ID to logout on another device. If you're looking to logout
     * the user on all devices, use [Delete
     * Sessions](https://appwrite.io/docs/references/cloud/client-web/account#deleteSessions)
     * instead.
     *
     * @throws AppwriteException
     */
    public function deleteSession(string $sessionId): string
    {
        if ($sessionId === '') {
            throw new AppwriteException('Missing required parameter: "sessionId"');
        }

        $apiPath = str_replace(
            ['{sessionId}'],
            [self::encodePath($sessionId)],
            '/account/sessions/{sessionId}'
        );

        $apiParams = [];
        $apiParams['sessionId'] = $sessionId;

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
     * Block the currently logged in user account. Behind the scene, the user
     * record is not deleted but permanently blocked from any access. To
     * completely delete a user, use the Users API instead.
     *
     * @throws AppwriteException
     */
    public function updateStatus(): \Appwrite\Models\User
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/status'
        );

        $apiParams = [];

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

        return \Appwrite\Models\User::from($response);
    }

    /**
     * Sends the user an email with a secret key for creating a session. If the
     * email address has never been used, a **new account is created** using the
     * provided `userId`, or a random ID when it is omitted. Otherwise, the
     * existing account keeps its own ID, and the response doesn't reveal whether
     * the address has an account. Then, the user will receive an email with the
     * one-time password. Pass the returned token's `$id` as **tokenId**, with the
     * secret, in a request to the [POST
     * /v1/account/sessions/token](https://appwrite.io/docs/references/cloud/client-web/account#createSession)
     * endpoint to complete the login process. The secret sent to the user's email
     * is valid for 15 minutes.
     *
     * A user is limited to 10 active sessions at a time by default. [Learn more
     * about session
     * limits](https://appwrite.io/docs/authentication-security#limits).
     *
     * @throws AppwriteException
     */
    public function createEmailToken(string $userId, string $email, ?bool $phrase = null): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/tokens/email'
        );

        $apiParams = [];
        $apiParams['userId'] = $userId;
        $apiParams['email'] = $email;

        if (!is_null($phrase)) {
            $apiParams['phrase'] = $phrase;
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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Sends the user an email with a secret key for creating a session. If the
     * email address has never been used, a new user is created with the provided
     * `userId`, or a random ID when it is omitted. Otherwise, the existing
     * account keeps its own ID, and the response doesn't reveal whether the
     * address has an account. When the user clicks the link in the email, the
     * user is redirected back to the URL you provided with the `tokenId` and
     * `secret` values attached to the URL query string. Pass them as **tokenId**
     * and **secret** to submit a request to the [POST
     * /v1/account/sessions/token](https://appwrite.io/docs/references/cloud/client-web/account#createSession)
     * endpoint to complete the login process. The link sent to the user's email
     * address is valid for 1 hour.
     *
     * A user is limited to 10 active sessions at a time by default. [Learn more
     * about session
     * limits](https://appwrite.io/docs/authentication-security#limits).
     *
     * @throws AppwriteException
     */
    public function createMagicURLToken(string $userId, string $email, ?string $url = null, ?bool $phrase = null): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/tokens/magic-url'
        );

        $apiParams = [];
        $apiParams['userId'] = $userId;
        $apiParams['email'] = $email;

        if (!is_null($url)) {
            $apiParams['url'] = $url;
        }

        if (!is_null($phrase)) {
            $apiParams['phrase'] = $phrase;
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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Allow the user to login to their account using the OAuth2 provider of their
     * choice. Each OAuth2 provider should be enabled from the Appwrite console
     * first. Use the success and failure arguments to provide a redirect URL's
     * back to your app when login is completed.
     *
     * If authentication succeeds, `userId` and `secret` of a token will be
     * appended to the success URL as query parameters. These can be used to
     * create a new session using the [Create
     * session](https://appwrite.io/docs/references/cloud/client-web/account#createSession)
     * endpoint.
     *
     * If there is already an active session, the OAuth2 identity is attached to
     * the logged-in account and that session stays active until the token is
     * exchanged for a new one.
     *
     * A user is limited to 10 active sessions at a time by default. [Learn more
     * about session
     * limits](https://appwrite.io/docs/authentication-security#limits).
     *
     * @throws AppwriteException
     */
    public function createOAuth2Token(OAuthProvider $provider, ?string $success = null, ?string $failure = null, ?array $scopes = null, ?string $state = null): string
    {
        $apiPath = str_replace(
            ['{provider}'],
            [self::encodePath((string) $provider)],
            '/account/tokens/oauth2/{provider}'
        );

        $apiParams = [];
        $apiParams['provider'] = $provider;

        if (!is_null($success)) {
            $apiParams['success'] = $success;
        }

        if (!is_null($failure)) {
            $apiParams['failure'] = $failure;
        }

        if (!is_null($scopes)) {
            $apiParams['scopes'] = $scopes;
        }

        if (!is_null($state)) {
            $apiParams['state'] = $state;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'text/html';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            'location'
        );
    }

    /**
     * Start signing in with a passkey. No email or user ID is needed: pass the
     * returned `publicKey` options to `navigator.credentials.get()` and the user
     * picks one of their passkeys. Then call [Update passkey
     * token](/docs/references/cloud/client-web/account#updatePasskeyToken) with
     * the credential to receive a token, and exchange it with [Create
     * session](/docs/references/cloud/client-web/account#createSession). The
     * challenge expires after 5 minutes.
     *
     * @throws AppwriteException
     */
    public function createPasskeyToken(): \Appwrite\Models\PasskeyChallenge
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/tokens/passkey'
        );

        $apiParams = [];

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

        return \Appwrite\Models\PasskeyChallenge::from($response);
    }

    /**
     * Complete a passkey sign-in started with [Create passkey
     * token](/docs/references/cloud/client-web/account#createPasskeyToken). Pass
     * the challenge ID and the JSON form of the credential returned by
     * `navigator.credentials.get()`, for example `credential.toJSON()`. The
     * returned token includes its secret and expires after 1 minute: exchange it
     * for a session with [Create
     * session](/docs/references/cloud/client-web/account#createSession). Passkeys
     * require user verification, so the session also satisfies MFA. Each
     * challenge can only be used once.
     *
     * @throws AppwriteException
     */
    public function updatePasskeyToken(string $challengeId, array $credential): \Appwrite\Models\TokenSecret
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/tokens/passkey'
        );

        $apiParams = [];
        $apiParams['challengeId'] = $challengeId;
        $apiParams['credential'] = $credential;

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

        return \Appwrite\Models\TokenSecret::from($response);
    }

    /**
     * Sends the user an SMS with a secret key for creating a session. If the
     * phone number has never been used, a new user is created with the provided
     * `userId`, or a random ID when it is omitted. Otherwise, the existing
     * account keeps its own ID, and the response doesn't reveal whether the
     * number has an account. Pass the returned token's `$id` as **tokenId**, with
     * the secret, in a request to the [POST
     * /v1/account/sessions/token](https://appwrite.io/docs/references/cloud/client-web/account#createSession)
     * endpoint to complete the login process. The secret sent to the user's phone
     * is valid for 15 minutes.
     *
     * A user is limited to 10 active sessions at a time by default. [Learn more
     * about session
     * limits](https://appwrite.io/docs/authentication-security#limits).
     *
     * @throws AppwriteException
     */
    public function createPhoneToken(string $userId, string $phone): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/tokens/phone'
        );

        $apiParams = [];
        $apiParams['userId'] = $userId;
        $apiParams['phone'] = $phone;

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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Use this endpoint to send a verification message to your user email address
     * to confirm they are the valid owners of that address. Both the **userId**
     * and **secret** arguments will be passed as query parameters to the URL you
     * have provided to be attached to the verification email. The provided URL
     * should redirect the user back to your app and allow you to complete the
     * verification process by verifying both the **userId** and **secret**
     * parameters. Learn more about how to [complete the verification
     * process](https://appwrite.io/docs/references/cloud/client-web/account#updateVerification).
     * The verification link sent to the user's email address is valid for 7 days.
     *
     * Please note that in order to avoid a [Redirect
     * Attack](https://github.com/OWASP/CheatSheetSeries/blob/master/cheatsheets/Unvalidated_Redirects_and_Forwards_Cheat_Sheet.md),
     * the only valid redirect URLs are the ones from domains you have set when
     * adding your platforms in the console interface.
     *
     * @throws AppwriteException
     */
    public function createEmailVerification(string $url): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/verifications/email'
        );

        $apiParams = [];
        $apiParams['url'] = $url;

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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Use this endpoint to send a verification message to your user email address
     * to confirm they are the valid owners of that address. Both the **userId**
     * and **secret** arguments will be passed as query parameters to the URL you
     * have provided to be attached to the verification email. The provided URL
     * should redirect the user back to your app and allow you to complete the
     * verification process by verifying both the **userId** and **secret**
     * parameters. Learn more about how to [complete the verification
     * process](https://appwrite.io/docs/references/cloud/client-web/account#updateVerification).
     * The verification link sent to the user's email address is valid for 7 days.
     *
     * Please note that in order to avoid a [Redirect
     * Attack](https://github.com/OWASP/CheatSheetSeries/blob/master/cheatsheets/Unvalidated_Redirects_and_Forwards_Cheat_Sheet.md),
     * the only valid redirect URLs are the ones from domains you have set when
     * adding your platforms in the console interface.
     *
     * @throws AppwriteException
     *
     * @deprecated This API has been deprecated since 1.8.0. Please use `createEmailVerification` instead.
     * @see Account::createEmailVerification
     */
    public function createVerification(string $url): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/verifications/email'
        );

        $apiParams = [];
        $apiParams['url'] = $url;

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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Use this endpoint to complete the user email verification process. Use both
     * the **userId** and **secret** parameters that were attached to your app URL
     * to verify the user email ownership. If confirmed this route will return a
     * 200 status code.
     *
     * @throws AppwriteException
     */
    public function updateEmailVerification(string $userId, string $secret): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/verifications/email'
        );

        $apiParams = [];
        $apiParams['userId'] = $userId;
        $apiParams['secret'] = $secret;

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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Use this endpoint to complete the user email verification process. Use both
     * the **userId** and **secret** parameters that were attached to your app URL
     * to verify the user email ownership. If confirmed this route will return a
     * 200 status code.
     *
     * @throws AppwriteException
     *
     * @deprecated This API has been deprecated since 1.8.0. Please use `updateEmailVerification` instead.
     * @see Account::updateEmailVerification
     */
    public function updateVerification(string $userId, string $secret): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/verifications/email'
        );

        $apiParams = [];
        $apiParams['userId'] = $userId;
        $apiParams['secret'] = $secret;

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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Use this endpoint to send a 6-digit verification code to the currently
     * logged in user's email address. Unlike
     * [createEmailVerification](https://appwrite.io/docs/references/cloud/client-web/account#createEmailVerification),
     * this method requires no redirect URL, which makes it suitable for mobile
     * and desktop apps that cannot host a verification page. Learn more about how
     * to [complete the verification
     * process](https://appwrite.io/docs/references/cloud/client-web/account#updateEmailVerificationOTP).
     * The code sent to the user's email address is valid for 15 minutes.
     *
     * Enable the **phrase** parameter to include a randomly generated security
     * phrase in both the email and the response. Showing that phrase in your app
     * lets the user confirm the email genuinely came from your request, which
     * helps protect against phishing.
     *
     * @throws AppwriteException
     */
    public function createEmailVerificationOTP(?bool $phrase = null): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/verifications/email/otp'
        );

        $apiParams = [];

        if (!is_null($phrase)) {
            $apiParams['phrase'] = $phrase;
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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Use this endpoint to complete the user email verification process using the
     * 6-digit code that was emailed by
     * [createEmailVerificationOTP](https://appwrite.io/docs/references/cloud/client-web/account#createEmailVerificationOTP).
     * Pass the **userId** of the user being verified along with the **secret**
     * code from the email. If confirmed, this route will return a 200 status code
     * and the code is consumed.
     *
     * @throws AppwriteException
     */
    public function updateEmailVerificationOTP(string $userId, string $secret): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/verifications/email/otp'
        );

        $apiParams = [];
        $apiParams['userId'] = $userId;
        $apiParams['secret'] = $secret;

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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Use this endpoint to send a verification SMS to the currently logged in
     * user. This endpoint is meant for use after updating a user's phone number
     * using the
     * [accountUpdatePhone](https://appwrite.io/docs/references/cloud/client-web/account#updatePhone)
     * endpoint. Learn more about how to [complete the verification
     * process](https://appwrite.io/docs/references/cloud/client-web/account#updatePhoneVerification).
     * The verification code sent to the user's phone number is valid for 15
     * minutes.
     *
     * @throws AppwriteException
     */
    public function createPhoneVerification(): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/verifications/phone'
        );

        $apiParams = [];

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

        return \Appwrite\Models\Token::from($response);
    }

    /**
     * Use this endpoint to complete the user phone verification process. Use the
     * **userId** and **secret** that were sent to your user's phone number to
     * verify the user email ownership. If confirmed this route will return a 200
     * status code.
     *
     * @throws AppwriteException
     */
    public function updatePhoneVerification(string $userId, string $secret): \Appwrite\Models\Token
    {
        $apiPath = str_replace(
            [],
            [],
            '/account/verifications/phone'
        );

        $apiParams = [];
        $apiParams['userId'] = $userId;
        $apiParams['secret'] = $secret;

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

        return \Appwrite\Models\Token::from($response);
    }
}
