```php
<?php

use Appwrite\Client;
use Appwrite\Services\Sandboxes;

$client = (new Client())
    ->setEndpoint('https://<REGION>.cloud.appwrite.io/v1') // Your API Endpoint
    ->setProject('<YOUR_PROJECT_ID>') // Your project ID
    ->setKey('<YOUR_API_KEY>'); // Your secret API key

$sandboxes = new Sandboxes($client);

$result = $sandboxes->createProcess(
    sandboxId: '<SANDBOX_ID>',
    command: '<COMMAND>', // optional
    pty: false, // optional
    cols: 1, // optional
    rows: 1 // optional
);
```
