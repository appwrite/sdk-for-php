<?php

declare(strict_types=1);

namespace Appwrite\Services;

use Appwrite\Client;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use PHPUnit\Framework\TestCase;
use Appwrite\Enums\SandboxImage;
use Appwrite\InputFile;

final class SandboxesTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    private Client&MockInterface $client;
    private Sandboxes $sandboxes;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->sandboxes = new Sandboxes($this->client);
    }

    public function testMethodList(): void
    {
        $data = [
            "total" => 5,
            "sandboxes" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "image" => "node-22",
                    "specification" => "s-1vcpu-1gb",
                    "status" => "ready",
                    "url" => "https://s-9f3c1a04b7e28d65f1024c8ba3e7d95f.sandboxes.appwrite.network",
                    "timeout" => 300,
                    "idleTimeout" => 900
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/sandboxes',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['queries', 'total'], array_keys($params));
                    $expected = [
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

        $response = $this->sandboxes->list(
            queries: [],
            total: false
        );

        $this->assertInstanceOf(\Appwrite\Models\SandboxList::class, $response);
    }
    public function testMethodCreate(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "image" => "node-22",
            "specification" => "s-1vcpu-1gb",
            "status" => "ready",
            "url" => "https://s-9f3c1a04b7e28d65f1024c8ba3e7d95f.sandboxes.appwrite.network",
            "timeout" => 300,
            "idleTimeout" => 900
        ];

        $this->client
            ->expects()->call(
                'POST',
                '/sandboxes',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId', 'image', 'specification', 'timeout', 'idleTimeout', 'variables'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                        'image' => SandboxImage::NODE22(),
                        'specification' => "s-0.5vcpu-512mb",
                        'timeout' => 1,
                        'idleTimeout' => 1,
                        'variables' => [],
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->create(
            "<SANDBOX_ID>",
            SandboxImage::NODE22(),
            specification: "s-0.5vcpu-512mb",
            timeout: 1,
            idleTimeout: 1,
            variables: []
        );

        $this->assertInstanceOf(\Appwrite\Models\Sandbox::class, $response);
    }
    public function testMethodGet(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "image" => "node-22",
            "specification" => "s-1vcpu-1gb",
            "status" => "ready",
            "url" => "https://s-9f3c1a04b7e28d65f1024c8ba3e7d95f.sandboxes.appwrite.network",
            "timeout" => 300,
            "idleTimeout" => 900
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/sandboxes/%3CSANDBOX_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->get(
            "<SANDBOX_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\Sandbox::class, $response);
    }
    public function testMethodDelete(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'DELETE',
                '/sandboxes/%3CSANDBOX_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->delete(
            "<SANDBOX_ID>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodCreateExecution(): void
    {
        $data = [
            "exitCode" => 0,
            "stdout" => "hello
",
            "stderr" => "[STDERR]",
            "truncated" => true,
            "duration" => 0.042
        ];

        $this->client
            ->expects()->call(
                'POST',
                '/sandboxes/%3CSANDBOX_ID%3E/executions',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId', 'command', 'timeout'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                        'command' => "<COMMAND>",
                        'timeout' => 1,
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->createExecution(
            "<SANDBOX_ID>",
            "<COMMAND>",
            timeout: 1
        );

        $this->assertInstanceOf(\Appwrite\Models\SandboxExecution::class, $response);
    }
    public function testMethodListFiles(): void
    {
        $data = [
            "total" => 5,
            "files" => [
                [
                    "name" => "index.js",
                    "type" => "file",
                    "size" => 1024
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/sandboxes/%3CSANDBOX_ID%3E/files',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId', 'path'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                        'path' => "<PATH>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->listFiles(
            "<SANDBOX_ID>",
            xpath: "<PATH>"
        );

        $this->assertInstanceOf(\Appwrite\Models\SandboxFileList::class, $response);
    }
    public function testMethodCreateFile(): void
    {
        $data = [
            "name" => "index.js",
            "type" => "file",
            "size" => 1024
        ];

        $this->client
            ->expects()->call(
                'POST',
                '/sandboxes/%3CSANDBOX_ID%3E/files',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId', 'path', 'file'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                        'path' => "<PATH>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->createFile(
            "<SANDBOX_ID>",
            "<PATH>",
            InputFile::withData('', 'image/png')
        );

        $this->assertInstanceOf(\Appwrite\Models\SandboxFile::class, $response);
    }
    public function testMethodDeleteFile(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'DELETE',
                '/sandboxes/%3CSANDBOX_ID%3E/files',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId', 'path'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                        'path' => "<PATH>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->deleteFile(
            "<SANDBOX_ID>",
            "<PATH>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodGetFileDownload(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'GET',
                '/sandboxes/%3CSANDBOX_ID%3E/files/download',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId', 'path'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                        'path' => "<PATH>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->getFileDownload(
            "<SANDBOX_ID>",
            "<PATH>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodListProcesses(): void
    {
        $data = [
            "total" => 5,
            "processes" => [
                [
                    "\$id" => "1",
                    "command" => "npm run dev",
                    "pty" => true,
                    "running" => true,
                    "cols" => 80,
                    "rows" => 24,
                    "startedAt" => "2020-10-15T06:38:00.000+00:00"
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/sandboxes/%3CSANDBOX_ID%3E/processes',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->listProcesses(
            "<SANDBOX_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\SandboxProcessList::class, $response);
    }
    public function testMethodCreateProcess(): void
    {
        $data = [
            "\$id" => "1",
            "command" => "npm run dev",
            "pty" => true,
            "running" => true,
            "cols" => 80,
            "rows" => 24,
            "startedAt" => "2020-10-15T06:38:00.000+00:00"
        ];

        $this->client
            ->expects()->call(
                'POST',
                '/sandboxes/%3CSANDBOX_ID%3E/processes',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId', 'command', 'pty', 'cols', 'rows'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                        'command' => "<COMMAND>",
                        'pty' => false,
                        'cols' => 1,
                        'rows' => 1,
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->createProcess(
            "<SANDBOX_ID>",
            command: "<COMMAND>",
            pty: false,
            cols: 1,
            rows: 1
        );

        $this->assertInstanceOf(\Appwrite\Models\SandboxProcess::class, $response);
    }
    public function testMethodGetProcess(): void
    {
        $data = [
            "\$id" => "1",
            "command" => "npm run dev",
            "pty" => true,
            "running" => true,
            "cols" => 80,
            "rows" => 24,
            "startedAt" => "2020-10-15T06:38:00.000+00:00"
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/sandboxes/%3CSANDBOX_ID%3E/processes/%3CPROCESS_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId', 'processId'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                        'processId' => "<PROCESS_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->getProcess(
            "<SANDBOX_ID>",
            "<PROCESS_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\SandboxProcess::class, $response);
    }
    public function testMethodDeleteProcess(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'DELETE',
                '/sandboxes/%3CSANDBOX_ID%3E/processes/%3CPROCESS_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId', 'processId'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                        'processId' => "<PROCESS_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->deleteProcess(
            "<SANDBOX_ID>",
            "<PROCESS_ID>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodCreateProcessInput(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'POST',
                '/sandboxes/%3CSANDBOX_ID%3E/processes/%3CPROCESS_ID%3E/input',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId', 'processId', 'data'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                        'processId' => "<PROCESS_ID>",
                        'data' => "<DATA>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->createProcessInput(
            "<SANDBOX_ID>",
            "<PROCESS_ID>",
            "<DATA>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodGetProcessOutput(): void
    {
        $data = [
            "data" => "ready on port 3000
",
            "offset" => 0,
            "nextOffset" => 19,
            "running" => true
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/sandboxes/%3CSANDBOX_ID%3E/processes/%3CPROCESS_ID%3E/output',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId', 'processId', 'offset', 'wait'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                        'processId' => "<PROCESS_ID>",
                        'offset' => 1,
                        'wait' => 1,
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->getProcessOutput(
            "<SANDBOX_ID>",
            "<PROCESS_ID>",
            offset: 1,
            wait: 1
        );

        $this->assertInstanceOf(\Appwrite\Models\SandboxProcessOutput::class, $response);
    }
    public function testMethodUpdateProcessSize(): void
    {
        $data = [
            "\$id" => "1",
            "command" => "npm run dev",
            "pty" => true,
            "running" => true,
            "cols" => 80,
            "rows" => 24,
            "startedAt" => "2020-10-15T06:38:00.000+00:00"
        ];

        $this->client
            ->expects()->call(
                'PATCH',
                '/sandboxes/%3CSANDBOX_ID%3E/processes/%3CPROCESS_ID%3E/size',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['sandboxId', 'processId', 'cols', 'rows'], array_keys($params));
                    $expected = [
                        'sandboxId' => "<SANDBOX_ID>",
                        'processId' => "<PROCESS_ID>",
                        'cols' => 1,
                        'rows' => 1,
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->sandboxes->updateProcessSize(
            "<SANDBOX_ID>",
            "<PROCESS_ID>",
            1,
            1
        );

        $this->assertInstanceOf(\Appwrite\Models\SandboxProcess::class, $response);
    }
}
