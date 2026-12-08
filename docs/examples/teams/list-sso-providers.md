```php
<?php

use Appwrite\Client;
use Appwrite\Services\Teams;

$client = (new Client())
    ->setEndpoint('https://<REGION>.cloud.appwrite.io/v1') // Your API Endpoint
    ->setProject('<YOUR_PROJECT_ID>') // Your project ID
    ->setKey('<YOUR_API_KEY>'); // Your secret API key

$teams = new Teams($client);

$result = $teams->listSSOProviders(
    teamId: '<TEAM_ID>',
    queries: [], // optional
    total: false // optional
);
```
