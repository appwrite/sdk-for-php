<?php

declare(strict_types=1);

namespace Appwrite\Services;

use Appwrite\AppwriteException;
use Appwrite\Client;
use Appwrite\Service;
use Appwrite\Enums\SandboxImage;
use Appwrite\InputFile;
use Utopia\Psr7\Request\Multipart\Part;

class Sandboxes extends Service
{
    /**
     * List the sandboxes of the project. URLs are left out of the list; get a
     * sandbox to read its URL.
     *
     * @throws AppwriteException
     */
    public function list(?array $queries = null, ?bool $total = null): \Appwrite\Models\SandboxList
    {
        $apiPath = str_replace(
            [],
            [],
            '/sandboxes'
        );

        $apiParams = [];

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

        return \Appwrite\Models\SandboxList::from($response);
    }

    /**
     * Create an isolated sandbox and wait until it is ready. Then run commands in
     * it with create execution, manage its files, and start background processes
     * and terminals. Variables are set in the environment of everything the
     * sandbox runs. A sandbox is deleted after `idleTimeout` seconds without
     * traffic.
     *
     * @throws AppwriteException
     */
    public function create(string $sandboxId, SandboxImage $image, ?string $specification = null, ?int $timeout = null, ?int $idleTimeout = null, ?array $variables = null): \Appwrite\Models\Sandbox
    {
        $apiPath = str_replace(
            [],
            [],
            '/sandboxes'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;
        $apiParams['image'] = $image;

        if (!is_null($specification)) {
            $apiParams['specification'] = $specification;
        }

        if (!is_null($timeout)) {
            $apiParams['timeout'] = $timeout;
        }

        if (!is_null($idleTimeout)) {
            $apiParams['idleTimeout'] = $idleTimeout;
        }

        if (!is_null($variables)) {
            $apiParams['variables'] = $variables;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\Sandbox::from($response);
    }

    /**
     * Get a sandbox by its unique ID, including its current status and URL. A
     * sandbox removed by its idle timeout is no longer found.
     *
     * @throws AppwriteException
     */
    public function get(string $sandboxId): \Appwrite\Models\Sandbox
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}'],
            [self::encodePath($sandboxId)],
            '/sandboxes/{sandboxId}'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;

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

        return \Appwrite\Models\Sandbox::from($response);
    }

