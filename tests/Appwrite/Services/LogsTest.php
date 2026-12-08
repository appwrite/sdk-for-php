<?php

declare(strict_types=1);

namespace Appwrite\Services;

use Appwrite\Client;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use PHPUnit\Framework\TestCase;

final class LogsTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    private Client&MockInterface $client;
    private Logs $logs;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->logs = new Logs($this->client);
    }

    public function testMethodList(): void
    {
        $data = [
            "total" => 5,
            "logs" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "resourceType" => "functions",
                    "resourceId" => "610fc2f985ee0",
                    "resourceInternalId" => "42",
                    "deploymentId" => "610fc2f985ee0",
                    "region" => "fra",
                    "timestamp" => "2020-10-15T06:38:00.000+00:00",
                    "stream" => "stdout",
                    "message" => "Listening on port 3000"
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/logs',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['resourceType', 'resourceId', 'queries', 'total'], array_keys($params));
                    $expected = [
                        'resourceType' => "functions",
                        'resourceId' => "<RESOURCE_ID>",
                        'queries' => [],
                        'total' => false,
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->logs->list(
            resourceType: "functions",
            resourceId: "<RESOURCE_ID>",
            queries: [],
            total: false
        );

        $this->assertInstanceOf(\Appwrite\Models\RuntimeLogList::class, $response);
    }
    public function testMethodGet(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "resourceType" => "functions",
            "resourceId" => "610fc2f985ee0",
            "resourceInternalId" => "42",
            "deploymentId" => "610fc2f985ee0",
            "region" => "fra",
            "timestamp" => "2020-10-15T06:38:00.000+00:00",
            "stream" => "stdout",
            "message" => "Listening on port 3000"
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/logs/%3CLOG_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['logId', 'resourceType', 'resourceId'], array_keys($params));
                    $expected = [
                        'logId' => "<LOG_ID>",
                        'resourceType' => "functions",
                        'resourceId' => "<RESOURCE_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->logs->get(
            "<LOG_ID>",
            "functions",
            "<RESOURCE_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\RuntimeLog::class, $response);
    }
}
