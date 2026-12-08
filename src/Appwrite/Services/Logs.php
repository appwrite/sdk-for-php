<?php

declare(strict_types=1);

namespace Appwrite\Services;

use Appwrite\AppwriteException;
use Appwrite\Client;
use Appwrite\Service;

class Logs extends Service
{
    /**
     * List the log lines a resource wrote to stdout and stderr, newest first.
     * Leave out resourceType and resourceId to list every resource in the
     * project. Each row is stamped with the region that served it. Results are
     * limited to your plan's log retention.
     *
     * @throws AppwriteException
     */
    public function list(?string $resourceType = null, ?string $resourceId = null, ?array $queries = null, ?bool $total = null): \Appwrite\Models\RuntimeLogList
    {
        $apiPath = str_replace(
            [],
            [],
            '/logs'
        );

        $apiParams = [];

        if (!is_null($resourceType)) {
            $apiParams['resourceType'] = $resourceType;
        }

        if (!is_null($resourceId)) {
            $apiParams['resourceId'] = $resourceId;
        }

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
        }

        if (!is_null($total)) {
            $apiParams['total'] = $total;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\RuntimeLogList::from($response);
    }

    /**
     * Get a log line by its unique ID. The log must belong to the given resource
     * and fall within your plan's log retention.
     *
     * @throws AppwriteException
     */
    public function get(string $logId, string $resourceType, string $resourceId): \Appwrite\Models\RuntimeLog
    {
        if ($logId === '') {
            throw new AppwriteException('Missing required parameter: "logId"');
        }

        $apiPath = str_replace(
            ['{logId}'],
            [self::encodePath($logId)],
            '/logs/{logId}'
        );

        $apiParams = [];
        $apiParams['logId'] = $logId;
        $apiParams['resourceType'] = $resourceType;
        $apiParams['resourceId'] = $resourceId;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\RuntimeLog::from($response);
    }
}
