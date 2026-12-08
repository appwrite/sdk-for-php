```php
<?php

use Appwrite\Client;
use Appwrite\Services\Logs;

$client = (new Client())
    ->setEndpoint('https://<REGION>.cloud.appwrite.io/v1') // Your API Endpoint
    ->setProject('<YOUR_PROJECT_ID>') // Your project ID
    ->setKey('<YOUR_API_KEY>'); // Your secret API key

$logs = new Logs($client);

$result = $logs->list(
    resourceType: 'functions', // optional
    resourceId: '<RESOURCE_ID>', // optional
    queries: [], // optional
    total: false // optional
);
```
