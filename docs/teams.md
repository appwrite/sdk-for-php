# Teams Service


```http request
GET https://cloud.appwrite.io/v1/teams
```

** Get a list of all the teams in which the current user is a member. You can use the parameters to filter your results. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| queries | array | Array of query strings generated using the Query class provided by the SDK. [Learn more about queries](https://appwrite.io/docs/queries). Maximum of 100 queries are allowed, each 4096 characters long. You may filter on the following attributes: name, total, billingPlan | [] |
| search | string | Search term to filter your list results. Max length: 256 chars. |  |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. | 1 |


```http request
POST https://cloud.appwrite.io/v1/teams
```

** Create a new team. The user who creates the team will automatically be assigned as the owner of the team. Only the users with the owner role can invite new members, add new owners and delete or update the team. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | Team ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Team name. Max length: 128 chars. |  |
| roles | array | Array of strings. Use this param to set the roles in the team for the user who created it. The default role is **owner**. A role can be any string. Learn more about [roles and permissions](https://appwrite.io/docs/permissions). Maximum of 100 roles are allowed, each 81 characters long. | [&quot;owner&quot;] |


```http request
GET https://cloud.appwrite.io/v1/teams/{teamId}
```

** Get a team by its ID. All team members have read access for this resource. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |


```http request
PUT https://cloud.appwrite.io/v1/teams/{teamId}
```

** Update the team's name by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| name | string | New team name. Max length: 128 chars. |  |


```http request
DELETE https://cloud.appwrite.io/v1/teams/{teamId}
```

** Delete a team using its ID. Only team members with the owner role can delete the team. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |


```http request
GET https://cloud.appwrite.io/v1/teams/{teamId}/installations
```

** List app installations on a team. Any team member can read installations. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| queries | array | Array of query strings generated using the Query class provided by the SDK. [Learn more about queries](https://appwrite.io/docs/queries). Maximum of 100 queries are allowed, each 4096 characters long. | [] |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. | 1 |


```http request
POST https://cloud.appwrite.io/v1/teams/{teamId}/installations
```

** Install an app on a team. When authenticated as a user, only team members with the owner role can install apps. Requests using an API key or in admin mode can install apps on any team. The installation is granted the scopes the app currently requests. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| appId | string | Application unique ID. |  |
| authorizationDetails | string | Authorization details granted to the installation as a JSON array of objects, each with a `type` and app-defined fields. The Appwrite Console stores authorized project IDs here. |  |


```http request
GET https://cloud.appwrite.io/v1/teams/{teamId}/installations/{installationId}
```

** Get an app installation on a team by its unique ID. Any team member can read installations. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| installationId | string | **Required** Installation unique ID. |  |


```http request
PUT https://cloud.appwrite.io/v1/teams/{teamId}/installations/{installationId}
```

** Update an app installation on a team. Only team members with the owner role can update installations. The installation's granted scopes are refreshed to the scopes the app currently requests; previously issued installation access tokens are revoked. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| installationId | string | **Required** Installation unique ID. |  |
| authorizationDetails | string | Authorization details granted to the installation as a JSON array of objects, each with a `type` and app-defined fields. Omit to keep the current value. |  |


```http request
DELETE https://cloud.appwrite.io/v1/teams/{teamId}/installations/{installationId}
```

** Uninstall an app from a team by its installation ID. Only team members with the owner role can remove installations. Previously issued installation access tokens are revoked. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| installationId | string | **Required** Installation unique ID. |  |


```http request
GET https://cloud.appwrite.io/v1/teams/{teamId}/memberships
```

** Use this endpoint to list a team's members using the team's ID. All team members have read access to this endpoint. Hide sensitive attributes from the response by toggling membership privacy in the Console. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| queries | array | Array of query strings generated using the Query class provided by the SDK. [Learn more about queries](https://appwrite.io/docs/queries). Maximum of 100 queries are allowed, each 4096 characters long. You may filter on the following attributes: userId, teamId, invited, joined, confirm, roles | [] |
| search | string | Search term to filter your list results. Max length: 256 chars. |  |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. | 1 |


```http request
POST https://cloud.appwrite.io/v1/teams/{teamId}/memberships
```

** Invite a new member to join your team. Provide an ID for existing users, or invite unregistered users using an email or phone number. If initiated from a Client SDK, Appwrite will send an email or sms with a link to join the team to the invited user, and an account will be created for them if one doesn't exist. If initiated from a Server SDK, the new member will be added automatically to the team.

You only need to provide one of a user ID, email, or phone number. Appwrite will prioritize accepting the user ID > email > phone number if you provide more than one of these parameters.

Use the `url` parameter to redirect the user from the invitation email to your app. After the user is redirected, use the [Update Team Membership Status](https://appwrite.io/docs/references/cloud/client-web/teams#updateMembershipStatus) endpoint to allow the user to accept the invitation to the team. 

Please note that to avoid a [Redirect Attack](https://github.com/OWASP/CheatSheetSeries/blob/master/cheatsheets/Unvalidated_Redirects_and_Forwards_Cheat_Sheet.md) Appwrite will accept the only redirect URLs under the domains you have added as a platform on the Appwrite Console.
 **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| email | string | Email of the new team member. |  |
| userId | string | ID of the user to be added to a team. |  |
| phone | string | Phone number. Format this number with a leading '+' and a country code, e.g., +16175551212. |  |
| roles | array | Array of strings. Use this param to set the user roles in the team. A role can be any string. Learn more about [roles and permissions](https://appwrite.io/docs/permissions). Maximum of 100 roles are allowed, each 81 characters long. |  |
| url | string | URL to redirect the user back to your app from the invitation email. This parameter is not required when an API key is supplied. Only URLs from hostnames in your project platform list are allowed. This requirement helps to prevent an [open redirect](https://cheatsheetseries.owasp.org/cheatsheets/Unvalidated_Redirects_and_Forwards_Cheat_Sheet.html) attack against your project API. |  |
| name | string | Name of the new team member. Max length: 128 chars. |  |
| membershipId | string | Membership ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |


```http request
GET https://cloud.appwrite.io/v1/teams/{teamId}/memberships/{membershipId}
```

** Get a team member by the membership unique id. All team members have read access for this resource. Hide sensitive attributes from the response by toggling membership privacy in the Console. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| membershipId | string | **Required** Membership ID. |  |


```http request
PATCH https://cloud.appwrite.io/v1/teams/{teamId}/memberships/{membershipId}
```

** Modify the roles of a team member. Only team members with the owner role have access to this endpoint. Learn more about [roles and permissions](https://appwrite.io/docs/permissions).
 **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| membershipId | string | **Required** Membership ID. |  |
| roles | array | An array of strings. Use this param to set the user's roles in the team. A role can be any string. Learn more about [roles and permissions](https://appwrite.io/docs/permissions). Maximum of 100 roles are allowed, each 81 characters long. |  |


```http request
DELETE https://cloud.appwrite.io/v1/teams/{teamId}/memberships/{membershipId}
```

** This endpoint allows a user to leave a team or for a team owner to delete the membership of any other team member. You can also use this endpoint to delete a user membership even if it is not accepted. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| membershipId | string | **Required** Membership ID. |  |


```http request
PATCH https://cloud.appwrite.io/v1/teams/{teamId}/memberships/{membershipId}/status
```

** Use this endpoint to allow a user to accept an invitation to join a team after being redirected back to your app from the invitation email received by the user.

If the request is successful, a session for the user is automatically created.
 **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| membershipId | string | **Required** Membership ID. |  |
| userId | string | User ID. |  |
| secret | string | Secret key. |  |


```http request
GET https://cloud.appwrite.io/v1/teams/{teamId}/prefs
```

** Get the team's shared preferences by its unique ID. If a preference doesn't need to be shared by all team members, prefer storing them in [user preferences](https://appwrite.io/docs/references/cloud/client-web/account#getPrefs). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |


```http request
PUT https://cloud.appwrite.io/v1/teams/{teamId}/prefs
```

** Update the team's preferences by its unique ID. The object you pass is stored as is and replaces any previous value. The maximum allowed prefs size is 64kB and throws an error if exceeded. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| prefs | object | Prefs key-value JSON object. | {} |


```http request
GET https://cloud.appwrite.io/v1/teams/{teamId}/sso/domains
```

** List the domains a team claimed for single sign-on, with their verification status and the TXT record that proves each one. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| queries | array | Array of query strings generated using the Query class provided by the SDK. [Learn more about queries](https://appwrite.io/docs/queries). Maximum of 100 queries are allowed, each 4096 characters long. You may filter on the following attributes: domain, status | [] |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. | 1 |


```http request
POST https://cloud.appwrite.io/v1/teams/{teamId}/sso/domains
```

** Claim a domain for the team's single sign-on. Prove the team owns it by adding the TXT record the response names (`recordName` holding `recordValue`), then verify it with `updateSSODomainStatus`. The team's identity providers sign in only emails on its verified domains. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| domain | string | Domain, for example `example.com`. |  |


```http request
GET https://cloud.appwrite.io/v1/teams/{teamId}/sso/domains/{domainId}
```

** Get one of a team's SSO domains, with its verification status and the TXT record that proves it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| domainId | string | **Required** Domain ID. |  |


```http request
DELETE https://cloud.appwrite.io/v1/teams/{teamId}/sso/domains/{domainId}
```

** Release one of a team's SSO domains. The team's identity providers stop signing in emails on it; people who already joined stay members. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| domainId | string | **Required** Domain ID. |  |


```http request
PATCH https://cloud.appwrite.io/v1/teams/{teamId}/sso/domains/{domainId}/status
```

** Verify a team's SSO domain: checks the TXT record the domain names (`recordName` holding `recordValue`), and marks the domain verified when it is there. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| domainId | string | **Required** Domain ID. |  |


```http request
GET https://cloud.appwrite.io/v1/teams/{teamId}/sso/providers
```

** List the team's identity providers for single sign-on. Client secrets are never returned. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| queries | array | Array of query strings generated using the Query class provided by the SDK. [Learn more about queries](https://appwrite.io/docs/queries). Maximum of 100 queries are allowed, each 4096 characters long. You may filter on the following attributes: name, type, enabled | [] |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. | 1 |


```http request
POST https://cloud.appwrite.io/v1/teams/{teamId}/sso/providers/oidc
```

** Connect an OpenID Connect identity provider to the team for single sign-on. People with an email on one of the team's verified SSO domains sign in through it and join the team with its roles. Pass the discovery URL; the authorization, token and user info URLs override what it publishes. Only team owners can connect identity providers. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| name | string | Name people see when they choose how to sign in, for example `Okta`. |  |
| roles | array | Roles people get when they join the team through this identity provider, for example `["developer"]`. At least one is required. |  |
| clientId | string | Client ID of the application registered at the identity provider. |  |
| clientSecret | string | Client secret of that application. |  |
| wellKnownURL | string | OpenID Connect discovery URL, for example `https://example.okta.com/.well-known/openid-configuration`. |  |
| authorizationURL | string | Authorization endpoint. Required without a discovery URL. |  |
| tokenURL | string | Token endpoint. Required without a discovery URL. |  |
| userInfoURL | string | User info endpoint. Required without a discovery URL. |  |
| enabled | boolean | Whether people can sign in through the identity provider. | 1 |


```http request
PUT https://cloud.appwrite.io/v1/teams/{teamId}/sso/providers/oidc/{providerId}
```

** Update one of the team's OpenID Connect identity providers. Omit the client secret to keep the stored one. Only team owners can change identity providers. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| providerId | string | **Required** Identity provider ID. |  |
| name | string | Name people see when they choose how to sign in. |  |
| roles | array | Roles people get when they join the team through this identity provider. At least one is required. |  |
| clientId | string | Client ID of the application registered at the identity provider. |  |
| clientSecret | string | Client secret of that application. Omit to keep the stored one. |  |
| wellKnownURL | string | OpenID Connect discovery URL. |  |
| authorizationURL | string | Authorization endpoint. Required without a discovery URL. |  |
| tokenURL | string | Token endpoint. Required without a discovery URL. |  |
| userInfoURL | string | User info endpoint. Required without a discovery URL. |  |
| enabled | boolean | Whether people can sign in through the identity provider. | 1 |


```http request
GET https://cloud.appwrite.io/v1/teams/{teamId}/sso/providers/{providerId}
```

** Get one of the team's identity providers for single sign-on. The client secret is never returned. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| providerId | string | **Required** Identity provider ID. |  |


```http request
DELETE https://cloud.appwrite.io/v1/teams/{teamId}/sso/providers/{providerId}
```

** Disconnect one of the team's identity providers. People who joined through it stay members. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| providerId | string | **Required** Identity provider ID. |  |


```http request
PATCH https://cloud.appwrite.io/v1/teams/{teamId}/sso/required
```

** Require single sign-on for a team, or stop requiring it. While required, members with an email on the team's verified domains can reach the team only on a session from single sign-on. Owners are never required: they can always sign in with any method, so a broken identity provider cannot lock the team out. Requiring it needs a verified domain and an enabled identity provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| teamId | string | **Required** Team ID. |  |
| required | boolean | Whether members on the team's verified domains must reach it through single sign-on. Owners are exempt and can always sign in with any method. |  |

