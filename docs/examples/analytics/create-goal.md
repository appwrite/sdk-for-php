```php
<?php

use Appwrite\Client;
use Appwrite\Services\Analytics;
use Appwrite\Enums\AnalyticsGoalType;

$client = (new Client())
    ->setEndpoint('https://<REGION>.cloud.appwrite.io/v1') // Your API Endpoint
    ->setProject('<YOUR_PROJECT_ID>') // Your project ID
    ->setKey('<YOUR_API_KEY>'); // Your secret API key

$analytics = new Analytics($client);

$result = $analytics->createGoal(
    propertyId: '<PROPERTY_ID>',
    goalId: '<GOAL_ID>',
    name: '<NAME>',
    type: AnalyticsGoalType::EVENT(),
    eventName: '<EVENT_NAME>', // optional
    pagePath: '<PAGE_PATH>', // optional
    queries: [] // optional
);
```
