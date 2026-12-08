<?php

declare(strict_types=1);

namespace Appwrite\Services;

use Appwrite\AppwriteException;
use Appwrite\Client;
use Appwrite\Service;

class Teams extends Service
{
    /**
     * Get a list of all the teams in which the current user is a member. You can
     * use the parameters to filter your results.
     *
     * @throws AppwriteException
     */
    public function list(?array $queries = null, ?string $search = null, ?bool $total = null): \Appwrite\Models\TeamList
    {
        $apiPath = str_replace(
            [],
            [],
            '/teams'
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

        return \Appwrite\Models\TeamList::from($response);
    }

    /**
     * Create a new team. The user who creates the team will automatically be
     * assigned as the owner of the team. Only the users with the owner role can
     * invite new members, add new owners and delete or update the team.
     *
     * @throws AppwriteException
     */
    public function create(string $teamId, string $name, ?array $roles = null): \Appwrite\Models\Team
    {
        $apiPath = str_replace(
            [],
            [],
            '/teams'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['name'] = $name;

        if (!is_null($roles)) {
            $apiParams['roles'] = $roles;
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

        return \Appwrite\Models\Team::from($response);
    }

    /**
     * Get a team by its ID. All team members have read access for this resource.
     *
     * @throws AppwriteException
     */
    public function get(string $teamId): \Appwrite\Models\Team
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;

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

        return \Appwrite\Models\Team::from($response);
    }

    /**
     * Update the team's name by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateName(string $teamId, string $name): \Appwrite\Models\Team
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['name'] = $name;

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

        return \Appwrite\Models\Team::from($response);
    }

    /**
     * Delete a team using its ID. Only team members with the owner role can
     * delete the team.
     *
     * @throws AppwriteException
     */
    public function delete(string $teamId): string
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;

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
     * List app installations on a team. Any team member can read installations.
     *
     * @throws AppwriteException
     */
    public function listInstallations(string $teamId, ?array $queries = null, ?bool $total = null): \Appwrite\Models\AppInstallationList
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}/installations'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;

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

        return \Appwrite\Models\AppInstallationList::from($response);
    }

