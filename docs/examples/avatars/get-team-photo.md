```php
<?php

use Appwrite\Client;
use Appwrite\Services\Avatars;

$client = (new Client())
    ->setEndpoint('https://<REGION>.cloud.appwrite.io/v1') // Your API Endpoint
    ->setProject('<YOUR_PROJECT_ID>') // Your project ID
    ->setSession(''); // The user session to authenticate with

$avatars = new Avatars($client);

$result = $avatars->getTeamPhoto(
    teamId: '<TEAM_ID>',
    width: 0, // optional
    height: 0, // optional
    quality: 0, // optional
    output: 'png' // optional
);
```