    /**
     * Delete a sandbox. Its URL stops working immediately and its files are
     * discarded.
     *
     * @throws AppwriteException
     */
    public function delete(string $sandboxId): string
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}'],
            [self::encodePath($sandboxId)],
            '/sandboxes/{sandboxId}'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Run a shell command in a sandbox and wait for it to exit. The command runs
     * through `/bin/sh -c` in the workspace directory, with the sandbox's
     * variables. One execution runs at a time per sandbox; for commands that
     * should run alongside each other, keep running, or stream their output as it
     * is written, start a process instead.
     *
     * @throws AppwriteException
     */
    public function createExecution(string $sandboxId, string $command, ?int $timeout = null): \Appwrite\Models\SandboxExecution
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}'],
            [self::encodePath($sandboxId)],
            '/sandboxes/{sandboxId}/executions'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;
        $apiParams['command'] = $command;

        if (!is_null($timeout)) {
            $apiParams['timeout'] = $timeout;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\SandboxExecution::from($response);
    }

    /**
     * List the files and directories in a directory of a sandbox's workspace.
     *
     * @throws AppwriteException
     */
    public function listFiles(string $sandboxId, ?string $xpath = null): \Appwrite\Models\SandboxFileList
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}'],
            [self::encodePath($sandboxId)],
            '/sandboxes/{sandboxId}/files'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;

        if (!is_null($xpath)) {
            $apiParams['path'] = $xpath;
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

        return \Appwrite\Models\SandboxFileList::from($response);
    }

    /**
     * Upload a file into a sandbox's workspace, creating its parent directories
     * and replacing a file already at the path. Files are limited to 5 MB; for
     * larger files, download them from inside the sandbox with an execution.
     *
     * @throws AppwriteException
     */
    public function createFile(string $sandboxId, string $xpath, InputFile $file, ?callable $onProgress = null): \Appwrite\Models\SandboxFile
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}'],
            [self::encodePath($sandboxId)],
            '/sandboxes/{sandboxId}/files'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;
        $apiParams['path'] = $xpath;
        $apiParams['file'] = $file;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'multipart/form-data';
        $apiHeaders['accept'] = 'application/json';
        if (empty($file->getPath() ?? null)) {
            $size = strlen($file->getData());
            $mimeType = $file->getMimeType();
            $postedName = $file->getFilename();
            if ($size <= Client::CHUNK_SIZE) {
                $apiParams['file'] = Part::body('file', $file->getData(), $postedName, $mimeType);
                $response = $this->client->call(Client::METHOD_POST, $apiPath, $apiHeaders, $apiParams);
                if (!is_array($response)) {
                    throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
                }

                return \Appwrite\Models\SandboxFile::from($response);
            }
        } else {
            $size = filesize($file->getPath());
            $mimeType = $file->getMimeType() ?? mime_content_type($file->getPath());
            $postedName = $file->getFilename() ?? basename($file->getPath());
            //send single file if size is less than or equal to 5MB
            if ($size <= Client::CHUNK_SIZE) {
                $apiParams['file'] = Part::file('file', $file->getPath(), $postedName, $mimeType);
                $response = $this->client->call(Client::METHOD_POST, $apiPath, $apiHeaders, $apiParams);
                if (!is_array($response)) {
                    throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
                }

                return \Appwrite\Models\SandboxFile::from($response);
            }
        }

        $counter = 0;


        $apiHeaders = [
            'X-Appwrite-Project' => $this->client->getConfig('project'),
            'content-type' => 'multipart/form-data',
            'accept' => 'application/json',
        ];
        $handle = null;

        if (!empty($file->getPath())) {
            $handle = @fopen($file->getPath(), "rb");
        }

        $uploadId = '';
        $totalChunks = (int) ceil($size / Client::CHUNK_SIZE);
        $chunks = [];
        $start = $counter * Client::CHUNK_SIZE;
        while ($start < $size) {
            $chunks[] = [
                'index' => $counter,
                'start' => $start,
                'end' => min($start + Client::CHUNK_SIZE, $size),
            ];
            $counter++;
            $start += Client::CHUNK_SIZE;
        }

        $readChunk = function (int $start, int $end) use ($handle, $file): string|false {
            if (!empty($handle)) {
                fseek($handle, $start);
                return @fread($handle, $end - $start);
            }

            return substr($file->getData(), $start, $end - $start);
        };

        $uploadChunk = function (array $chunk, string $currentUploadId = '') use ($readChunk, $apiPath, $apiHeaders, $apiParams, $mimeType, $postedName, $size) {
            $chunkParams = $apiParams;
            $chunkHeaders = $apiHeaders;
            $data = $readChunk($chunk['start'], $chunk['end']);
            if (!is_string($data)) {
                throw new AppwriteException('Failed to read upload chunk');
            }
            $chunkParams['file'] = Part::body('file', $data, $postedName, $mimeType);
            $chunkHeaders['content-range'] = 'bytes ' . $chunk['start'] . '-' . ($chunk['end'] - 1) . '/' . $size;
            if (!empty($currentUploadId)) {
                $chunkHeaders['x-appwrite-id'] = $currentUploadId;
            }

            return $this->client->call(Client::METHOD_POST, $apiPath, $chunkHeaders, $chunkParams);
        };

        $isUploadComplete = function ($chunkResponse) use ($totalChunks): bool {
            if (!is_array($chunkResponse) || !isset($chunkResponse['chunksUploaded'])) {
                return false;
            }

            return (int) $chunkResponse['chunksUploaded'] >= (int) ($chunkResponse['chunksTotal'] ?? $totalChunks);
        };

        $response = $uploadChunk($chunks[0], $uploadId);
        $uploadId = $response['$id'];
        $completedCount = $chunks[0]['index'] + 1;
        $uploadedSize = $chunks[0]['end'];
        if ($onProgress !== null) {
            $onProgress([
                '$id' => $response['$id'],
                'progress' => $uploadedSize / $size * 100,
                'sizeUploaded' => $uploadedSize,
                'chunksTotal' => $totalChunks,
                'chunksUploaded' => $completedCount,
            ]);
        }

        $remainingChunks = array_slice($chunks, 1);
        $completedResponse = $isUploadComplete($response) ? $response : null;

        foreach ($remainingChunks as $chunk) {
            $response = $uploadChunk($chunk, $uploadId);
            $completedCount++;
            $uploadedSize += $chunk['end'] - $chunk['start'];
            if ($isUploadComplete($response)) {
                $completedResponse = $response;
            }
            if ($onProgress !== null) {
                $onProgress([
                    '$id' => $uploadId,
                    'progress' => $uploadedSize / $size * 100,
                    'sizeUploaded' => $uploadedSize,
                    'chunksTotal' => $totalChunks,
                    'chunksUploaded' => $completedCount,
                ]);
            }
        }

        $response = $completedResponse ?? $response;
        if (!empty($handle)) {
            @fclose($handle);
        }
        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\SandboxFile::from($response);
    }

    /**
     * Delete a file from a sandbox's workspace. A directory is deleted with
     * everything in it.
     *
     * @throws AppwriteException
     */
    public function deleteFile(string $sandboxId, string $xpath): string
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}'],
            [self::encodePath($sandboxId)],
            '/sandboxes/{sandboxId}/files'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;
        $apiParams['path'] = $xpath;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Download a file from a sandbox's workspace. Files are limited to 50 MB; for
     * larger files, upload them from inside the sandbox with an execution.
     *
     * @throws AppwriteException
     */
    public function getFileDownload(string $sandboxId, string $xpath): string
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}'],
            [self::encodePath($sandboxId)],
            '/sandboxes/{sandboxId}/files/download'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;
        $apiParams['path'] = $xpath;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = '*/*';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * List the processes of a sandbox, running and exited. A sandbox keeps up to
     * 32: the oldest exited ones are dropped to make room for new ones.
     *
     * @throws AppwriteException
     */
    public function listProcesses(string $sandboxId): \Appwrite\Models\SandboxProcessList
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}'],
            [self::encodePath($sandboxId)],
            '/sandboxes/{sandboxId}/processes'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;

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

        return \Appwrite\Models\SandboxProcessList::from($response);
    }

    /**
     * Start a process in a sandbox that runs in the background, alongside
     * executions and other processes: a dev server, a watcher, a long build. Read
     * what it writes with get process output, send it input, and delete it to
     * stop it.
     *
     * Set `pty` to run it on a terminal of `cols` by `rows`. Without a `command`,
     * a terminal runs an interactive shell: type into it with create process
     * input, draw its screen from get process output, and resize it with update
     * process size.
     *
     * @throws AppwriteException
     */
    public function createProcess(string $sandboxId, ?string $command = null, ?bool $pty = null, ?int $cols = null, ?int $rows = null): \Appwrite\Models\SandboxProcess
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}'],
            [self::encodePath($sandboxId)],
            '/sandboxes/{sandboxId}/processes'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;

        if (!is_null($command)) {
            $apiParams['command'] = $command;
        }

        if (!is_null($pty)) {
            $apiParams['pty'] = $pty;
        }

        if (!is_null($cols)) {
            $apiParams['cols'] = $cols;
        }

        if (!is_null($rows)) {
            $apiParams['rows'] = $rows;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\SandboxProcess::from($response);
    }

    /**
     * Get a process of a sandbox, including whether it is still running and its
     * exit code once it has exited.
     *
     * @throws AppwriteException
     */
    public function getProcess(string $sandboxId, string $processId): \Appwrite\Models\SandboxProcess
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        if ($processId === '') {
            throw new AppwriteException('Missing required parameter: "processId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}', '{processId}'],
            [self::encodePath($sandboxId), self::encodePath($processId)],
            '/sandboxes/{sandboxId}/processes/{processId}'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;
        $apiParams['processId'] = $processId;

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

        return \Appwrite\Models\SandboxProcess::from($response);
    }

    /**
     * Delete a process from a sandbox. A running process is killed first,
     * together with everything it started. Its output can no longer be read
     * afterwards.
     *
     * @throws AppwriteException
     */
    public function deleteProcess(string $sandboxId, string $processId): string
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        if ($processId === '') {
            throw new AppwriteException('Missing required parameter: "processId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}', '{processId}'],
            [self::encodePath($sandboxId), self::encodePath($processId)],
            '/sandboxes/{sandboxId}/processes/{processId}'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;
        $apiParams['processId'] = $processId;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Send input to a running process: written to its stdin, or typed into its
     * terminal, where control characters such as `\u0003` for Ctrl+C reach it as
     * keystrokes. Include the newline to submit a line.
     *
     * @throws AppwriteException
     */
    public function createProcessInput(string $sandboxId, string $processId, string $data): string
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        if ($processId === '') {
            throw new AppwriteException('Missing required parameter: "processId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}', '{processId}'],
            [self::encodePath($sandboxId), self::encodePath($processId)],
            '/sandboxes/{sandboxId}/processes/{processId}/input'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;
        $apiParams['processId'] = $processId;
        $apiParams['data'] = $data;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Read what a process has written since `offset`, stdout and stderr together
     * in the order written. With `wait`, the request waits up to that many
     * seconds for output when there is none yet, so calling it in a loop from
     * `nextOffset` streams the output as it is written. Once `running` is false
     * and `data` is empty, everything has been read.
     *
     * @throws AppwriteException
     */
    public function getProcessOutput(string $sandboxId, string $processId, ?int $offset = null, ?int $wait = null): \Appwrite\Models\SandboxProcessOutput
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        if ($processId === '') {
            throw new AppwriteException('Missing required parameter: "processId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}', '{processId}'],
            [self::encodePath($sandboxId), self::encodePath($processId)],
            '/sandboxes/{sandboxId}/processes/{processId}/output'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;
        $apiParams['processId'] = $processId;

        if (!is_null($offset)) {
            $apiParams['offset'] = $offset;
        }

        if (!is_null($wait)) {
            $apiParams['wait'] = $wait;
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

        return \Appwrite\Models\SandboxProcessOutput::from($response);
    }

    /**
     * Resize the terminal of a running process, for example when the window
     * showing it is resized. Programs running on it are told of the new size.
     *
     * @throws AppwriteException
     */
    public function updateProcessSize(string $sandboxId, string $processId, int $cols, int $rows): \Appwrite\Models\SandboxProcess
    {
        if ($sandboxId === '') {
            throw new AppwriteException('Missing required parameter: "sandboxId"');
        }

        if ($processId === '') {
            throw new AppwriteException('Missing required parameter: "processId"');
        }

        $apiPath = str_replace(
            ['{sandboxId}', '{processId}'],
            [self::encodePath($sandboxId), self::encodePath($processId)],
            '/sandboxes/{sandboxId}/processes/{processId}/size'
        );

        $apiParams = [];
        $apiParams['sandboxId'] = $sandboxId;
        $apiParams['processId'] = $processId;
        $apiParams['cols'] = $cols;
        $apiParams['rows'] = $rows;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $response = $this->client->call(
            Client::METHOD_PATCH,
            $apiPath,
            $apiHeaders,
            $apiParams
        );

        if (!is_array($response)) {
            throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
        }

        return \Appwrite\Models\SandboxProcess::from($response);
    }
}
