# Proxy Service


```http request
POST https://cloud.appwrite.io/v1/proxy/invalidations
```

** Create a new CDN cache invalidation for a domain. Executes a hard purge of cached content.

Depending on type, the invalidation purges a single cache tag, a single URL path, or all cached content for the domain.

Domains that route to a function do not support cache invalidation. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| domain | string | Domain name. |  |
| type | string | Type of reference passed. Allowed values are: tag, path, all |  |
| reference | string | Reference to invalidate. Depending on type this can be: cache tag name (up to 128 characters), URL path (up to 2048 characters). Not required when type is all. |  |


```http request
GET https://cloud.appwrite.io/v1/proxy/rules
```

** Get a list of all the proxy rules. You can use the query params to filter your results. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| queries | array | Array of query strings generated using the Query class provided by the SDK. [Learn more about queries](https://appwrite.io/docs/databases#querying-documents). Maximum of 100 queries are allowed, each 4096 characters long. You may filter on the following attributes: domain, type, trigger, deploymentResourceType, deploymentResourceId, deploymentId, deploymentVcsProviderBranch, protocol | [] |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. | 1 |


```http request
POST https://cloud.appwrite.io/v1/proxy/rules/api
```

** Create a new proxy rule for serving Appwrite's API on custom domain.

Rule ID is automatically generated as MD5 hash of a rule domain for performance purposes. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| domain | string | Domain name. |  |


```http request
POST https://cloud.appwrite.io/v1/proxy/rules/function
```

** Create a new proxy rule for executing Appwrite Function on custom domain.

Rule ID is automatically generated as MD5 hash of a rule domain for performance purposes. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| domain | string | Domain name. |  |
| functionId | string | ID of function to be executed. |  |
| branch | string | Name of VCS branch to deploy changes automatically |  |


```http request
POST https://cloud.appwrite.io/v1/proxy/rules/redirect
```

** Create a new proxy rule for to redirect from custom domain to another domain.

Rule ID is automatically generated as MD5 hash of a rule domain for performance purposes. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| domain | string | Domain name. |  |
| url | string | Target URL of redirection |  |
| statusCode | string | Status code of redirection |  |
| resourceId | string | ID of parent resource. |  |
| resourceType | string | Type of parent resource. |  |


```http request
POST https://cloud.appwrite.io/v1/proxy/rules/site
```

** Create a new proxy rule for serving Appwrite Site on custom domain.

Rule ID is automatically generated as MD5 hash of a rule domain for performance purposes. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| domain | string | Domain name. |  |
| siteId | string | ID of site to be executed. |  |
| branch | string | Name of VCS branch to deploy changes automatically |  |


```http request
POST https://cloud.appwrite.io/v1/proxy/rules/smtp
```

** Create an SMTP ingress rule that asynchronously executes an Appwrite Function for incoming email. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| domain | string | Domain that receives email. |  |
| functionId | string | ID of function to execute. |  |
| branch | string | Name of VCS branch to deploy changes automatically. |  |


```http request
GET https://cloud.appwrite.io/v1/proxy/rules/{ruleId}
```

** Get a proxy rule by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| ruleId | string | **Required** Rule ID. |  |


```http request
DELETE https://cloud.appwrite.io/v1/proxy/rules/{ruleId}
```

** Delete a proxy rule by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| ruleId | string | **Required** Rule ID. |  |


```http request
PATCH https://cloud.appwrite.io/v1/proxy/rules/{ruleId}/function
```

** Update the function and VCS branch a function proxy rule executes. The rule domain cannot be changed. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| ruleId | string | **Required** Rule ID. |  |
| functionId | string | ID of function to be executed. |  |
| branch | string | Name of VCS branch to deploy changes automatically |  |


```http request
PATCH https://cloud.appwrite.io/v1/proxy/rules/{ruleId}/redirect
```

** Update the target URL, status code and parent resource of a redirect proxy rule. The rule domain cannot be changed. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| ruleId | string | **Required** Rule ID. |  |
| url | string | Target URL of redirection |  |
| statusCode | string | Status code of redirection |  |
| resourceId | string | ID of parent resource. |  |
| resourceType | string | Type of parent resource. |  |


```http request
PATCH https://cloud.appwrite.io/v1/proxy/rules/{ruleId}/site
```

** Update the site and VCS branch a site proxy rule serves. The rule domain cannot be changed. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| ruleId | string | **Required** Rule ID. |  |
| siteId | string | ID of site to be executed. |  |
| branch | string | Name of VCS branch to deploy changes automatically |  |


```http request
PATCH https://cloud.appwrite.io/v1/proxy/rules/{ruleId}/status
```

** If not succeeded yet, retry verification process of a proxy rule domain. This endpoint triggers domain verification by checking DNS records. If verification is successful, a TLS certificate will be automatically provisioned for the domain asynchronously in the background. A verified rule whose certificate renewal failed or is blocked, or whose certificate expired, is checked the same way, and its certificate renewed in the background.

A domain may also be assigned to a project with a TXT record at `_appwrite.<domain>` holding the project ID. The record is optional until another project tries to add the domain: from then on, an unverified rule verifies only once the record holds this project's ID, as listed in the rule's records. A domain assigned to another project never verifies here, and publishing the record lets this project claim a domain another one holds. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| ruleId | string | **Required** Rule ID. |  |

