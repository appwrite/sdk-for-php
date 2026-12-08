```php
<?php

use Appwrite\Client;
use Appwrite\InputFile;
use Appwrite\Services\Sandboxes;

$client = (new Client())
    ->setEndpoint('https://<REGION>.cloud.appwrite.io/v1') // Your API Endpoint
    ->setProject('<YOUR_PROJECT_ID>') // Your project ID
    ->setKey('<YOUR_API_KEY>'); // Your secret API key

$sandboxes = new Sandboxes($client);

$result = $sandboxes->createFile(
    sandboxId: '<SANDBOX_ID>',
    xpath: '<PATH>',
    file: InputFile::withPath('file.png')
);
```
