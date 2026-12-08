# Logs Service


```http request
GET https://cloud.appwrite.io/v1/logs
```

** List the log lines a resource wrote to stdout and stderr, newest first. Leave out resourceType and resourceId to list every resource in the project. Each row is stamped with the region that served it. Results are limited to your plan's log retention. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| resourceType | string | Type of the resource that wrote the logs. Leave out, together with resourceId, to list logs from every resource in the project. |  |
| resourceId | string | ID of the resource that wrote the logs. Leave out, together with resourceType, to list logs from every resource in the project. |  |
| queries | array | Array of query strings generated using the Query class provided by the SDK. [Learn more about queries](https://appwrite.io/docs/databases#querying-documents). Maximum of 100 queries are allowed, each 4096 characters long. Functions and sites require a deploymentId equal filter. You may also filter on region, stream and timestamp, and on resourceType and resourceId when listing the whole project. | [] |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. | 1 |


```http request
GET https://cloud.appwrite.io/v1/logs/{logId}
```

** Get a log line by its unique ID. The log must belong to the given resource and fall within your plan's log retention. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| logId | string | **Required** Log ID. |  |
| resourceType | string | **Required** Type of the resource that wrote the log. |  |
| resourceId | string | **Required** ID of the resource that wrote the log. |  |

