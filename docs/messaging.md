# Messaging Service


```http request
GET https://cloud.appwrite.io/v1/messaging/messages
```

** Get a list of all messages from the current Appwrite project. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| queries | array | Array of query strings generated using the Query class provided by the SDK. [Learn more about queries](https://appwrite.io/docs/queries). Maximum of 100 queries are allowed, each 4096 characters long. You may filter on the following attributes: scheduledAt, deliveredAt, deliveredTotal, status, description, providerType, users, targets | [] |
| search | string | Search term to filter your list results. Max length: 256 chars. |  |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. | 1 |


```http request
POST https://cloud.appwrite.io/v1/messaging/messages/email
```

** Create a new email message. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| messageId | string | Message ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| subject | string | Email Subject. |  |
| content | string | Email Content. |  |
| topics | array | List of Topic IDs. | [] |
| users | array | List of User IDs. | [] |
| targets | array | List of Targets IDs. | [] |
| cc | array | Array of target IDs to be added as CC. | [] |
| bcc | array | Array of target IDs to be added as BCC. | [] |
| attachments | array | Array of compound ID strings of bucket IDs and file IDs to be attached to the email. They should be formatted as <BUCKET_ID>:<FILE_ID>. | [] |
| draft | boolean | Is message a draft |  |
| html | boolean | Is content of type HTML |  |
| scheduledAt | string | Scheduled delivery time for message in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format. DateTime value must be in future. |  |
| replyToEmail | string | Email address to reply to. If not set, defaults to the sender email address. |  |
| replyToName | string | Name of the reply to recipient. If not set, defaults to the sender name. |  |
| emails | array | List of email addresses to send the message to. Use this to deliver to recipients that are not backed by an Appwrite user, target, or topic. | [] |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/messages/email/{messageId}
```

** Update an email message by its unique ID. This endpoint only works on messages that are in draft status. Messages that are already processing, sent, or failed cannot be updated.
 **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| messageId | string | **Required** Message ID. |  |
| topics | array | List of Topic IDs. |  |
| users | array | List of User IDs. |  |
| targets | array | List of Targets IDs. |  |
| subject | string | Email Subject. |  |
| content | string | Email Content. |  |
| draft | boolean | Is message a draft |  |
| html | boolean | Is content of type HTML |  |
| cc | array | Array of target IDs to be added as CC. |  |
| bcc | array | Array of target IDs to be added as BCC. |  |
| scheduledAt | string | Scheduled delivery time for message in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format. DateTime value must be in future. |  |
| attachments | array | Array of compound ID strings of bucket IDs and file IDs to be attached to the email. They should be formatted as <BUCKET_ID>:<FILE_ID>. |  |
| replyToEmail | string | Email address to reply to. Pass an empty string to restore the provider or sender default. |  |
| replyToName | string | Name of the reply to recipient. Pass an empty string to restore the provider or sender default. |  |
| emails | array | List of email addresses to send the message to. Use this to deliver to recipients that are not backed by an Appwrite user, target, or topic. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/messages/push
```

** Create a new push notification. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| messageId | string | Message ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| title | string | Title for push notification. |  |
| body | string | Body for push notification. |  |
| topics | array | List of Topic IDs. | [] |
| users | array | List of User IDs. | [] |
| targets | array | List of Targets IDs. | [] |
| data | object | Additional key-value pair data for push notification. | {} |
| action | string | Action for push notification. |  |
| image | string | Image for push notification. Must be a compound bucket ID to file ID of a jpeg, png, or bmp image in Appwrite Storage. It should be formatted as <BUCKET_ID>:<FILE_ID>. |  |
| icon | string | Icon for push notification. Available only for Android and Web Platform. |  |
| sound | string | Sound for push notification. Available only for Android and iOS Platform. |  |
| color | string | Color for push notification. Available only for Android Platform. |  |
| tag | string | Tag for push notification. Available only for Android Platform. |  |
| badge | integer | Badge for push notification. Available only for iOS Platform. | -1 |
| draft | boolean | Is message a draft |  |
| scheduledAt | string | Scheduled delivery time for message in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format. DateTime value must be in future. |  |
| contentAvailable | boolean | If set to true, the notification will be delivered in the background. Available only for iOS Platform. |  |
| critical | boolean | If set to true, the notification will be marked as critical. This requires the app to have the critical notification entitlement. Available only for iOS Platform. |  |
| priority | string | Set the notification priority. "normal" will consider device state and may not deliver notifications immediately. "high" will always attempt to immediately deliver the notification. | high |
| channelId | string | ID of the notification channel to deliver the notification on. The app must have already created a channel with this ID, otherwise the channel from the app manifest is used. Available only for Android Platform. |  |
| mutableContent | boolean | If set to true, iOS runs the app's notification service extension before showing the notification, so it can change the content. Pushes with an image always set it. Available only for iOS Platform. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/messages/push/{messageId}
```

** Update a push notification by its unique ID. This endpoint only works on messages that are in draft status. Messages that are already processing, sent, or failed cannot be updated.
 **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| messageId | string | **Required** Message ID. |  |
| topics | array | List of Topic IDs. |  |
| users | array | List of User IDs. |  |
| targets | array | List of Targets IDs. |  |
| title | string | Title for push notification. |  |
| body | string | Body for push notification. |  |
| data | object | Additional Data for push notification. | {} |
| action | string | Action for push notification. |  |
| image | string | Image for push notification. Must be a compound bucket ID to file ID of a jpeg, png, or bmp image in Appwrite Storage. It should be formatted as <BUCKET_ID>:<FILE_ID>. |  |
| icon | string | Icon for push notification. Available only for Android and Web platforms. |  |
| sound | string | Sound for push notification. Available only for Android and iOS platforms. |  |
| color | string | Color for push notification. Available only for Android platforms. |  |
| tag | string | Tag for push notification. Available only for Android platforms. |  |
| badge | integer | Badge for push notification. Available only for iOS platforms. |  |
| draft | boolean | Is message a draft |  |
| scheduledAt | string | Scheduled delivery time for message in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format. DateTime value must be in future. |  |
| contentAvailable | boolean | If set to true, the notification will be delivered in the background. Available only for iOS Platform. |  |
| critical | boolean | If set to true, the notification will be marked as critical. This requires the app to have the critical notification entitlement. Available only for iOS Platform. |  |
| priority | string | Set the notification priority. "normal" will consider device battery state and may send notifications later. "high" will always attempt to immediately deliver the notification. |  |
| channelId | string | ID of the notification channel to deliver the notification on. The app must have already created a channel with this ID, otherwise the channel from the app manifest is used. Pass an empty string to clear it. Available only for Android platforms. |  |
| mutableContent | boolean | If set to true, iOS runs the app's notification service extension before showing the notification, so it can change the content. Pushes with an image always set it. Available only for iOS Platform. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/messages/sms
```

** Create a new SMS message. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| messageId | string | Message ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| content | string | SMS Content. |  |
| topics | array | List of Topic IDs. | [] |
| users | array | List of User IDs. | [] |
| targets | array | List of Targets IDs. | [] |
| draft | boolean | Is message a draft |  |
| scheduledAt | string | Scheduled delivery time for message in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format. DateTime value must be in future. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/messages/sms
```

** Create a new SMS message. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| messageId | string | Message ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| content | string | SMS Content. |  |
| topics | array | List of Topic IDs. | [] |
| users | array | List of User IDs. | [] |
| targets | array | List of Targets IDs. | [] |
| draft | boolean | Is message a draft |  |
| scheduledAt | string | Scheduled delivery time for message in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format. DateTime value must be in future. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/messages/sms/{messageId}
```

** Update an SMS message by its unique ID. This endpoint only works on messages that are in draft status. Messages that are already processing, sent, or failed cannot be updated.
 **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| messageId | string | **Required** Message ID. |  |
| topics | array | List of Topic IDs. |  |
| users | array | List of User IDs. |  |
| targets | array | List of Targets IDs. |  |
| content | string | Email Content. |  |
| draft | boolean | Is message a draft |  |
| scheduledAt | string | Scheduled delivery time for message in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format. DateTime value must be in future. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/messages/sms/{messageId}
```

** Update an SMS message by its unique ID. This endpoint only works on messages that are in draft status. Messages that are already processing, sent, or failed cannot be updated.
 **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| messageId | string | **Required** Message ID. |  |
| topics | array | List of Topic IDs. |  |
| users | array | List of User IDs. |  |
| targets | array | List of Targets IDs. |  |
| content | string | Email Content. |  |
| draft | boolean | Is message a draft |  |
| scheduledAt | string | Scheduled delivery time for message in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format. DateTime value must be in future. |  |


```http request
GET https://cloud.appwrite.io/v1/messaging/messages/{messageId}
```

** Get a message by its unique ID.
 **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| messageId | string | **Required** Message ID. |  |


```http request
DELETE https://cloud.appwrite.io/v1/messaging/messages/{messageId}
```

** Delete a message. If the message is not a draft or scheduled, but has been sent, this will not recall the message. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| messageId | string | **Required** Message ID. |  |


```http request
GET https://cloud.appwrite.io/v1/messaging/messages/{messageId}/targets
```

** Get a list of the targets associated with a message. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| messageId | string | **Required** Message ID. |  |
| queries | array | Array of query strings generated using the Query class provided by the SDK. [Learn more about queries](https://appwrite.io/docs/queries). Maximum of 100 queries are allowed, each 4096 characters long. You may filter on the following attributes: userId, providerId, identifier, providerType | [] |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. | 1 |


```http request
GET https://cloud.appwrite.io/v1/messaging/providers
```

** Get a list of all providers from the current Appwrite project. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| queries | array | Array of query strings generated using the Query class provided by the SDK. [Learn more about queries](https://appwrite.io/docs/queries). Maximum of 100 queries are allowed, each 4096 characters long. You may filter on the following attributes: name, provider, type, enabled | [] |
| search | string | Search term to filter your list results. Max length: 256 chars. |  |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. | 1 |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/apns
```

** Create a new Apple Push Notification service provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| authKey | string | APNS authentication key. |  |
| authKeyId | string | APNS authentication key ID. |  |
| teamId | string | APNS team ID. |  |
| bundleId | string | APNS bundle ID. |  |
| sandbox | boolean | Use APNS sandbox environment. |  |
| enabled | boolean | Set as enabled. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/apns
```

** Create a new Apple Push Notification service provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| authKey | string | APNS authentication key. |  |
| authKeyId | string | APNS authentication key ID. |  |
| teamId | string | APNS team ID. |  |
| bundleId | string | APNS bundle ID. |  |
| sandbox | boolean | Use APNS sandbox environment. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/apns/{providerId}
```

** Update a Apple Push Notification service provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| authKey | string | APNS authentication key. |  |
| authKeyId | string | APNS authentication key ID. |  |
| teamId | string | APNS team ID. |  |
| bundleId | string | APNS bundle ID. |  |
| sandbox | boolean | Use APNS sandbox environment. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/apns/{providerId}
```

** Update a Apple Push Notification service provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| authKey | string | APNS authentication key. |  |
| authKeyId | string | APNS authentication key ID. |  |
| teamId | string | APNS team ID. |  |
| bundleId | string | APNS bundle ID. |  |
| sandbox | boolean | Use APNS sandbox environment. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/appwrite
```

** Create a new Appwrite push provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| qos | integer | Default QoS for topics on this provider (0 or 1). Null lets the subscriber choose. |  |
| expiry | integer | Default message retention in seconds for offline delivery. Max 7 days (604800). Applies to topics with a null expiry; the lowest across enabled Appwrite providers wins. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/appwrite/{providerId}
```

** Update an Appwrite push provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| qos | integer | Default QoS for topics on this provider (0 or 1). Null lets the subscriber choose. |  |
| expiry | integer | Default message retention in seconds for offline delivery. Max 7 days (604800). Applies to topics with a null expiry; the lowest across enabled Appwrite providers wins. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/bird-email
```

** Create a new Bird email provider. It sends email through Bird's email API with a workspace API key that holds the `emails:write` scope. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| apiKey | string | Bird workspace API key. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. Its domain must be verified in the Bird workspace. |  |
| replyToName | string | Name set in the reply to field for the mail. Default value is sender name. |  |
| replyToEmail | string | Email set in the reply to field for the mail. Default value is sender email. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/bird-email/{providerId}
```

** Update a Bird email provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| apiKey | string | Bird workspace API key. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. Its domain must be verified in the Bird workspace. |  |
| replyToName | string | Name set in the Reply To field for the mail. Default value is Sender Name. |  |
| replyToEmail | string | Email set in the Reply To field for the mail. Default value is Sender Email. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/bird-sms
```

** Create a new Bird SMS provider. It sends SMS through Bird with a workspace API key that holds the `sms:write` scope. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| from | string | Sender phone number or alphanumeric sender ID. Format phone numbers with a leading '+' and a country code, e.g., +16175551212. |  |
| apiKey | string | Bird workspace API key. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/bird-sms/{providerId}
```

** Update a Bird SMS provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| apiKey | string | Bird workspace API key. |  |
| from | string | Sender phone number or alphanumeric sender ID. Format phone numbers with a leading '+' and a country code, e.g., +16175551212. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/fcm
```

** Create a new Firebase Cloud Messaging provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| serviceAccountJSON | object | FCM service account JSON. | {} |
| enabled | boolean | Set as enabled. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/fcm
```

** Create a new Firebase Cloud Messaging provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| serviceAccountJSON | object | FCM service account JSON. | {} |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/fcm/{providerId}
```

** Update a Firebase Cloud Messaging provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| serviceAccountJSON | object | FCM service account JSON. | {} |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/fcm/{providerId}
```

** Update a Firebase Cloud Messaging provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| serviceAccountJSON | object | FCM service account JSON. | {} |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/mailgun
```

** Create a new Mailgun provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| apiKey | string | Mailgun API Key. |  |
| domain | string | Mailgun Domain. |  |
| isEuRegion | boolean | Set as EU region. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. |  |
| replyToName | string | Name set in the reply to field for the mail. Default value is sender name. Reply to name must have reply to email as well. |  |
| replyToEmail | string | Email set in the reply to field for the mail. Default value is sender email. Reply to email must have reply to name as well. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/mailgun/{providerId}
```

** Update a Mailgun provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| apiKey | string | Mailgun API Key. |  |
| domain | string | Mailgun Domain. |  |
| isEuRegion | boolean | Set as EU region. |  |
| enabled | boolean | Set as enabled. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. |  |
| replyToName | string | Name set in the reply to field for the mail. Default value is sender name. |  |
| replyToEmail | string | Email set in the reply to field for the mail. Default value is sender email. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/msg91
```

** Create a new MSG91 provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| templateId | string | Msg91 template ID |  |
| senderId | string | Msg91 sender ID. |  |
| authKey | string | Msg91 auth key. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/msg91/{providerId}
```

** Update a MSG91 provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| templateId | string | Msg91 template ID. |  |
| senderId | string | Msg91 sender ID. |  |
| authKey | string | Msg91 auth key. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/resend
```

** Create a new Resend provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| apiKey | string | Resend API key. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. |  |
| replyToName | string | Name set in the reply to field for the mail. Default value is sender name. |  |
| replyToEmail | string | Email set in the reply to field for the mail. Default value is sender email. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/resend/{providerId}
```

** Update a Resend provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| apiKey | string | Resend API key. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. |  |
| replyToName | string | Name set in the Reply To field for the mail. Default value is Sender Name. |  |
| replyToEmail | string | Email set in the Reply To field for the mail. Default value is Sender Email. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/sendgrid
```

** Create a new Sendgrid provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| apiKey | string | Sendgrid API key. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. |  |
| replyToName | string | Name set in the reply to field for the mail. Default value is sender name. |  |
| replyToEmail | string | Email set in the reply to field for the mail. Default value is sender email. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/sendgrid/{providerId}
```

** Update a Sendgrid provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| apiKey | string | Sendgrid API key. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. |  |
| replyToName | string | Name set in the Reply To field for the mail. Default value is Sender Name. |  |
| replyToEmail | string | Email set in the Reply To field for the mail. Default value is Sender Email. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/ses
```

** Create a new Amazon SES provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| accessKey | string | AWS access key ID. |  |
| secretKey | string | AWS secret access key. |  |
| region | string | AWS region, for example us-east-1. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. |  |
| replyToName | string | Name set in the reply to field for the mail. Default value is sender name. |  |
| replyToEmail | string | Email set in the reply to field for the mail. Default value is sender email. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/ses/{providerId}
```

** Update an Amazon SES provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| accessKey | string | AWS access key ID. |  |
| secretKey | string | AWS secret access key. |  |
| region | string | AWS region, for example us-east-1. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. |  |
| replyToName | string | Name set in the Reply To field for the mail. Default value is Sender Name. |  |
| replyToEmail | string | Email set in the Reply To field for the mail. Default value is Sender Email. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/smtp
```

** Create a new SMTP provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| host | string | SMTP hosts. Either a single hostname or multiple semicolon-delimited hostnames. You can also specify a different port for each host such as `smtp1.example.com:25;smtp2.example.com`. You can also specify encryption type, for example: `tls://smtp1.example.com:587;ssl://smtp2.example.com:465"`. Hosts will be tried in order. |  |
| port | integer | The default SMTP server port. | 587 |
| username | string | Authentication username. |  |
| password | string | Authentication password. |  |
| encryption | string | Encryption type. Can be omitted, 'ssl', or 'tls' |  |
| autoTLS | boolean | Enable SMTP AutoTLS feature. | 1 |
| mailer | string | The value to use for the X-Mailer header. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. |  |
| replyToName | string | Name set in the reply to field for the mail. Default value is sender name. |  |
| replyToEmail | string | Email set in the reply to field for the mail. Default value is sender email. |  |
| enabled | boolean | Set as enabled. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/smtp
```

** Create a new SMTP provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| host | string | SMTP hosts. Either a single hostname or multiple semicolon-delimited hostnames. You can also specify a different port for each host such as `smtp1.example.com:25;smtp2.example.com`. You can also specify encryption type, for example: `tls://smtp1.example.com:587;ssl://smtp2.example.com:465"`. Hosts will be tried in order. |  |
| port | integer | The default SMTP server port. | 587 |
| username | string | Authentication username. |  |
| password | string | Authentication password. |  |
| encryption | string | Encryption type. Can be omitted, 'ssl', or 'tls' |  |
| autoTLS | boolean | Enable SMTP AutoTLS feature. | 1 |
| mailer | string | The value to use for the X-Mailer header. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. |  |
| replyToName | string | Name set in the reply to field for the mail. Default value is sender name. |  |
| replyToEmail | string | Email set in the reply to field for the mail. Default value is sender email. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/smtp/{providerId}
```

** Update a SMTP provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| host | string | SMTP hosts. Either a single hostname or multiple semicolon-delimited hostnames. You can also specify a different port for each host such as `smtp1.example.com:25;smtp2.example.com`. You can also specify encryption type, for example: `tls://smtp1.example.com:587;ssl://smtp2.example.com:465"`. Hosts will be tried in order. |  |
| port | integer | SMTP port. |  |
| username | string | Authentication username. |  |
| password | string | Authentication password. |  |
| encryption | string | Encryption type. Can be 'ssl' or 'tls' |  |
| autoTLS | boolean | Enable SMTP AutoTLS feature. |  |
| mailer | string | The value to use for the X-Mailer header. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. |  |
| replyToName | string | Name set in the Reply To field for the mail. Default value is Sender Name. |  |
| replyToEmail | string | Email set in the Reply To field for the mail. Default value is Sender Email. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/smtp/{providerId}
```

** Update a SMTP provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| host | string | SMTP hosts. Either a single hostname or multiple semicolon-delimited hostnames. You can also specify a different port for each host such as `smtp1.example.com:25;smtp2.example.com`. You can also specify encryption type, for example: `tls://smtp1.example.com:587;ssl://smtp2.example.com:465"`. Hosts will be tried in order. |  |
| port | integer | SMTP port. |  |
| username | string | Authentication username. |  |
| password | string | Authentication password. |  |
| encryption | string | Encryption type. Can be 'ssl' or 'tls' |  |
| autoTLS | boolean | Enable SMTP AutoTLS feature. |  |
| mailer | string | The value to use for the X-Mailer header. |  |
| fromName | string | Sender Name. |  |
| fromEmail | string | Sender email address. |  |
| replyToName | string | Name set in the Reply To field for the mail. Default value is Sender Name. |  |
| replyToEmail | string | Email set in the Reply To field for the mail. Default value is Sender Email. |  |
| enabled | boolean | Set as enabled. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/telesign
```

** Create a new Telesign provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| from | string | Sender Phone number. Format this number with a leading '+' and a country code, e.g., +16175551212. |  |
| customerId | string | Telesign customer ID. |  |
| apiKey | string | Telesign API key. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/telesign/{providerId}
```

** Update a Telesign provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| customerId | string | Telesign customer ID. |  |
| apiKey | string | Telesign API key. |  |
| from | string | Sender number. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/textmagic
```

** Create a new Textmagic provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| from | string | Sender Phone number. Format this number with a leading '+' and a country code, e.g., +16175551212. |  |
| username | string | Textmagic username. |  |
| apiKey | string | Textmagic apiKey. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/textmagic/{providerId}
```

** Update a Textmagic provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| username | string | Textmagic username. |  |
| apiKey | string | Textmagic apiKey. |  |
| from | string | Sender number. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/twilio
```

** Create a new Twilio provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| from | string | Sender phone number or alphanumeric sender ID. Format phone numbers with a leading '+' and a country code, e.g., +16175551212. |  |
| accountSid | string | Twilio account secret ID. |  |
| authToken | string | Twilio authentication token. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/twilio/{providerId}
```

** Update a Twilio provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| accountSid | string | Twilio account secret ID. |  |
| authToken | string | Twilio authentication token. |  |
| from | string | Sender phone number or alphanumeric sender ID. Format phone numbers with a leading '+' and a country code, e.g., +16175551212. |  |


```http request
POST https://cloud.appwrite.io/v1/messaging/providers/vonage
```

** Create a new Vonage provider. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | Provider ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| name | string | Provider name. |  |
| from | string | Sender Phone number. Format this number with a leading '+' and a country code, e.g., +16175551212. |  |
| apiKey | string | Vonage API key. |  |
| apiSecret | string | Vonage API secret. |  |
| enabled | boolean | Set as enabled. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/providers/vonage/{providerId}
```

** Update a Vonage provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |
| name | string | Provider name. |  |
| enabled | boolean | Set as enabled. |  |
| apiKey | string | Vonage API key. |  |
| apiSecret | string | Vonage API secret. |  |
| from | string | Sender number. |  |


```http request
GET https://cloud.appwrite.io/v1/messaging/providers/{providerId}
```

** Get a provider by its unique ID.
 **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |


```http request
DELETE https://cloud.appwrite.io/v1/messaging/providers/{providerId}
```

** Delete a provider by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| providerId | string | **Required** Provider ID. |  |


```http request
GET https://cloud.appwrite.io/v1/messaging/topics
```

** Get a list of all topics from the current Appwrite project. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| queries | array | Array of query strings generated using the Query class provided by the SDK. [Learn more about queries](https://appwrite.io/docs/queries). Maximum of 100 queries are allowed, each 4096 characters long. You may filter on the following attributes: name, description, emailTotal, smsTotal, pushTotal | [] |
| search | string | Search term to filter your list results. Max length: 256 chars. |  |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. | 1 |


```http request
POST https://cloud.appwrite.io/v1/messaging/topics
```

** Create a new topic. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| topicId | string | Topic ID. Choose a custom Topic ID or a new Topic ID. |  |
| name | string | Topic Name. |  |
| subscribe | array | An array of role strings with subscribe permission. By default all users are granted with any subscribe permission. [learn more about roles](https://appwrite.io/docs/permissions#permission-roles). Maximum of 100 roles are allowed, each 64 characters long. | [&quot;users&quot;] |
| qos | integer | MQTT delivery quality of service for this topic. 0 is fire-and-forget (delivered only to clients connected at publish time). 1 persists each message and replays it when a client reconnects without having acknowledged it. Null lets the subscriber choose. |  |
| expiry | integer | Message retention in seconds for offline delivery. Max 7 days (604800). Null inherits the lowest expiry of the project's enabled Appwrite providers, or the 7-day ledger window if none sets one. |  |
| description | string | Optional description for the topic. |  |


```http request
GET https://cloud.appwrite.io/v1/messaging/topics/{topicId}
```

** Get a topic by its unique ID.
 **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| topicId | string | **Required** Topic ID. |  |


```http request
PATCH https://cloud.appwrite.io/v1/messaging/topics/{topicId}
```

** Update a topic by its unique ID.
 **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| topicId | string | **Required** Topic ID. |  |
| name | string | Topic Name. |  |
| subscribe | array | An array of role strings with subscribe permission. By default all users are granted with any subscribe permission. [learn more about roles](https://appwrite.io/docs/permissions#permission-roles). Maximum of 100 roles are allowed, each 64 characters long. |  |
| qos | integer | MQTT delivery quality of service for this topic. 0 is fire-and-forget (delivered only to clients connected at publish time). 1 persists each message and replays it when a client reconnects without having acknowledged it. Null lets the subscriber choose. |  |
| expiry | integer | Message retention in seconds for offline delivery. Max 7 days (604800). Null inherits the lowest expiry of the project's enabled Appwrite providers, or the 7-day ledger window if none sets one. |  |
| description | string | Optional description for the topic. |  |


```http request
DELETE https://cloud.appwrite.io/v1/messaging/topics/{topicId}
```

** Delete a topic by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| topicId | string | **Required** Topic ID. |  |


```http request
GET https://cloud.appwrite.io/v1/messaging/topics/{topicId}/subscribers
```

** Get a list of all subscribers from the current Appwrite project. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| topicId | string | **Required** Topic ID. The topic ID subscribed to. |  |
| queries | array | Array of query strings generated using the Query class provided by the SDK. [Learn more about queries](https://appwrite.io/docs/queries). Maximum of 100 queries are allowed, each 4096 characters long. You may filter on the following attributes: targetId, topicId, userId, providerType | [] |
| search | string | Search term to filter your list results. Max length: 256 chars. |  |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. | 1 |


```http request
POST https://cloud.appwrite.io/v1/messaging/topics/{topicId}/subscribers
```

** Create a new subscriber. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| topicId | string | **Required** Topic ID. The topic ID to subscribe to. |  |
| subscriberId | string | Subscriber ID. Choose a custom Subscriber ID or a new Subscriber ID. |  |
| targetId | string | Target ID. The target ID to link to the specified Topic ID. |  |


```http request
GET https://cloud.appwrite.io/v1/messaging/topics/{topicId}/subscribers/{subscriberId}
```

** Get a subscriber by its unique ID.
 **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| topicId | string | **Required** Topic ID. The topic ID subscribed to. |  |
| subscriberId | string | **Required** Subscriber ID. |  |


```http request
DELETE https://cloud.appwrite.io/v1/messaging/topics/{topicId}/subscribers/{subscriberId}
```

** Delete a subscriber by its unique ID. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| topicId | string | **Required** Topic ID. The topic ID subscribed to. |  |
| subscriberId | string | **Required** Subscriber ID. |  |

