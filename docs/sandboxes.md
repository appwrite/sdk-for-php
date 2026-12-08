# Sandboxes Service


```http request
GET https://cloud.appwrite.io/v1/sandboxes
```

** List the sandboxes of the project. URLs are left out of the list; get a sandbox to read its URL. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| queries | array | Array of query strings generated using the Query class provided by the SDK. [Learn more about queries](https://appwrite.io/docs/queries). Maximum of 100 queries are allowed, each 4096 characters long. You may filter on the following attributes: image, specification, status | [] |
| total | boolean | When set to false, the total count returned will be 0 and will not be calculated. | 1 |


```http request
POST https://cloud.appwrite.io/v1/sandboxes
```

** Create an isolated sandbox and wait until it is ready. Then run commands in it with create execution, manage its files, and start background processes and terminals. Variables are set in the environment of everything the sandbox runs. A sandbox is deleted after `idleTimeout` seconds without traffic. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | Sandbox ID. Choose a custom ID or generate a random ID with `ID.unique()`. Valid chars are a-z, A-Z, 0-9, period, hyphen, and underscore. Can't start with a special char. Max length is 36 chars. |  |
| image | string | Image the sandbox runs. |  |
| specification | string | CPU and memory size of the sandbox. | s-0.5vcpu-512mb |
| timeout | integer | Maximum duration of one request to the sandbox URL, in seconds. 0 means no limit. Defaults to 300. | 300 |
| idleTimeout | integer | Seconds without traffic after which the sandbox is deleted. Your plan sets the maximum. Defaults to 900. | 900 |
| variables | object | Environment variables every command, process and terminal in the sandbox inherits, as an object of names to string values. Names use letters, digits and underscores, cannot start with a digit or `SANDBOX_`, and at most 100 are allowed. Variables are never stored or returned. | {} |


```http request
GET https://cloud.appwrite.io/v1/sandboxes/{sandboxId}
```

** Get a sandbox by its unique ID, including its current status and URL. A sandbox removed by its idle timeout is no longer found. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |


```http request
DELETE https://cloud.appwrite.io/v1/sandboxes/{sandboxId}
```

** Delete a sandbox. Its URL stops working immediately and its files are discarded. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |


```http request
POST https://cloud.appwrite.io/v1/sandboxes/{sandboxId}/executions
```

** Run a shell command in a sandbox and wait for it to exit. The command runs through `/bin/sh -c` in the workspace directory, with the sandbox's variables. One execution runs at a time per sandbox; for commands that should run alongside each other, keep running, or stream their output as it is written, start a process instead. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |
| command | string | Shell command to run. |  |
| timeout | integer | Seconds after which the command and everything it started are killed, with exit code 124. Defaults to 60, at most 300. | 60 |


```http request
GET https://cloud.appwrite.io/v1/sandboxes/{sandboxId}/files
```

** List the files and directories in a directory of a sandbox's workspace. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |
| path | string | Directory path, relative to the workspace. Defaults to the workspace itself. |  |


```http request
POST https://cloud.appwrite.io/v1/sandboxes/{sandboxId}/files
```

** Upload a file into a sandbox's workspace, creating its parent directories and replacing a file already at the path. Files are limited to 5 MB; for larger files, download them from inside the sandbox with an execution. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |
| path | string | File path, relative to the workspace. |  |
| file | file | Binary file, at most 5 MB. Appwrite SDKs provide helpers to handle file input. [Learn about file input](https://appwrite.io/docs/products/storage/upload-download#input-file). |  |


```http request
DELETE https://cloud.appwrite.io/v1/sandboxes/{sandboxId}/files
```

** Delete a file from a sandbox's workspace. A directory is deleted with everything in it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |
| path | string | **Required** File or directory path, relative to the workspace. The workspace itself cannot be deleted. |  |


```http request
GET https://cloud.appwrite.io/v1/sandboxes/{sandboxId}/files/download
```

** Download a file from a sandbox's workspace. Files are limited to 50 MB; for larger files, upload them from inside the sandbox with an execution. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |
| path | string | **Required** File path, relative to the workspace. |  |


```http request
GET https://cloud.appwrite.io/v1/sandboxes/{sandboxId}/processes
```

** List the processes of a sandbox, running and exited. A sandbox keeps up to 32: the oldest exited ones are dropped to make room for new ones. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |


```http request
POST https://cloud.appwrite.io/v1/sandboxes/{sandboxId}/processes
```

** Start a process in a sandbox that runs in the background, alongside executions and other processes: a dev server, a watcher, a long build. Read what it writes with get process output, send it input, and delete it to stop it.

Set `pty` to run it on a terminal of `cols` by `rows`. Without a `command`, a terminal runs an interactive shell: type into it with create process input, draw its screen from get process output, and resize it with update process size. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |
| command | string | Shell command to run. Required unless `pty` is set, where it defaults to an interactive shell. |  |
| pty | boolean | Run the process on a terminal. Defaults to false. |  |
| cols | integer | Terminal width in columns. Defaults to 80. | 80 |
| rows | integer | Terminal height in rows. Defaults to 24. | 24 |


```http request
GET https://cloud.appwrite.io/v1/sandboxes/{sandboxId}/processes/{processId}
```

** Get a process of a sandbox, including whether it is still running and its exit code once it has exited. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |
| processId | string | **Required** Process ID. |  |


```http request
DELETE https://cloud.appwrite.io/v1/sandboxes/{sandboxId}/processes/{processId}
```

** Delete a process from a sandbox. A running process is killed first, together with everything it started. Its output can no longer be read afterwards. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |
| processId | string | **Required** Process ID. |  |


```http request
POST https://cloud.appwrite.io/v1/sandboxes/{sandboxId}/processes/{processId}/input
```

** Send input to a running process: written to its stdin, or typed into its terminal, where control characters such as `\u0003` for Ctrl+C reach it as keystrokes. Include the newline to submit a line. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |
| processId | string | **Required** Process ID. |  |
| data | string | Input to send. |  |


```http request
GET https://cloud.appwrite.io/v1/sandboxes/{sandboxId}/processes/{processId}/output
```

** Read what a process has written since `offset`, stdout and stderr together in the order written. With `wait`, the request waits up to that many seconds for output when there is none yet, so calling it in a loop from `nextOffset` streams the output as it is written. Once `running` is false and `data` is empty, everything has been read. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |
| processId | string | **Required** Process ID. |  |
| offset | integer | Byte offset to read from: 0, or the `nextOffset` of the previous read. Defaults to 0. | 0 |
| wait | integer | Seconds to wait for output when there is none at `offset` yet. Defaults to 0, at most 30. | 0 |


```http request
PATCH https://cloud.appwrite.io/v1/sandboxes/{sandboxId}/processes/{processId}/size
```

** Resize the terminal of a running process, for example when the window showing it is resized. Programs running on it are told of the new size. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sandboxId | string | **Required** Sandbox ID. |  |
| processId | string | **Required** Process ID. |  |
| cols | integer | Terminal width in columns. |  |
| rows | integer | Terminal height in rows. |  |

