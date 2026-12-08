```php
<?php

use Appwrite\Client;
use Appwrite\Services\Teams;

$client = (new Client())
    ->setEndpoint('https://<REGION>.cloud.appwrite.io/v1') // Your API Endpoint
    ->setProject('<YOUR_PROJECT_ID>') // Your project ID
    ->setKey('<YOUR_API_KEY>'); // Your secret API key

$teams = new Teams($client);

$result = $teams->updateOidcSsoProvider(
    teamId: '<TEAM_ID>',
    providerId: '<PROVIDER_ID>',
    name: '<NAME>',
    roles: [],
    clientId: '<CLIENT_ID>',
    clientSecret: '<CLIENT_SECRET>', // optional
    wellKnownURL: null, // optional
    authorizationURL: null, // optional
    tokenURL: null, // optional
    userInfoURL: null, // optional
    enabled: false // optional
);
```