    /**
     * Install an app on a team. When authenticated as a user, only team members
     * with the owner role can install apps. Requests using an API key or in admin
     * mode can install apps on any team. The installation is granted the scopes
     * the app currently requests.
     *
     * @throws AppwriteException
     */
    public function createInstallation(string $teamId, string $appId, ?string $authorizationDetails = null): \Appwrite\Models\AppInstallation
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}/installations'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['appId'] = $appId;

        if (!is_null($authorizationDetails)) {
            $apiParams['authorizationDetails'] = $authorizationDetails;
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

        return \Appwrite\Models\AppInstallation::from($response);
    }

    /**
     * Get an app installation on a team by its unique ID. Any team member can
     * read installations.
     *
     * @throws AppwriteException
     */
    public function getInstallation(string $teamId, string $installationId): \Appwrite\Models\AppInstallation
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        if ($installationId === '') {
            throw new AppwriteException('Missing required parameter: "installationId"');
        }

        $apiPath = str_replace(
            ['{teamId}', '{installationId}'],
            [self::encodePath($teamId), self::encodePath($installationId)],
            '/teams/{teamId}/installations/{installationId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['installationId'] = $installationId;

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

        return \Appwrite\Models\AppInstallation::from($response);
    }

    /**
     * Update an app installation on a team. Only team members with the owner role
     * can update installations. The installation's granted scopes are refreshed
     * to the scopes the app currently requests; previously issued installation
     * access tokens are revoked.
     *
     * @throws AppwriteException
     */
    public function updateInstallation(string $teamId, string $installationId, ?string $authorizationDetails = null): \Appwrite\Models\AppInstallation
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        if ($installationId === '') {
            throw new AppwriteException('Missing required parameter: "installationId"');
        }

        $apiPath = str_replace(
            ['{teamId}', '{installationId}'],
            [self::encodePath($teamId), self::encodePath($installationId)],
            '/teams/{teamId}/installations/{installationId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['installationId'] = $installationId;
        $apiParams['authorizationDetails'] = $authorizationDetails;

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

        return \Appwrite\Models\AppInstallation::from($response);
    }

    /**
     * Uninstall an app from a team by its installation ID. Only team members with
     * the owner role can remove installations. Previously issued installation
     * access tokens are revoked.
     *
     * @throws AppwriteException
     */
    public function deleteInstallation(string $teamId, string $installationId): string
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        if ($installationId === '') {
            throw new AppwriteException('Missing required parameter: "installationId"');
        }

        $apiPath = str_replace(
            ['{teamId}', '{installationId}'],
            [self::encodePath($teamId), self::encodePath($installationId)],
            '/teams/{teamId}/installations/{installationId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['installationId'] = $installationId;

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
     * Use this endpoint to list a team's members using the team's ID. All team
     * members have read access to this endpoint. Hide sensitive attributes from
     * the response by toggling membership privacy in the Console.
     *
     * @throws AppwriteException
     */
    public function listMemberships(string $teamId, ?array $queries = null, ?string $search = null, ?bool $total = null): \Appwrite\Models\MembershipList
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}/memberships'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;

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

        return \Appwrite\Models\MembershipList::from($response);
    }

    /**
     * Invite a new member to join your team. Provide an ID for existing users, or
     * invite unregistered users using an email or phone number. If initiated from
     * a Client SDK, Appwrite will send an email or sms with a link to join the
     * team to the invited user, and an account will be created for them if one
     * doesn't exist. If initiated from a Server SDK, the new member will be added
     * automatically to the team.
     *
     * You only need to provide one of a user ID, email, or phone number. Appwrite
     * will prioritize accepting the user ID > email > phone number if you provide
     * more than one of these parameters.
     *
     * Use the `url` parameter to redirect the user from the invitation email to
     * your app. After the user is redirected, use the [Update Team Membership
     * Status](https://appwrite.io/docs/references/cloud/client-web/teams#updateMembershipStatus)
     * endpoint to allow the user to accept the invitation to the team.
     *
     * Please note that to avoid a [Redirect
     * Attack](https://github.com/OWASP/CheatSheetSeries/blob/master/cheatsheets/Unvalidated_Redirects_and_Forwards_Cheat_Sheet.md)
     * Appwrite will accept the only redirect URLs under the domains you have
     * added as a platform on the Appwrite Console.
     *
     * @throws AppwriteException
     */
    public function createMembership(string $teamId, array $roles, ?string $email = null, ?string $userId = null, ?string $phone = null, ?string $url = null, ?string $name = null, ?string $membershipId = null): \Appwrite\Models\Membership
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}/memberships'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['roles'] = $roles;

        if (!is_null($email)) {
            $apiParams['email'] = $email;
        }

        if (!is_null($userId)) {
            $apiParams['userId'] = $userId;
        }

        if (!is_null($phone)) {
            $apiParams['phone'] = $phone;
        }

        if (!is_null($url)) {
            $apiParams['url'] = $url;
        }

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        if (!is_null($membershipId)) {
            $apiParams['membershipId'] = $membershipId;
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

        return \Appwrite\Models\Membership::from($response);
    }

    /**
     * Get a team member by the membership unique id. All team members have read
     * access for this resource. Hide sensitive attributes from the response by
     * toggling membership privacy in the Console.
     *
     * @throws AppwriteException
     */
    public function getMembership(string $teamId, string $membershipId): \Appwrite\Models\Membership
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        if ($membershipId === '') {
            throw new AppwriteException('Missing required parameter: "membershipId"');
        }

        $apiPath = str_replace(
            ['{teamId}', '{membershipId}'],
            [self::encodePath($teamId), self::encodePath($membershipId)],
            '/teams/{teamId}/memberships/{membershipId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['membershipId'] = $membershipId;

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

        return \Appwrite\Models\Membership::from($response);
    }

    /**
     * Modify the roles of a team member. Only team members with the owner role
     * have access to this endpoint. Learn more about [roles and
     * permissions](https://appwrite.io/docs/permissions).
     *
     * @throws AppwriteException
     */
    public function updateMembership(string $teamId, string $membershipId, array $roles): \Appwrite\Models\Membership
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        if ($membershipId === '') {
            throw new AppwriteException('Missing required parameter: "membershipId"');
        }

        $apiPath = str_replace(
            ['{teamId}', '{membershipId}'],
            [self::encodePath($teamId), self::encodePath($membershipId)],
            '/teams/{teamId}/memberships/{membershipId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['membershipId'] = $membershipId;
        $apiParams['roles'] = $roles;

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

        return \Appwrite\Models\Membership::from($response);
    }

    /**
     * This endpoint allows a user to leave a team or for a team owner to delete
     * the membership of any other team member. You can also use this endpoint to
     * delete a user membership even if it is not accepted.
     *
     * @throws AppwriteException
     */
    public function deleteMembership(string $teamId, string $membershipId): string
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        if ($membershipId === '') {
            throw new AppwriteException('Missing required parameter: "membershipId"');
        }

        $apiPath = str_replace(
            ['{teamId}', '{membershipId}'],
            [self::encodePath($teamId), self::encodePath($membershipId)],
            '/teams/{teamId}/memberships/{membershipId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['membershipId'] = $membershipId;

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
     * Use this endpoint to allow a user to accept an invitation to join a team
     * after being redirected back to your app from the invitation email received
     * by the user.
     *
     * If the request is successful, a session for the user is automatically
     * created.
     *
     * @throws AppwriteException
     */
    public function updateMembershipStatus(string $teamId, string $membershipId, string $userId, string $secret): \Appwrite\Models\Membership
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        if ($membershipId === '') {
            throw new AppwriteException('Missing required parameter: "membershipId"');
        }

        $apiPath = str_replace(
            ['{teamId}', '{membershipId}'],
            [self::encodePath($teamId), self::encodePath($membershipId)],
            '/teams/{teamId}/memberships/{membershipId}/status'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['membershipId'] = $membershipId;
        $apiParams['userId'] = $userId;
        $apiParams['secret'] = $secret;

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

        return \Appwrite\Models\Membership::from($response);
    }

    /**
     * Get the team's shared preferences by its unique ID. If a preference doesn't
     * need to be shared by all team members, prefer storing them in [user
     * preferences](https://appwrite.io/docs/references/cloud/client-web/account#getPrefs).
     *
     * @throws AppwriteException
     */
    public function getPrefs(string $teamId): \Appwrite\Models\Preferences
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}/prefs'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;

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
     * Update the team's preferences by its unique ID. The object you pass is
     * stored as is and replaces any previous value. The maximum allowed prefs
     * size is 64kB and throws an error if exceeded.
     *
     * @throws AppwriteException
     */
    public function updatePrefs(string $teamId, array $prefs): \Appwrite\Models\Preferences
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}/prefs'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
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
     * List the domains a team claimed for single sign-on, with their verification
     * status and the TXT record that proves each one.
     *
     * @throws AppwriteException
     */
    public function listSSODomains(string $teamId, ?array $queries = null, ?bool $total = null): \Appwrite\Models\SsoDomainList
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}/sso/domains'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;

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

        return \Appwrite\Models\SsoDomainList::from($response);
    }

    /**
     * Claim a domain for the team's single sign-on. Prove the team owns it by
     * adding the TXT record the response names (`recordName` holding
     * `recordValue`), then verify it with `updateSSODomainStatus`. The team's
     * identity providers sign in only emails on its verified domains.
     *
     * @throws AppwriteException
     */
    public function createSSODomain(string $teamId, string $domain): \Appwrite\Models\SsoDomain
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}/sso/domains'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['domain'] = $domain;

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

        return \Appwrite\Models\SsoDomain::from($response);
    }

    /**
     * Get one of a team's SSO domains, with its verification status and the TXT
     * record that proves it.
     *
     * @throws AppwriteException
     */
    public function getSSODomain(string $teamId, string $domainId): \Appwrite\Models\SsoDomain
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        if ($domainId === '') {
            throw new AppwriteException('Missing required parameter: "domainId"');
        }

        $apiPath = str_replace(
            ['{teamId}', '{domainId}'],
            [self::encodePath($teamId), self::encodePath($domainId)],
            '/teams/{teamId}/sso/domains/{domainId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['domainId'] = $domainId;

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

        return \Appwrite\Models\SsoDomain::from($response);
    }

    /**
     * Release one of a team's SSO domains. The team's identity providers stop
     * signing in emails on it; people who already joined stay members.
     *
     * @throws AppwriteException
     */
    public function deleteSSODomain(string $teamId, string $domainId): string
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        if ($domainId === '') {
            throw new AppwriteException('Missing required parameter: "domainId"');
        }

        $apiPath = str_replace(
            ['{teamId}', '{domainId}'],
            [self::encodePath($teamId), self::encodePath($domainId)],
            '/teams/{teamId}/sso/domains/{domainId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['domainId'] = $domainId;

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
     * Verify a team's SSO domain: checks the TXT record the domain names
     * (`recordName` holding `recordValue`), and marks the domain verified when it
     * is there.
     *
     * @throws AppwriteException
     */
    public function updateSSODomainStatus(string $teamId, string $domainId): \Appwrite\Models\SsoDomain
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        if ($domainId === '') {
            throw new AppwriteException('Missing required parameter: "domainId"');
        }

        $apiPath = str_replace(
            ['{teamId}', '{domainId}'],
            [self::encodePath($teamId), self::encodePath($domainId)],
            '/teams/{teamId}/sso/domains/{domainId}/status'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['domainId'] = $domainId;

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

        return \Appwrite\Models\SsoDomain::from($response);
    }

    /**
     * List the team's identity providers for single sign-on. Client secrets are
     * never returned.
     *
     * @throws AppwriteException
     */
    public function listSSOProviders(string $teamId, ?array $queries = null, ?bool $total = null): \Appwrite\Models\SsoProviderList
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}/sso/providers'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;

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

        return \Appwrite\Models\SsoProviderList::from($response);
    }

    /**
     * Connect an OpenID Connect identity provider to the team for single sign-on.
     * People with an email on one of the team's verified SSO domains sign in
     * through it and join the team with its roles. Pass the discovery URL; the
     * authorization, token and user info URLs override what it publishes. Only
     * team owners can connect identity providers.
     *
     * @throws AppwriteException
     */
    public function createOidcSsoProvider(string $teamId, string $name, array $roles, string $clientId, string $clientSecret, ?string $wellKnownURL = null, ?string $authorizationURL = null, ?string $tokenURL = null, ?string $userInfoURL = null, ?bool $enabled = null): \Appwrite\Models\SsoProvider
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}/sso/providers/oidc'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['name'] = $name;
        $apiParams['roles'] = $roles;
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;

        if (!is_null($wellKnownURL)) {
            $apiParams['wellKnownURL'] = $wellKnownURL;
        }

        if (!is_null($authorizationURL)) {
            $apiParams['authorizationURL'] = $authorizationURL;
        }

        if (!is_null($tokenURL)) {
            $apiParams['tokenURL'] = $tokenURL;
        }

        if (!is_null($userInfoURL)) {
            $apiParams['userInfoURL'] = $userInfoURL;
        }

        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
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

        return \Appwrite\Models\SsoProvider::from($response);
    }

    /**
     * Update one of the team's OpenID Connect identity providers. Omit the client
     * secret to keep the stored one. Only team owners can change identity
     * providers.
     *
     * @throws AppwriteException
     */
    public function updateOidcSsoProvider(string $teamId, string $providerId, string $name, array $roles, string $clientId, ?string $clientSecret = null, ?string $wellKnownURL = null, ?string $authorizationURL = null, ?string $tokenURL = null, ?string $userInfoURL = null, ?bool $enabled = null): \Appwrite\Models\SsoProvider
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{teamId}', '{providerId}'],
            [self::encodePath($teamId), self::encodePath($providerId)],
            '/teams/{teamId}/sso/providers/oidc/{providerId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;
        $apiParams['roles'] = $roles;
        $apiParams['clientId'] = $clientId;
        $apiParams['clientSecret'] = $clientSecret;

        if (!is_null($wellKnownURL)) {
            $apiParams['wellKnownURL'] = $wellKnownURL;
        }

        if (!is_null($authorizationURL)) {
            $apiParams['authorizationURL'] = $authorizationURL;
        }

        if (!is_null($tokenURL)) {
            $apiParams['tokenURL'] = $tokenURL;
        }

        if (!is_null($userInfoURL)) {
            $apiParams['userInfoURL'] = $userInfoURL;
        }

        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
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

        return \Appwrite\Models\SsoProvider::from($response);
    }

    /**
     * Get one of the team's identity providers for single sign-on. The client
     * secret is never returned.
     *
     * @throws AppwriteException
     */
    public function getSSOProvider(string $teamId, string $providerId): \Appwrite\Models\SsoProvider
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{teamId}', '{providerId}'],
            [self::encodePath($teamId), self::encodePath($providerId)],
            '/teams/{teamId}/sso/providers/{providerId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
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

        return \Appwrite\Models\SsoProvider::from($response);
    }

    /**
     * Disconnect one of the team's identity providers. People who joined through
     * it stay members.
     *
     * @throws AppwriteException
     */
    public function deleteSSOProvider(string $teamId, string $providerId): string
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{teamId}', '{providerId}'],
            [self::encodePath($teamId), self::encodePath($providerId)],
            '/teams/{teamId}/sso/providers/{providerId}'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['providerId'] = $providerId;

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
     * Require single sign-on for a team, or stop requiring it. While required,
     * members with an email on the team's verified domains can reach the team
     * only on a session from single sign-on. Owners are never required: they can
     * always sign in with any method, so a broken identity provider cannot lock
     * the team out. Requiring it needs a verified domain and an enabled identity
     * provider.
     *
     * @throws AppwriteException
     */
    public function updateSSORequired(string $teamId, bool $required): \Appwrite\Models\Team
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/teams/{teamId}/sso/required'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
        $apiParams['required'] = $required;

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

        return \Appwrite\Models\Team::from($response);
    }
}
