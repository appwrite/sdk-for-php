```php
<?php

use Appwrite\Client;
use Appwrite\Services\Sandboxes;
use Appwrite\Enums\SandboxImage;

$client = (new Client())
    ->setEndpoint('https://<REGION>.cloud.appwrite.io/v1') // Your API Endpoint
    ->setProject('<YOUR_PROJECT_ID>') // Your project ID
    ->setKey('<YOUR_API_KEY>'); // Your secret API key

$sandboxes = new Sandboxes($client);

$result = $sandboxes->create(
    sandboxId: '<SANDBOX_ID>',
    image: SandboxImage::NODE22(),
    specification: 's-0.5vcpu-512mb', // optional
    timeout: 0, // optional
    idleTimeout: 60, // optional
    variables: [] // optional
);
```
