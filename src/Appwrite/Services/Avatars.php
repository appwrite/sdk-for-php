<?php

declare(strict_types=1);

namespace Appwrite\Services;

use Appwrite\AppwriteException;
use Appwrite\Client;
use Appwrite\Service;
use Appwrite\Enums\Browser;
use Appwrite\Enums\CreditCard;
use Appwrite\Enums\Flag;
use Appwrite\InputFile;
use Appwrite\Enums\BrowserTheme;
use Appwrite\Enums\Timezone;
use Appwrite\Enums\ImageFormat;
use Utopia\Psr7\Request\Multipart\Part;

class Avatars extends Service
{
    /**
     * You can use this endpoint to show different browser icons to your users.
     * The code argument receives the browser code as it appears in your user [GET
     * /account/sessions](https://appwrite.io/docs/references/cloud/client-web/account#getSessions)
     * endpoint. Use width, height and quality arguments to change the output
     * settings.
     *
     * When one dimension is specified and the other is 0, the image is scaled
     * with preserved aspect ratio. If both dimensions are 0, the API provides an
     * image at source quality. If dimensions are not specified, the default size
     * of image returned is 100x100px.
     *
     * @throws AppwriteException
     */
    public function getBrowser(Browser $code, ?int $width = null, ?int $height = null, ?int $quality = null): string
    {
        $apiPath = str_replace(
            ['{code}'],
            [self::encodePath((string) $code)],
            '/avatars/browsers/{code}'
        );

        $apiParams = [];
        $apiParams['code'] = $code;

        if (!is_null($width)) {
            $apiParams['width'] = $width;
        }

        if (!is_null($height)) {
            $apiParams['height'] = $height;
        }

        if (!is_null($quality)) {
            $apiParams['quality'] = $quality;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'image/png';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * The credit card endpoint will return you the icon of the credit card
     * provider you need. Use width, height and quality arguments to change the
     * output settings.
     *
     * When one dimension is specified and the other is 0, the image is scaled
     * with preserved aspect ratio. If both dimensions are 0, the API provides an
     * image at source quality. If dimensions are not specified, the default size
     * of image returned is 100x100px.
     *
     * @throws AppwriteException
     */
    public function getCreditCard(CreditCard $code, ?int $width = null, ?int $height = null, ?int $quality = null): string
    {
        $apiPath = str_replace(
            ['{code}'],
            [self::encodePath((string) $code)],
            '/avatars/credit-cards/{code}'
        );

        $apiParams = [];
        $apiParams['code'] = $code;

        if (!is_null($width)) {
            $apiParams['width'] = $width;
        }

        if (!is_null($height)) {
            $apiParams['height'] = $height;
        }

        if (!is_null($quality)) {
            $apiParams['quality'] = $quality;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'image/png';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Use this endpoint to fetch the favorite icon (AKA favicon) of any remote
     * website URL.
     *
     * This endpoint does not follow HTTP redirects.
     *
     * @throws AppwriteException
     */
    public function getFavicon(string $url): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/avatars/favicon'
        );

        $apiParams = [];
        $apiParams['url'] = $url;

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'image/*';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * You can use this endpoint to show different country flags icons to your
     * users. The code argument receives the 2 letter country code. Use width,
     * height and quality arguments to change the output settings. Country codes
     * follow the [ISO 3166-1](https://en.wikipedia.org/wiki/ISO_3166-1) standard.
     *
     * When one dimension is specified and the other is 0, the image is scaled
     * with preserved aspect ratio. If both dimensions are 0, the API provides an
     * image at source quality. If dimensions are not specified, the default size
     * of image returned is 100x100px.
     *
     * @throws AppwriteException
     */
    public function getFlag(Flag $code, ?int $width = null, ?int $height = null, ?int $quality = null): string
    {
        $apiPath = str_replace(
            ['{code}'],
            [self::encodePath((string) $code)],
            '/avatars/flags/{code}'
        );

        $apiParams = [];
        $apiParams['code'] = $code;

        if (!is_null($width)) {
            $apiParams['width'] = $width;
        }

        if (!is_null($height)) {
            $apiParams['height'] = $height;
        }

        if (!is_null($quality)) {
            $apiParams['quality'] = $quality;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'image/png';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Use this endpoint to fetch a remote image URL and crop it to any image size
     * you want. This endpoint is very useful if you need to crop and display
     * remote images in your app or in case you want to make sure a 3rd party
     * image is properly served using a TLS protocol.
     *
     * When one dimension is specified and the other is 0, the image is scaled
     * with preserved aspect ratio. If both dimensions are 0, the API provides an
     * image at source quality. If dimensions are not specified, the default size
     * of image returned is 400x400px.
     *
     * This endpoint does not follow HTTP redirects.
     *
     * @throws AppwriteException
     */
    public function getImage(string $url, ?int $width = null, ?int $height = null): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/avatars/image'
        );

        $apiParams = [];
        $apiParams['url'] = $url;

        if (!is_null($width)) {
            $apiParams['width'] = $width;
        }

        if (!is_null($height)) {
            $apiParams['height'] = $height;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'image/*';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Use this endpoint to show your user initials avatar icon on your website or
     * app. By default, this route will try to print your logged-in user name or
     * email initials. You can also overwrite the user name if you pass the 'name'
     * parameter. If no name is given and no user is logged, an empty avatar will
     * be returned.
     *
     * You can use the color and background params to change the avatar colors. By
     * default, a random theme will be selected. The random theme will persist for
     * the user's initials when reloading the same theme will always return for
     * the same initials.
     *
     * When one dimension is specified and the other is 0, the image is scaled
     * with preserved aspect ratio. If both dimensions are 0, the API provides an
     * image at source quality. If dimensions are not specified, the default size
     * of image returned is 100x100px.
     *
     * @throws AppwriteException
     */
    public function getInitials(?string $name = null, ?int $width = null, ?int $height = null, ?string $background = null): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/avatars/initials'
        );

        $apiParams = [];

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        if (!is_null($width)) {
            $apiParams['width'] = $width;
        }

        if (!is_null($height)) {
            $apiParams['height'] = $height;
        }

        if (!is_null($background)) {
            $apiParams['background'] = $background;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'image/png';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns the best available profile photo for a user. The endpoint tries
     * each source in priority order and returns the first successful result: a
     * custom uploaded photo (see avatars.updatePhoto), OAuth2 identity photo,
     * Gravatar, Libravatar, Appwrite Initials, built-in static fallback.
     *
     * Passing `userId` — `current()` for the authenticated user — resolves
     * the photo from everything known about that user: identity photos, email,
     * and name. An explicit `emailHash` or `name` then overrides just that value,
     * and the user's remaining sources stay in the chain. Without `userId`,
     * passing `emailHash` and/or `name` resolves the avatar from those values
     * alone: the hash is looked up on Gravatar and Libravatar, the name is
     * rendered as initials, and the session user stays out of the chain so their
     * own photo never shadows the avatar being asked for. When nothing is passed,
     * the photo resolves for the currently authenticated user. Emails are only
     * ever accepted pre-hashed, so no address ends up in a URL.
     *
     * @throws AppwriteException
     */
    public function getPhoto(?int $width = null, ?int $height = null, ?int $quality = null, ?string $output = null, ?string $rating = null, ?string $userId = null, ?string $emailHash = null, ?string $name = null): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/avatars/photo'
        );

        $apiParams = [];

        if (!is_null($width)) {
            $apiParams['width'] = $width;
        }

        if (!is_null($height)) {
            $apiParams['height'] = $height;
        }

        if (!is_null($quality)) {
            $apiParams['quality'] = $quality;
        }

        if (!is_null($output)) {
            $apiParams['output'] = $output;
        }

        if (!is_null($rating)) {
            $apiParams['rating'] = $rating;
        }

        if (!is_null($userId)) {
            $apiParams['userId'] = $userId;
        }

        if (!is_null($emailHash)) {
            $apiParams['emailHash'] = $emailHash;
        }

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'image/*';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Update the profile photo of the currently authenticated user, or of the
     * user passed as `userId`. Setting another user's photo needs the
     * `users.write` scope, so only API keys and Console admins can pass `userId`.
     * The uploaded image takes priority over every other photo source, including
     * OAuth2 identity photos, Gravatar, and Libravatar. Updating an already
     * customized photo replaces it. The image must be at most 5MB and is sent in
     * a single request.
     *
     * @throws AppwriteException
     */
    public function updatePhoto(InputFile $file, ?string $userId = null, ?callable $onProgress = null): \Appwrite\Models\Account
    {
        $apiPath = str_replace(
            [],
            [],
            '/avatars/photo'
        );

        $apiParams = [];
        $apiParams['file'] = $file;

        if (!is_null($userId)) {
            $apiParams['userId'] = $userId;
        }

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
                $response = $this->client->call(Client::METHOD_PUT, $apiPath, $apiHeaders, $apiParams);
                if (!is_array($response)) {
                    throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
                }

                return \Appwrite\Models\Account::from($response);
            }
        } else {
            $size = filesize($file->getPath());
            $mimeType = $file->getMimeType() ?? mime_content_type($file->getPath());
            $postedName = $file->getFilename() ?? basename($file->getPath());
            //send single file if size is less than or equal to 5MB
            if ($size <= Client::CHUNK_SIZE) {
                $apiParams['file'] = Part::file('file', $file->getPath(), $postedName, $mimeType);
                $response = $this->client->call(Client::METHOD_PUT, $apiPath, $apiHeaders, $apiParams);
                if (!is_array($response)) {
                    throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
                }

                return \Appwrite\Models\Account::from($response);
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

            return $this->client->call(Client::METHOD_PUT, $apiPath, $chunkHeaders, $chunkParams);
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

        return \Appwrite\Models\Account::from($response);
    }

    /**
     * Delete the profile photo of the currently authenticated user, or of the
     * user passed as `userId`, and store the built-in static placeholder in its
     * place. The placeholder is the user's photo from then on, so it takes
     * priority over every other photo source — OAuth2 identity photos,
     * Gravatar, Libravatar, and initials — until a new photo is uploaded with
     * avatars.updatePhoto.
     *
     * @throws AppwriteException
     */
    public function deletePhoto(?string $userId = null): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/avatars/photo'
        );

        $apiParams = [];

        if (!is_null($userId)) {
            $apiParams['userId'] = $userId;
        }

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
     * Converts a given plain text to a QR code image. You can use the query
     * parameters to change the size and style of the resulting image.
     *
     * @throws AppwriteException
     */
    public function getQR(string $text, ?int $size = null, ?int $margin = null, ?bool $download = null): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/avatars/qr'
        );

        $apiParams = [];
        $apiParams['text'] = $text;

        if (!is_null($size)) {
            $apiParams['size'] = $size;
        }

        if (!is_null($margin)) {
            $apiParams['margin'] = $margin;
        }

        if (!is_null($download)) {
            $apiParams['download'] = $download;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'image/png';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Use this endpoint to capture a screenshot of any website URL. This endpoint
     * uses a headless browser to render the webpage and capture it as an image.
     *
     * You can configure the browser viewport size, theme, user agent,
     * geolocation, permissions, and more. Capture either just the viewport or the
     * full page scroll.
     *
     * When width and height are specified, the image is resized accordingly. If
     * both dimensions are 0, the API provides an image at original size. If
     * dimensions are not specified, the default viewport size is 1280x720px.
     *
     * Set `output` to `auto` to receive avif or webp when the `Accept` header of
     * your request supports it, falling back to png.
     *
     * @throws AppwriteException
     */
    public function getScreenshot(string $url, ?array $headers = null, ?int $viewportWidth = null, ?int $viewportHeight = null, ?float $scale = null, ?BrowserTheme $theme = null, ?string $userAgent = null, ?bool $fullpage = null, ?string $locale = null, ?Timezone $timezone = null, ?float $latitude = null, ?float $longitude = null, ?float $accuracy = null, ?bool $touch = null, ?array $permissions = null, ?int $sleep = null, ?int $width = null, ?int $height = null, ?int $quality = null, ?ImageFormat $output = null): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/avatars/screenshots'
        );

        $apiParams = [];
        $apiParams['url'] = $url;

        if (!is_null($headers)) {
            $apiParams['headers'] = $headers;
        }

        if (!is_null($viewportWidth)) {
            $apiParams['viewportWidth'] = $viewportWidth;
        }

        if (!is_null($viewportHeight)) {
            $apiParams['viewportHeight'] = $viewportHeight;
        }

        if (!is_null($scale)) {
            $apiParams['scale'] = $scale;
        }

        if (!is_null($theme)) {
            $apiParams['theme'] = $theme;
        }

        if (!is_null($userAgent)) {
            $apiParams['userAgent'] = $userAgent;
        }

        if (!is_null($fullpage)) {
            $apiParams['fullpage'] = $fullpage;
        }

        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }

        if (!is_null($timezone)) {
            $apiParams['timezone'] = $timezone;
        }

        if (!is_null($latitude)) {
            $apiParams['latitude'] = $latitude;
        }

        if (!is_null($longitude)) {
            $apiParams['longitude'] = $longitude;
        }

        if (!is_null($accuracy)) {
            $apiParams['accuracy'] = $accuracy;
        }

        if (!is_null($touch)) {
            $apiParams['touch'] = $touch;
        }

        if (!is_null($permissions)) {
            $apiParams['permissions'] = $permissions;
        }

        if (!is_null($sleep)) {
            $apiParams['sleep'] = $sleep;
        }

        if (!is_null($width)) {
            $apiParams['width'] = $width;
        }

        if (!is_null($height)) {
            $apiParams['height'] = $height;
        }

        if (!is_null($quality)) {
            $apiParams['quality'] = $quality;
        }

        if (!is_null($output)) {
            $apiParams['output'] = $output;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'image/*';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns the photo of a team: the uploaded photo (see
     * avatars.updateTeamPhoto), else the initials of the team name, else a
     * built-in static placeholder.
     *
     * @throws AppwriteException
     */
    public function getTeamPhoto(string $teamId, ?int $width = null, ?int $height = null, ?int $quality = null, ?string $output = null): string
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/avatars/teams/{teamId}/photo'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;

        if (!is_null($width)) {
            $apiParams['width'] = $width;
        }

        if (!is_null($height)) {
            $apiParams['height'] = $height;
        }

        if (!is_null($quality)) {
            $apiParams['quality'] = $quality;
        }

        if (!is_null($output)) {
            $apiParams['output'] = $output;
        }

        $apiHeaders = [];
        $apiHeaders['X-Appwrite-Project'] = $this->client->getConfig('project');
        $apiHeaders['accept'] = 'image/*';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Update the photo of a team. Updating an already customized photo replaces
     * it. The image must be at most 5MB and is sent in a single request.
     *
     * @throws AppwriteException
     */
    public function updateTeamPhoto(string $teamId, InputFile $file, ?callable $onProgress = null): \Appwrite\Models\Team
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/avatars/teams/{teamId}/photo'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;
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
                $response = $this->client->call(Client::METHOD_PUT, $apiPath, $apiHeaders, $apiParams);
                if (!is_array($response)) {
                    throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
                }

                return \Appwrite\Models\Team::from($response);
            }
        } else {
            $size = filesize($file->getPath());
            $mimeType = $file->getMimeType() ?? mime_content_type($file->getPath());
            $postedName = $file->getFilename() ?? basename($file->getPath());
            //send single file if size is less than or equal to 5MB
            if ($size <= Client::CHUNK_SIZE) {
                $apiParams['file'] = Part::file('file', $file->getPath(), $postedName, $mimeType);
                $response = $this->client->call(Client::METHOD_PUT, $apiPath, $apiHeaders, $apiParams);
                if (!is_array($response)) {
                    throw new \UnexpectedValueException('Expected array response when hydrating a response model.');
                }

                return \Appwrite\Models\Team::from($response);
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

            return $this->client->call(Client::METHOD_PUT, $apiPath, $chunkHeaders, $chunkParams);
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

        return \Appwrite\Models\Team::from($response);
    }

    /**
     * Delete the photo of a team and store the built-in static placeholder in its
     * place. The placeholder is the team's photo from then on, so it takes
     * priority over the initials of the team name until a new photo is uploaded
     * with avatars.updateTeamPhoto.
     *
     * @throws AppwriteException
     */
    public function deleteTeamPhoto(string $teamId): string
    {
        if ($teamId === '') {
            throw new AppwriteException('Missing required parameter: "teamId"');
        }

        $apiPath = str_replace(
            ['{teamId}'],
            [self::encodePath($teamId)],
            '/avatars/teams/{teamId}/photo'
        );

        $apiParams = [];
        $apiParams['teamId'] = $teamId;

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
