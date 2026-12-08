<?php

declare(strict_types=1);

namespace Appwrite\Services;

use Appwrite\AppwriteException;
use Appwrite\Client;
use Appwrite\Service;
use Appwrite\Enums\MessagePriority;
use Appwrite\Enums\SmtpEncryption;

class Messaging extends Service
{
    /**
     * Get a list of all messages from the current Appwrite project.
     *
     * @throws AppwriteException
     */
    public function listMessages(?array $queries = null, ?string $search = null, ?bool $total = null): \Appwrite\Models\MessageList
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/messages'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
        }

        if (!is_null($search)) {
            $apiParams['search'] = $search;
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

        return \Appwrite\Models\MessageList::from($response);
    }

    /**
     * Create a new email message.
     *
     * @throws AppwriteException
     */
    public function createEmail(string $messageId, string $subject, string $content, ?array $topics = null, ?array $users = null, ?array $targets = null, ?array $cc = null, ?array $bcc = null, ?array $attachments = null, ?bool $draft = null, ?bool $html = null, ?string $scheduledAt = null, ?string $replyToEmail = null, ?string $replyToName = null, ?array $emails = null): \Appwrite\Models\Message
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/messages/email'
        );

        $apiParams = [];
        $apiParams['messageId'] = $messageId;
        $apiParams['subject'] = $subject;
        $apiParams['content'] = $content;

        if (!is_null($topics)) {
            $apiParams['topics'] = $topics;
        }

        if (!is_null($users)) {
            $apiParams['users'] = $users;
        }

        if (!is_null($targets)) {
            $apiParams['targets'] = $targets;
        }

        if (!is_null($cc)) {
            $apiParams['cc'] = $cc;
        }

        if (!is_null($bcc)) {
            $apiParams['bcc'] = $bcc;
        }
        $apiParams['attachments'] = $attachments;

        if (!is_null($draft)) {
            $apiParams['draft'] = $draft;
        }

        if (!is_null($html)) {
            $apiParams['html'] = $html;
        }
        $apiParams['scheduledAt'] = $scheduledAt;

        if (!is_null($replyToEmail)) {
            $apiParams['replyToEmail'] = $replyToEmail;
        }

        if (!is_null($replyToName)) {
            $apiParams['replyToName'] = $replyToName;
        }

        if (!is_null($emails)) {
            $apiParams['emails'] = $emails;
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

        return \Appwrite\Models\Message::from($response);
    }

    /**
     * Update an email message by its unique ID. This endpoint only works on
     * messages that are in draft status. Messages that are already processing,
     * sent, or failed cannot be updated.
     *
     * @throws AppwriteException
     */
    public function updateEmail(string $messageId, ?array $topics = null, ?array $users = null, ?array $targets = null, ?string $subject = null, ?string $content = null, ?bool $draft = null, ?bool $html = null, ?array $cc = null, ?array $bcc = null, ?string $scheduledAt = null, ?array $attachments = null, ?string $replyToEmail = null, ?string $replyToName = null, ?array $emails = null): \Appwrite\Models\Message
    {
        if ($messageId === '') {
            throw new AppwriteException('Missing required parameter: "messageId"');
        }

        $apiPath = str_replace(
            ['{messageId}'],
            [self::encodePath($messageId)],
            '/messaging/messages/email/{messageId}'
        );

        $apiParams = [];
        $apiParams['messageId'] = $messageId;
        $apiParams['topics'] = $topics;
        $apiParams['users'] = $users;
        $apiParams['targets'] = $targets;
        $apiParams['subject'] = $subject;
        $apiParams['content'] = $content;
        $apiParams['draft'] = $draft;
        $apiParams['html'] = $html;
        $apiParams['cc'] = $cc;
        $apiParams['bcc'] = $bcc;
        $apiParams['scheduledAt'] = $scheduledAt;
        $apiParams['attachments'] = $attachments;
        $apiParams['replyToEmail'] = $replyToEmail;
        $apiParams['replyToName'] = $replyToName;
        $apiParams['emails'] = $emails;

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

        return \Appwrite\Models\Message::from($response);
    }

    /**
     * Create a new push notification.
     *
     * @throws AppwriteException
     */
    public function createPush(string $messageId, ?string $title = null, ?string $body = null, ?array $topics = null, ?array $users = null, ?array $targets = null, ?array $data = null, ?string $action = null, ?string $image = null, ?string $icon = null, ?string $sound = null, ?string $color = null, ?string $tag = null, ?int $badge = null, ?bool $draft = null, ?string $scheduledAt = null, ?bool $contentAvailable = null, ?bool $critical = null, ?MessagePriority $priority = null, ?string $channelId = null, ?bool $mutableContent = null): \Appwrite\Models\Message
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/messages/push'
        );

        $apiParams = [];
        $apiParams['messageId'] = $messageId;

        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }

        if (!is_null($body)) {
            $apiParams['body'] = $body;
        }

        if (!is_null($topics)) {
            $apiParams['topics'] = $topics;
        }

        if (!is_null($users)) {
            $apiParams['users'] = $users;
        }

        if (!is_null($targets)) {
            $apiParams['targets'] = $targets;
        }
        $apiParams['data'] = $data;

        if (!is_null($action)) {
            $apiParams['action'] = $action;
        }

        if (!is_null($image)) {
            $apiParams['image'] = $image;
        }

        if (!is_null($icon)) {
            $apiParams['icon'] = $icon;
        }

        if (!is_null($sound)) {
            $apiParams['sound'] = $sound;
        }

        if (!is_null($color)) {
            $apiParams['color'] = $color;
        }

        if (!is_null($tag)) {
            $apiParams['tag'] = $tag;
        }

        if (!is_null($badge)) {
            $apiParams['badge'] = $badge;
        }

        if (!is_null($draft)) {
            $apiParams['draft'] = $draft;
        }
        $apiParams['scheduledAt'] = $scheduledAt;

        if (!is_null($contentAvailable)) {
            $apiParams['contentAvailable'] = $contentAvailable;
        }

        if (!is_null($critical)) {
            $apiParams['critical'] = $critical;
        }

        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }

        if (!is_null($channelId)) {
            $apiParams['channelId'] = $channelId;
        }

        if (!is_null($mutableContent)) {
            $apiParams['mutableContent'] = $mutableContent;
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

        return \Appwrite\Models\Message::from($response);
    }

    /**
     * Update a push notification by its unique ID. This endpoint only works on
     * messages that are in draft status. Messages that are already processing,
     * sent, or failed cannot be updated.
     *
     * @throws AppwriteException
     */
    public function updatePush(string $messageId, ?array $topics = null, ?array $users = null, ?array $targets = null, ?string $title = null, ?string $body = null, ?array $data = null, ?string $action = null, ?string $image = null, ?string $icon = null, ?string $sound = null, ?string $color = null, ?string $tag = null, ?int $badge = null, ?bool $draft = null, ?string $scheduledAt = null, ?bool $contentAvailable = null, ?bool $critical = null, ?MessagePriority $priority = null, ?string $channelId = null, ?bool $mutableContent = null): \Appwrite\Models\Message
    {
        if ($messageId === '') {
            throw new AppwriteException('Missing required parameter: "messageId"');
        }

        $apiPath = str_replace(
            ['{messageId}'],
            [self::encodePath($messageId)],
            '/messaging/messages/push/{messageId}'
        );

        $apiParams = [];
        $apiParams['messageId'] = $messageId;
        $apiParams['topics'] = $topics;
        $apiParams['users'] = $users;
        $apiParams['targets'] = $targets;
        $apiParams['title'] = $title;
        $apiParams['body'] = $body;
        $apiParams['data'] = $data;
        $apiParams['action'] = $action;
        $apiParams['image'] = $image;
        $apiParams['icon'] = $icon;
        $apiParams['sound'] = $sound;
        $apiParams['color'] = $color;
        $apiParams['tag'] = $tag;
        $apiParams['badge'] = $badge;
        $apiParams['draft'] = $draft;
        $apiParams['scheduledAt'] = $scheduledAt;
        $apiParams['contentAvailable'] = $contentAvailable;
        $apiParams['critical'] = $critical;
        $apiParams['priority'] = $priority;
        $apiParams['channelId'] = $channelId;
        $apiParams['mutableContent'] = $mutableContent;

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

        return \Appwrite\Models\Message::from($response);
    }

    /**
     * Create a new SMS message.
     *
     * @throws AppwriteException
     */
    public function createSMS(string $messageId, string $content, ?array $topics = null, ?array $users = null, ?array $targets = null, ?bool $draft = null, ?string $scheduledAt = null): \Appwrite\Models\Message
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/messages/sms'
        );

        $apiParams = [];
        $apiParams['messageId'] = $messageId;
        $apiParams['content'] = $content;

        if (!is_null($topics)) {
            $apiParams['topics'] = $topics;
        }

        if (!is_null($users)) {
            $apiParams['users'] = $users;
        }

        if (!is_null($targets)) {
            $apiParams['targets'] = $targets;
        }

        if (!is_null($draft)) {
            $apiParams['draft'] = $draft;
        }
        $apiParams['scheduledAt'] = $scheduledAt;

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

        return \Appwrite\Models\Message::from($response);
    }

    /**
     * Update an SMS message by its unique ID. This endpoint only works on
     * messages that are in draft status. Messages that are already processing,
     * sent, or failed cannot be updated.
     *
     * @throws AppwriteException
     */
    public function updateSMS(string $messageId, ?array $topics = null, ?array $users = null, ?array $targets = null, ?string $content = null, ?bool $draft = null, ?string $scheduledAt = null): \Appwrite\Models\Message
    {
        if ($messageId === '') {
            throw new AppwriteException('Missing required parameter: "messageId"');
        }

        $apiPath = str_replace(
            ['{messageId}'],
            [self::encodePath($messageId)],
            '/messaging/messages/sms/{messageId}'
        );

        $apiParams = [];
        $apiParams['messageId'] = $messageId;
        $apiParams['topics'] = $topics;
        $apiParams['users'] = $users;
        $apiParams['targets'] = $targets;
        $apiParams['content'] = $content;
        $apiParams['draft'] = $draft;
        $apiParams['scheduledAt'] = $scheduledAt;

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

        return \Appwrite\Models\Message::from($response);
    }

    /**
     * Get a message by its unique ID.
     *
     * @throws AppwriteException
     */
    public function getMessage(string $messageId): \Appwrite\Models\Message
    {
        if ($messageId === '') {
            throw new AppwriteException('Missing required parameter: "messageId"');
        }

        $apiPath = str_replace(
            ['{messageId}'],
            [self::encodePath($messageId)],
            '/messaging/messages/{messageId}'
        );

        $apiParams = [];
        $apiParams['messageId'] = $messageId;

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

        return \Appwrite\Models\Message::from($response);
    }

    /**
     * Delete a message. If the message is not a draft or scheduled, but has been
     * sent, this will not recall the message.
     *
     * @throws AppwriteException
     */
    public function delete(string $messageId): string
    {
        if ($messageId === '') {
            throw new AppwriteException('Missing required parameter: "messageId"');
        }

        $apiPath = str_replace(
            ['{messageId}'],
            [self::encodePath($messageId)],
            '/messaging/messages/{messageId}'
        );

        $apiParams = [];
        $apiParams['messageId'] = $messageId;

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
     * Get a list of the targets associated with a message.
     *
     * @throws AppwriteException
     */
    public function listTargets(string $messageId, ?array $queries = null, ?bool $total = null): \Appwrite\Models\TargetList
    {
        if ($messageId === '') {
            throw new AppwriteException('Missing required parameter: "messageId"');
        }

        $apiPath = str_replace(
            ['{messageId}'],
            [self::encodePath($messageId)],
            '/messaging/messages/{messageId}/targets'
        );

        $apiParams = [];
        $apiParams['messageId'] = $messageId;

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

        return \Appwrite\Models\TargetList::from($response);
    }

    /**
     * Get a list of all providers from the current Appwrite project.
     *
     * @throws AppwriteException
     */
    public function listProviders(?array $queries = null, ?string $search = null, ?bool $total = null): \Appwrite\Models\ProviderList
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
        }

        if (!is_null($search)) {
            $apiParams['search'] = $search;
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

        return \Appwrite\Models\ProviderList::from($response);
    }

    /**
     * Create a new Apple Push Notification service provider.
     *
     * @throws AppwriteException
     */
    public function createAPNSProvider(string $providerId, string $name, ?string $authKey = null, ?string $authKeyId = null, ?string $teamId = null, ?string $bundleId = null, ?bool $sandbox = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/apns'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;

        if (!is_null($authKey)) {
            $apiParams['authKey'] = $authKey;
        }

        if (!is_null($authKeyId)) {
            $apiParams['authKeyId'] = $authKeyId;
        }

        if (!is_null($teamId)) {
            $apiParams['teamId'] = $teamId;
        }

        if (!is_null($bundleId)) {
            $apiParams['bundleId'] = $bundleId;
        }

        if (!is_null($sandbox)) {
            $apiParams['sandbox'] = $sandbox;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update a Apple Push Notification service provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateAPNSProvider(string $providerId, ?string $name = null, ?bool $enabled = null, ?string $authKey = null, ?string $authKeyId = null, ?string $teamId = null, ?string $bundleId = null, ?bool $sandbox = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/apns/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['enabled'] = $enabled;

        if (!is_null($authKey)) {
            $apiParams['authKey'] = $authKey;
        }

        if (!is_null($authKeyId)) {
            $apiParams['authKeyId'] = $authKeyId;
        }

        if (!is_null($teamId)) {
            $apiParams['teamId'] = $teamId;
        }

        if (!is_null($bundleId)) {
            $apiParams['bundleId'] = $bundleId;
        }
        $apiParams['sandbox'] = $sandbox;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new Appwrite push provider.
     *
     * @throws AppwriteException
     */
    public function createAppwriteProvider(string $providerId, string $name, ?bool $enabled = null, ?int $qos = null, ?int $expiry = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/appwrite'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;
        $apiParams['enabled'] = $enabled;
        $apiParams['qos'] = $qos;
        $apiParams['expiry'] = $expiry;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update an Appwrite push provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateAppwriteProvider(string $providerId, ?string $name = null, ?bool $enabled = null, ?int $qos = null, ?int $expiry = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/appwrite/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['enabled'] = $enabled;
        $apiParams['qos'] = $qos;
        $apiParams['expiry'] = $expiry;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new Bird email provider. It sends email through Bird's email API
     * with a workspace API key that holds the `emails:write` scope.
     *
     * @throws AppwriteException
     */
    public function createBirdEmailProvider(string $providerId, string $name, ?string $apiKey = null, ?string $fromName = null, ?string $fromEmail = null, ?string $replyToName = null, ?string $replyToEmail = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/bird-email'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }

        if (!is_null($fromName)) {
            $apiParams['fromName'] = $fromName;
        }

        if (!is_null($fromEmail)) {
            $apiParams['fromEmail'] = $fromEmail;
        }

        if (!is_null($replyToName)) {
            $apiParams['replyToName'] = $replyToName;
        }

        if (!is_null($replyToEmail)) {
            $apiParams['replyToEmail'] = $replyToEmail;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update a Bird email provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateBirdEmailProvider(string $providerId, ?string $name = null, ?bool $enabled = null, ?string $apiKey = null, ?string $fromName = null, ?string $fromEmail = null, ?string $replyToName = null, ?string $replyToEmail = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/bird-email/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['enabled'] = $enabled;

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }

        if (!is_null($fromName)) {
            $apiParams['fromName'] = $fromName;
        }

        if (!is_null($fromEmail)) {
            $apiParams['fromEmail'] = $fromEmail;
        }

        if (!is_null($replyToName)) {
            $apiParams['replyToName'] = $replyToName;
        }

        if (!is_null($replyToEmail)) {
            $apiParams['replyToEmail'] = $replyToEmail;
        }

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new Bird SMS provider. It sends SMS through Bird with a workspace
     * API key that holds the `sms:write` scope.
     *
     * @throws AppwriteException
     */
    public function createBirdSMSProvider(string $providerId, string $name, ?string $from = null, ?string $apiKey = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/bird-sms'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update a Bird SMS provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateBirdSMSProvider(string $providerId, ?string $name = null, ?bool $enabled = null, ?string $apiKey = null, ?string $from = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/bird-sms/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['enabled'] = $enabled;

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new Firebase Cloud Messaging provider.
     *
     * @throws AppwriteException
     */
    public function createFCMProvider(string $providerId, string $name, ?array $serviceAccountJSON = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/fcm'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;
        $apiParams['serviceAccountJSON'] = $serviceAccountJSON;
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update a Firebase Cloud Messaging provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateFCMProvider(string $providerId, ?string $name = null, ?bool $enabled = null, ?array $serviceAccountJSON = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/fcm/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['enabled'] = $enabled;
        $apiParams['serviceAccountJSON'] = $serviceAccountJSON;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new Mailgun provider.
     *
     * @throws AppwriteException
     */
    public function createMailgunProvider(string $providerId, string $name, ?string $apiKey = null, ?string $domain = null, ?bool $isEuRegion = null, ?string $fromName = null, ?string $fromEmail = null, ?string $replyToName = null, ?string $replyToEmail = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/mailgun'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }

        if (!is_null($domain)) {
            $apiParams['domain'] = $domain;
        }
        $apiParams['isEuRegion'] = $isEuRegion;

        if (!is_null($fromName)) {
            $apiParams['fromName'] = $fromName;
        }

        if (!is_null($fromEmail)) {
            $apiParams['fromEmail'] = $fromEmail;
        }

        if (!is_null($replyToName)) {
            $apiParams['replyToName'] = $replyToName;
        }

        if (!is_null($replyToEmail)) {
            $apiParams['replyToEmail'] = $replyToEmail;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update a Mailgun provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateMailgunProvider(string $providerId, ?string $name = null, ?string $apiKey = null, ?string $domain = null, ?bool $isEuRegion = null, ?bool $enabled = null, ?string $fromName = null, ?string $fromEmail = null, ?string $replyToName = null, ?string $replyToEmail = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/mailgun/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }

        if (!is_null($domain)) {
            $apiParams['domain'] = $domain;
        }
        $apiParams['isEuRegion'] = $isEuRegion;
        $apiParams['enabled'] = $enabled;

        if (!is_null($fromName)) {
            $apiParams['fromName'] = $fromName;
        }

        if (!is_null($fromEmail)) {
            $apiParams['fromEmail'] = $fromEmail;
        }

        if (!is_null($replyToName)) {
            $apiParams['replyToName'] = $replyToName;
        }

        if (!is_null($replyToEmail)) {
            $apiParams['replyToEmail'] = $replyToEmail;
        }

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new MSG91 provider.
     *
     * @throws AppwriteException
     */
    public function createMsg91Provider(string $providerId, string $name, ?string $templateId = null, ?string $senderId = null, ?string $authKey = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/msg91'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;

        if (!is_null($templateId)) {
            $apiParams['templateId'] = $templateId;
        }

        if (!is_null($senderId)) {
            $apiParams['senderId'] = $senderId;
        }

        if (!is_null($authKey)) {
            $apiParams['authKey'] = $authKey;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update a MSG91 provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateMsg91Provider(string $providerId, ?string $name = null, ?bool $enabled = null, ?string $templateId = null, ?string $senderId = null, ?string $authKey = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/msg91/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['enabled'] = $enabled;

        if (!is_null($templateId)) {
            $apiParams['templateId'] = $templateId;
        }

        if (!is_null($senderId)) {
            $apiParams['senderId'] = $senderId;
        }

        if (!is_null($authKey)) {
            $apiParams['authKey'] = $authKey;
        }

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new Resend provider.
     *
     * @throws AppwriteException
     */
    public function createResendProvider(string $providerId, string $name, ?string $apiKey = null, ?string $fromName = null, ?string $fromEmail = null, ?string $replyToName = null, ?string $replyToEmail = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/resend'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }

        if (!is_null($fromName)) {
            $apiParams['fromName'] = $fromName;
        }

        if (!is_null($fromEmail)) {
            $apiParams['fromEmail'] = $fromEmail;
        }

        if (!is_null($replyToName)) {
            $apiParams['replyToName'] = $replyToName;
        }

        if (!is_null($replyToEmail)) {
            $apiParams['replyToEmail'] = $replyToEmail;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update a Resend provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateResendProvider(string $providerId, ?string $name = null, ?bool $enabled = null, ?string $apiKey = null, ?string $fromName = null, ?string $fromEmail = null, ?string $replyToName = null, ?string $replyToEmail = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/resend/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['enabled'] = $enabled;

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }

        if (!is_null($fromName)) {
            $apiParams['fromName'] = $fromName;
        }

        if (!is_null($fromEmail)) {
            $apiParams['fromEmail'] = $fromEmail;
        }

        if (!is_null($replyToName)) {
            $apiParams['replyToName'] = $replyToName;
        }

        if (!is_null($replyToEmail)) {
            $apiParams['replyToEmail'] = $replyToEmail;
        }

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new Sendgrid provider.
     *
     * @throws AppwriteException
     */
    public function createSendgridProvider(string $providerId, string $name, ?string $apiKey = null, ?string $fromName = null, ?string $fromEmail = null, ?string $replyToName = null, ?string $replyToEmail = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/sendgrid'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }

        if (!is_null($fromName)) {
            $apiParams['fromName'] = $fromName;
        }

        if (!is_null($fromEmail)) {
            $apiParams['fromEmail'] = $fromEmail;
        }

        if (!is_null($replyToName)) {
            $apiParams['replyToName'] = $replyToName;
        }

        if (!is_null($replyToEmail)) {
            $apiParams['replyToEmail'] = $replyToEmail;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update a Sendgrid provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateSendgridProvider(string $providerId, ?string $name = null, ?bool $enabled = null, ?string $apiKey = null, ?string $fromName = null, ?string $fromEmail = null, ?string $replyToName = null, ?string $replyToEmail = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/sendgrid/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['enabled'] = $enabled;

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }

        if (!is_null($fromName)) {
            $apiParams['fromName'] = $fromName;
        }

        if (!is_null($fromEmail)) {
            $apiParams['fromEmail'] = $fromEmail;
        }

        if (!is_null($replyToName)) {
            $apiParams['replyToName'] = $replyToName;
        }

        if (!is_null($replyToEmail)) {
            $apiParams['replyToEmail'] = $replyToEmail;
        }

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new Amazon SES provider.
     *
     * @throws AppwriteException
     */
    public function createSesProvider(string $providerId, string $name, ?string $accessKey = null, ?string $secretKey = null, ?string $region = null, ?string $fromName = null, ?string $fromEmail = null, ?string $replyToName = null, ?string $replyToEmail = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/ses'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;

        if (!is_null($accessKey)) {
            $apiParams['accessKey'] = $accessKey;
        }

        if (!is_null($secretKey)) {
            $apiParams['secretKey'] = $secretKey;
        }

        if (!is_null($region)) {
            $apiParams['region'] = $region;
        }

        if (!is_null($fromName)) {
            $apiParams['fromName'] = $fromName;
        }

        if (!is_null($fromEmail)) {
            $apiParams['fromEmail'] = $fromEmail;
        }

        if (!is_null($replyToName)) {
            $apiParams['replyToName'] = $replyToName;
        }

        if (!is_null($replyToEmail)) {
            $apiParams['replyToEmail'] = $replyToEmail;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update an Amazon SES provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateSesProvider(string $providerId, ?string $name = null, ?bool $enabled = null, ?string $accessKey = null, ?string $secretKey = null, ?string $region = null, ?string $fromName = null, ?string $fromEmail = null, ?string $replyToName = null, ?string $replyToEmail = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/ses/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['enabled'] = $enabled;

        if (!is_null($accessKey)) {
            $apiParams['accessKey'] = $accessKey;
        }

        if (!is_null($secretKey)) {
            $apiParams['secretKey'] = $secretKey;
        }

        if (!is_null($region)) {
            $apiParams['region'] = $region;
        }

        if (!is_null($fromName)) {
            $apiParams['fromName'] = $fromName;
        }

        if (!is_null($fromEmail)) {
            $apiParams['fromEmail'] = $fromEmail;
        }

        if (!is_null($replyToName)) {
            $apiParams['replyToName'] = $replyToName;
        }

        if (!is_null($replyToEmail)) {
            $apiParams['replyToEmail'] = $replyToEmail;
        }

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new SMTP provider.
     *
     * @throws AppwriteException
     */
    public function createSMTPProvider(string $providerId, string $name, string $host, ?int $port = null, ?string $username = null, ?string $password = null, ?SmtpEncryption $encryption = null, ?bool $autoTLS = null, ?string $mailer = null, ?string $fromName = null, ?string $fromEmail = null, ?string $replyToName = null, ?string $replyToEmail = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/smtp'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;
        $apiParams['host'] = $host;

        if (!is_null($port)) {
            $apiParams['port'] = $port;
        }

        if (!is_null($username)) {
            $apiParams['username'] = $username;
        }

        if (!is_null($password)) {
            $apiParams['password'] = $password;
        }

        if (!is_null($encryption)) {
            $apiParams['encryption'] = $encryption;
        }

        if (!is_null($autoTLS)) {
            $apiParams['autoTLS'] = $autoTLS;
        }

        if (!is_null($mailer)) {
            $apiParams['mailer'] = $mailer;
        }

        if (!is_null($fromName)) {
            $apiParams['fromName'] = $fromName;
        }

        if (!is_null($fromEmail)) {
            $apiParams['fromEmail'] = $fromEmail;
        }

        if (!is_null($replyToName)) {
            $apiParams['replyToName'] = $replyToName;
        }

        if (!is_null($replyToEmail)) {
            $apiParams['replyToEmail'] = $replyToEmail;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update a SMTP provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateSMTPProvider(string $providerId, ?string $name = null, ?string $host = null, ?int $port = null, ?string $username = null, ?string $password = null, ?SmtpEncryption $encryption = null, ?bool $autoTLS = null, ?string $mailer = null, ?string $fromName = null, ?string $fromEmail = null, ?string $replyToName = null, ?string $replyToEmail = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/smtp/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        if (!is_null($host)) {
            $apiParams['host'] = $host;
        }
        $apiParams['port'] = $port;

        if (!is_null($username)) {
            $apiParams['username'] = $username;
        }

        if (!is_null($password)) {
            $apiParams['password'] = $password;
        }

        if (!is_null($encryption)) {
            $apiParams['encryption'] = $encryption;
        }
        $apiParams['autoTLS'] = $autoTLS;

        if (!is_null($mailer)) {
            $apiParams['mailer'] = $mailer;
        }

        if (!is_null($fromName)) {
            $apiParams['fromName'] = $fromName;
        }

        if (!is_null($fromEmail)) {
            $apiParams['fromEmail'] = $fromEmail;
        }

        if (!is_null($replyToName)) {
            $apiParams['replyToName'] = $replyToName;
        }

        if (!is_null($replyToEmail)) {
            $apiParams['replyToEmail'] = $replyToEmail;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new Telesign provider.
     *
     * @throws AppwriteException
     */
    public function createTelesignProvider(string $providerId, string $name, ?string $from = null, ?string $customerId = null, ?string $apiKey = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/telesign'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

        if (!is_null($customerId)) {
            $apiParams['customerId'] = $customerId;
        }

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update a Telesign provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateTelesignProvider(string $providerId, ?string $name = null, ?bool $enabled = null, ?string $customerId = null, ?string $apiKey = null, ?string $from = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/telesign/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['enabled'] = $enabled;

        if (!is_null($customerId)) {
            $apiParams['customerId'] = $customerId;
        }

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new Textmagic provider.
     *
     * @throws AppwriteException
     */
    public function createTextmagicProvider(string $providerId, string $name, ?string $from = null, ?string $username = null, ?string $apiKey = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/textmagic'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

        if (!is_null($username)) {
            $apiParams['username'] = $username;
        }

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update a Textmagic provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateTextmagicProvider(string $providerId, ?string $name = null, ?bool $enabled = null, ?string $username = null, ?string $apiKey = null, ?string $from = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/textmagic/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['enabled'] = $enabled;

        if (!is_null($username)) {
            $apiParams['username'] = $username;
        }

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new Twilio provider.
     *
     * @throws AppwriteException
     */
    public function createTwilioProvider(string $providerId, string $name, ?string $from = null, ?string $accountSid = null, ?string $authToken = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/twilio'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

        if (!is_null($accountSid)) {
            $apiParams['accountSid'] = $accountSid;
        }

        if (!is_null($authToken)) {
            $apiParams['authToken'] = $authToken;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update a Twilio provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateTwilioProvider(string $providerId, ?string $name = null, ?bool $enabled = null, ?string $accountSid = null, ?string $authToken = null, ?string $from = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/twilio/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['enabled'] = $enabled;

        if (!is_null($accountSid)) {
            $apiParams['accountSid'] = $accountSid;
        }

        if (!is_null($authToken)) {
            $apiParams['authToken'] = $authToken;
        }

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Create a new Vonage provider.
     *
     * @throws AppwriteException
     */
    public function createVonageProvider(string $providerId, string $name, ?string $from = null, ?string $apiKey = null, ?string $apiSecret = null, ?bool $enabled = null): \Appwrite\Models\Provider
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/providers/vonage'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;
        $apiParams['name'] = $name;

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }

        if (!is_null($apiSecret)) {
            $apiParams['apiSecret'] = $apiSecret;
        }
        $apiParams['enabled'] = $enabled;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Update a Vonage provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateVonageProvider(string $providerId, ?string $name = null, ?bool $enabled = null, ?string $apiKey = null, ?string $apiSecret = null, ?string $from = null): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/vonage/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['enabled'] = $enabled;

        if (!is_null($apiKey)) {
            $apiParams['apiKey'] = $apiKey;
        }

        if (!is_null($apiSecret)) {
            $apiParams['apiSecret'] = $apiSecret;
        }

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Get a provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function getProvider(string $providerId): \Appwrite\Models\Provider
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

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

        return \Appwrite\Models\Provider::from($response);
    }

    /**
     * Delete a provider by its unique ID.
     *
     * @throws AppwriteException
     */
    public function deleteProvider(string $providerId): string
    {
        if ($providerId === '') {
            throw new AppwriteException('Missing required parameter: "providerId"');
        }

        $apiPath = str_replace(
            ['{providerId}'],
            [self::encodePath($providerId)],
            '/messaging/providers/{providerId}'
        );

        $apiParams = [];
        $apiParams['providerId'] = $providerId;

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
     * Get a list of all topics from the current Appwrite project.
     *
     * @throws AppwriteException
     */
    public function listTopics(?array $queries = null, ?string $search = null, ?bool $total = null): \Appwrite\Models\TopicList
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/topics'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
        }

        if (!is_null($search)) {
            $apiParams['search'] = $search;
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

        return \Appwrite\Models\TopicList::from($response);
    }

    /**
     * Create a new topic.
     *
     * @throws AppwriteException
     */
    public function createTopic(string $topicId, string $name, ?array $subscribe = null, ?int $qos = null, ?int $expiry = null, ?string $description = null): \Appwrite\Models\Topic
    {
        $apiPath = str_replace(
            [],
            [],
            '/messaging/topics'
        );

        $apiParams = [];
        $apiParams['topicId'] = $topicId;
        $apiParams['name'] = $name;

        if (!is_null($subscribe)) {
            $apiParams['subscribe'] = $subscribe;
        }
        $apiParams['qos'] = $qos;
        $apiParams['expiry'] = $expiry;

        if (!is_null($description)) {
            $apiParams['description'] = $description;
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

        return \Appwrite\Models\Topic::from($response);
    }

    /**
     * Get a topic by its unique ID.
     *
     * @throws AppwriteException
     */
    public function getTopic(string $topicId): \Appwrite\Models\Topic
    {
        if ($topicId === '') {
            throw new AppwriteException('Missing required parameter: "topicId"');
        }

        $apiPath = str_replace(
            ['{topicId}'],
            [self::encodePath($topicId)],
            '/messaging/topics/{topicId}'
        );

        $apiParams = [];
        $apiParams['topicId'] = $topicId;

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

        return \Appwrite\Models\Topic::from($response);
    }

    /**
     * Update a topic by its unique ID.
     *
     * @throws AppwriteException
     */
    public function updateTopic(string $topicId, ?string $name = null, ?array $subscribe = null, ?int $qos = null, ?int $expiry = null, ?string $description = null): \Appwrite\Models\Topic
    {
        if ($topicId === '') {
            throw new AppwriteException('Missing required parameter: "topicId"');
        }

        $apiPath = str_replace(
            ['{topicId}'],
            [self::encodePath($topicId)],
            '/messaging/topics/{topicId}'
        );

        $apiParams = [];
        $apiParams['topicId'] = $topicId;
        $apiParams['name'] = $name;
        $apiParams['subscribe'] = $subscribe;
        $apiParams['qos'] = $qos;
        $apiParams['expiry'] = $expiry;
        $apiParams['description'] = $description;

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

        return \Appwrite\Models\Topic::from($response);
    }

    /**
     * Delete a topic by its unique ID.
     *
     * @throws AppwriteException
     */
    public function deleteTopic(string $topicId): string
    {
        if ($topicId === '') {
            throw new AppwriteException('Missing required parameter: "topicId"');
        }

        $apiPath = str_replace(
            ['{topicId}'],
            [self::encodePath($topicId)],
            '/messaging/topics/{topicId}'
        );

        $apiParams = [];
        $apiParams['topicId'] = $topicId;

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
     * Get a list of all subscribers from the current Appwrite project.
     *
     * @throws AppwriteException
     */
    public function listSubscribers(string $topicId, ?array $queries = null, ?string $search = null, ?bool $total = null): \Appwrite\Models\SubscriberList
    {
        if ($topicId === '') {
            throw new AppwriteException('Missing required parameter: "topicId"');
        }

        $apiPath = str_replace(
            ['{topicId}'],
            [self::encodePath($topicId)],
            '/messaging/topics/{topicId}/subscribers'
        );

        $apiParams = [];
        $apiParams['topicId'] = $topicId;

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
        }

        if (!is_null($search)) {
            $apiParams['search'] = $search;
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

        return \Appwrite\Models\SubscriberList::from($response);
    }

    /**
     * Create a new subscriber.
     *
     * @throws AppwriteException
     */
    public function createSubscriber(string $topicId, string $subscriberId, string $targetId): \Appwrite\Models\Subscriber
    {
        if ($topicId === '') {
            throw new AppwriteException('Missing required parameter: "topicId"');
        }

        $apiPath = str_replace(
            ['{topicId}'],
            [self::encodePath($topicId)],
            '/messaging/topics/{topicId}/subscribers'
        );

        $apiParams = [];
        $apiParams['topicId'] = $topicId;
        $apiParams['subscriberId'] = $subscriberId;
        $apiParams['targetId'] = $targetId;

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

        return \Appwrite\Models\Subscriber::from($response);
    }

    /**
     * Get a subscriber by its unique ID.
     *
     * @throws AppwriteException
     */
    public function getSubscriber(string $topicId, string $subscriberId): \Appwrite\Models\Subscriber
    {
        if ($topicId === '') {
            throw new AppwriteException('Missing required parameter: "topicId"');
        }

        if ($subscriberId === '') {
            throw new AppwriteException('Missing required parameter: "subscriberId"');
        }

        $apiPath = str_replace(
            ['{topicId}', '{subscriberId}'],
            [self::encodePath($topicId), self::encodePath($subscriberId)],
            '/messaging/topics/{topicId}/subscribers/{subscriberId}'
        );

        $apiParams = [];
        $apiParams['topicId'] = $topicId;
        $apiParams['subscriberId'] = $subscriberId;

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

        return \Appwrite\Models\Subscriber::from($response);
    }

    /**
     * Delete a subscriber by its unique ID.
     *
     * @throws AppwriteException
     */
    public function deleteSubscriber(string $topicId, string $subscriberId): string
    {
        if ($topicId === '') {
            throw new AppwriteException('Missing required parameter: "topicId"');
        }

        if ($subscriberId === '') {
            throw new AppwriteException('Missing required parameter: "subscriberId"');
        }

        $apiPath = str_replace(
            ['{topicId}', '{subscriberId}'],
            [self::encodePath($topicId), self::encodePath($subscriberId)],
            '/messaging/topics/{topicId}/subscribers/{subscriberId}'
        );

        $apiParams = [];
        $apiParams['topicId'] = $topicId;
        $apiParams['subscriberId'] = $subscriberId;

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
}
