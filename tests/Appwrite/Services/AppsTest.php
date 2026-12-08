<?php

declare(strict_types=1);

namespace Appwrite\Services;

use Appwrite\Client;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use PHPUnit\Framework\TestCase;
use Appwrite\Enums\UsageRange;

final class AppsTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    private Client&MockInterface $client;
    private Apps $apps;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->apps = new Apps($this->client);
    }

    public function testMethodList(): void
    {
        $data = [
            "total" => 5,
            "apps" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "name" => "My Application",
                    "description" => "Connect your workspace to My Application.",
                    "clientUri" => "https://example.com",
                    "logoUri" => "https://example.com/logo.png",
                    "privacyPolicyUrl" => "https://example.com/privacy",
                    "termsUrl" => "https://example.com/terms",
                    "contacts" => [],
                    "tagline" => "Automate your workspace.",
                    "tags" => [],
                    "labels" => [],
                    "images" => [],
                    "supportUrl" => "https://example.com/support",
                    "dataDeletionUrl" => "https://example.com/data-deletion",
                    "redirectUris" => [],
                    "postLogoutRedirectUris" => [],
                    "enabled" => true,
                    "type" => "confidential",
                    "deviceFlow" => true,
                    "teamId" => "5e5ea5c16897e",
                    "userId" => "5e5ea5c16897e",
                    "installationScopes" => [],
                    "installationRedirectUrl" => "https://example.com/setup",
                    "installs" => 12,
                    "secrets" => [
                        [
                            "\$id" => "5e5ea5c16897e",
                            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                            "appId" => "5e5ea5c16897e",
                            "secret" => "[SECRET]",
                            "hint" => "f5c6c7",
                            "createdById" => "5e5ea5c16897e",
                            "createdByName" => "Walter White"
                        ]
                    ]
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/apps',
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

        $response = $this->apps->list(
            queries: [],
            total: false
        );

        $this->assertInstanceOf(\Appwrite\Models\AppsList::class, $response);
    }
    public function testMethodCreate(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "name" => "My Application",
            "description" => "Connect your workspace to My Application.",
            "clientUri" => "https://example.com",
            "logoUri" => "https://example.com/logo.png",
            "privacyPolicyUrl" => "https://example.com/privacy",
            "termsUrl" => "https://example.com/terms",
            "contacts" => [],
            "tagline" => "Automate your workspace.",
            "tags" => [],
            "labels" => [],
            "images" => [],
            "supportUrl" => "https://example.com/support",
            "dataDeletionUrl" => "https://example.com/data-deletion",
            "redirectUris" => [],
            "postLogoutRedirectUris" => [],
            "enabled" => true,
            "type" => "confidential",
            "deviceFlow" => true,
            "teamId" => "5e5ea5c16897e",
            "userId" => "5e5ea5c16897e",
            "installationScopes" => [],
            "installationRedirectUrl" => "https://example.com/setup",
            "installs" => 12,
            "secrets" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "appId" => "5e5ea5c16897e",
                    "secret" => "[SECRET]",
                    "hint" => "f5c6c7",
                    "createdById" => "5e5ea5c16897e",
                    "createdByName" => "Walter White"
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'POST',
                '/apps',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'name', 'redirectUris', 'description', 'clientUri', 'logoUri', 'privacyPolicyUrl', 'termsUrl', 'contacts', 'tagline', 'tags', 'images', 'supportUrl', 'dataDeletionUrl', 'postLogoutRedirectUris', 'enabled', 'type', 'deviceFlow', 'teamId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                        'name' => "<NAME>",
                        'redirectUris' => [],
                        'description' => "<DESCRIPTION>",
                        'clientUri' => "https://example.com",
                        'logoUri' => "https://example.com",
                        'privacyPolicyUrl' => "https://example.com",
                        'termsUrl' => "https://example.com",
                        'contacts' => [],
                        'tagline' => "<TAGLINE>",
                        'tags' => [],
                        'images' => [],
                        'supportUrl' => "https://example.com",
                        'dataDeletionUrl' => "https://example.com",
                        'postLogoutRedirectUris' => [],
                        'enabled' => false,
                        'type' => "public",
                        'deviceFlow' => false,
                        'teamId' => "<TEAM_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->create(
            "<APP_ID>",
            "<NAME>",
            [],
            description: "<DESCRIPTION>",
            clientUri: "https://example.com",
            logoUri: "https://example.com",
            privacyPolicyUrl: "https://example.com",
            termsUrl: "https://example.com",
            contacts: [],
            tagline: "<TAGLINE>",
            tags: [],
            images: [],
            supportUrl: "https://example.com",
            dataDeletionUrl: "https://example.com",
            postLogoutRedirectUris: [],
            enabled: false,
            type: "public",
            deviceFlow: false,
            teamId: "<TEAM_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\App::class, $response);
    }
    public function testMethodListInstallationScopes(): void
    {
        $data = [
            "total" => 5,
            "scopes" => [
                [
                    "value" => "organization:organization.read",
                    "description" => "Access to read the organization",
                    "type" => "organization",
                    "category" => "Organization",
                    "deprecated" => true
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/apps/scopes/installations',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame([], array_keys($params));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->listInstallationScopes();

        $this->assertInstanceOf(\Appwrite\Models\AppScopeList::class, $response);
    }
    public function testMethodListOAuth2Scopes(): void
    {
        $data = [
            "total" => 5,
            "scopes" => [
                [
                    "value" => "organization:organization.read",
                    "description" => "Access to read the organization",
                    "type" => "organization",
                    "category" => "Organization",
                    "deprecated" => true
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/apps/scopes/oauth2',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame([], array_keys($params));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->listOAuth2Scopes();

        $this->assertInstanceOf(\Appwrite\Models\AppScopeList::class, $response);
    }
    public function testMethodGet(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "name" => "My Application",
            "description" => "Connect your workspace to My Application.",
            "clientUri" => "https://example.com",
            "logoUri" => "https://example.com/logo.png",
            "privacyPolicyUrl" => "https://example.com/privacy",
            "termsUrl" => "https://example.com/terms",
            "contacts" => [],
            "tagline" => "Automate your workspace.",
            "tags" => [],
            "labels" => [],
            "images" => [],
            "supportUrl" => "https://example.com/support",
            "dataDeletionUrl" => "https://example.com/data-deletion",
            "redirectUris" => [],
            "postLogoutRedirectUris" => [],
            "enabled" => true,
            "type" => "confidential",
            "deviceFlow" => true,
            "teamId" => "5e5ea5c16897e",
            "userId" => "5e5ea5c16897e",
            "installationScopes" => [],
            "installationRedirectUrl" => "https://example.com/setup",
            "installs" => 12,
            "secrets" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "appId" => "5e5ea5c16897e",
                    "secret" => "[SECRET]",
                    "hint" => "f5c6c7",
                    "createdById" => "5e5ea5c16897e",
                    "createdByName" => "Walter White"
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/apps/%3CAPP_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->get(
            "<APP_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\App::class, $response);
    }
    public function testMethodUpdate(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "name" => "My Application",
            "description" => "Connect your workspace to My Application.",
            "clientUri" => "https://example.com",
            "logoUri" => "https://example.com/logo.png",
            "privacyPolicyUrl" => "https://example.com/privacy",
            "termsUrl" => "https://example.com/terms",
            "contacts" => [],
            "tagline" => "Automate your workspace.",
            "tags" => [],
            "labels" => [],
            "images" => [],
            "supportUrl" => "https://example.com/support",
            "dataDeletionUrl" => "https://example.com/data-deletion",
            "redirectUris" => [],
            "postLogoutRedirectUris" => [],
            "enabled" => true,
            "type" => "confidential",
            "deviceFlow" => true,
            "teamId" => "5e5ea5c16897e",
            "userId" => "5e5ea5c16897e",
            "installationScopes" => [],
            "installationRedirectUrl" => "https://example.com/setup",
            "installs" => 12,
            "secrets" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "appId" => "5e5ea5c16897e",
                    "secret" => "[SECRET]",
                    "hint" => "f5c6c7",
                    "createdById" => "5e5ea5c16897e",
                    "createdByName" => "Walter White"
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'PUT',
                '/apps/%3CAPP_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'name', 'description', 'clientUri', 'logoUri', 'privacyPolicyUrl', 'termsUrl', 'contacts', 'tagline', 'tags', 'images', 'supportUrl', 'dataDeletionUrl', 'enabled', 'redirectUris', 'postLogoutRedirectUris', 'type', 'deviceFlow', 'installationScopes', 'installationRedirectUrl'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                        'name' => "<NAME>",
                        'description' => "<DESCRIPTION>",
                        'clientUri' => "https://example.com",
                        'logoUri' => "https://example.com",
                        'privacyPolicyUrl' => "https://example.com",
                        'termsUrl' => "https://example.com",
                        'contacts' => [],
                        'tagline' => "<TAGLINE>",
                        'tags' => [],
                        'images' => [],
                        'supportUrl' => "https://example.com",
                        'dataDeletionUrl' => "https://example.com",
                        'enabled' => false,
                        'redirectUris' => [],
                        'postLogoutRedirectUris' => [],
                        'type' => "public",
                        'deviceFlow' => false,
                        'installationScopes' => [],
                        'installationRedirectUrl' => "https://example.com",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->update(
            "<APP_ID>",
            "<NAME>",
            description: "<DESCRIPTION>",
            clientUri: "https://example.com",
            logoUri: "https://example.com",
            privacyPolicyUrl: "https://example.com",
            termsUrl: "https://example.com",
            contacts: [],
            tagline: "<TAGLINE>",
            tags: [],
            images: [],
            supportUrl: "https://example.com",
            dataDeletionUrl: "https://example.com",
            enabled: false,
            redirectUris: [],
            postLogoutRedirectUris: [],
            type: "public",
            deviceFlow: false,
            installationScopes: [],
            installationRedirectUrl: "https://example.com"
        );

        $this->assertInstanceOf(\Appwrite\Models\App::class, $response);
    }
    public function testMethodDelete(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'DELETE',
                '/apps/%3CAPP_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->delete(
            "<APP_ID>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodListInstallations(): void
    {
        $data = [
            "total" => 5,
            "installations" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "appId" => "5e5ea5c16897e",
                    "teamId" => "5e5ea5c16897e",
                    "scopes" => [],
                    "authorizationDetails" => [],
                    "createdById" => "5e5ea5c16897e",
                    "createdByName" => "Walter White"
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/apps/%3CAPP_ID%3E/installations',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'queries', 'total'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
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

        $response = $this->apps->listInstallations(
            "<APP_ID>",
            queries: [],
            total: false
        );

        $this->assertInstanceOf(\Appwrite\Models\AppInstallationList::class, $response);
    }
    public function testMethodGetInstallation(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "appId" => "5e5ea5c16897e",
            "teamId" => "5e5ea5c16897e",
            "scopes" => [],
            "authorizationDetails" => [],
            "createdById" => "5e5ea5c16897e",
            "createdByName" => "Walter White"
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/apps/%3CAPP_ID%3E/installations/%3CINSTALLATION_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'installationId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                        'installationId' => "<INSTALLATION_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->getInstallation(
            "<APP_ID>",
            "<INSTALLATION_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\AppInstallation::class, $response);
    }
    public function testMethodDeleteInstallation(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'DELETE',
                '/apps/%3CAPP_ID%3E/installations/%3CINSTALLATION_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'installationId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                        'installationId' => "<INSTALLATION_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->deleteInstallation(
            "<APP_ID>",
            "<INSTALLATION_ID>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodCreateInstallationToken(): void
    {
        $data = [
            "access_token" => "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9...",
            "token_type" => "Bearer",
            "expires_in" => 3600,
            "refresh_token" => "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
            "scope" => "openid email profile"
        ];

        $this->client
            ->expects()->call(
                'POST',
                '/apps/%3CAPP_ID%3E/installations/%3CINSTALLATION_ID%3E/tokens',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'installationId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                        'installationId' => "<INSTALLATION_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->createInstallationToken(
            "<APP_ID>",
            "<INSTALLATION_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\Oauth2Token::class, $response);
    }
    public function testMethodListKeys(): void
    {
        $data = [
            "total" => 5,
            "keys" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "appId" => "5e5ea5c16897e",
                    "secret" => "5f3c8d2a1b9e4f7a6c8b2d1e9f4a7b3c5d8e1f2a9b4c7d6e3f5a8b1c4d7e2f9a",
                    "hint" => "f5c6c7",
                    "createdById" => "5e5ea5c16897e",
                    "createdByName" => "Walter White"
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/apps/%3CAPP_ID%3E/keys',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'queries', 'total'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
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

        $response = $this->apps->listKeys(
            "<APP_ID>",
            queries: [],
            total: false
        );

        $this->assertInstanceOf(\Appwrite\Models\AppKeyList::class, $response);
    }
    public function testMethodCreateKey(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "appId" => "5e5ea5c16897e",
            "secret" => "5f3c8d2a1b9e4f7a6c8b2d1e9f4a7b3c5d8e1f2a9b4c7d6e3f5a8b1c4d7e2f9a",
            "hint" => "f5c6c7",
            "createdById" => "5e5ea5c16897e",
            "createdByName" => "Walter White"
        ];

        $this->client
            ->expects()->call(
                'POST',
                '/apps/%3CAPP_ID%3E/keys',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->createKey(
            "<APP_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\AppKey::class, $response);
    }
    public function testMethodGetKey(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "appId" => "5e5ea5c16897e",
            "secret" => "5f3c8d2a1b9e4f7a6c8b2d1e9f4a7b3c5d8e1f2a9b4c7d6e3f5a8b1c4d7e2f9a",
            "hint" => "f5c6c7",
            "createdById" => "5e5ea5c16897e",
            "createdByName" => "Walter White"
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/apps/%3CAPP_ID%3E/keys/%3CKEY_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'keyId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                        'keyId' => "<KEY_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->getKey(
            "<APP_ID>",
            "<KEY_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\AppKey::class, $response);
    }
    public function testMethodDeleteKey(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'DELETE',
                '/apps/%3CAPP_ID%3E/keys/%3CKEY_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'keyId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                        'keyId' => "<KEY_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->deleteKey(
            "<APP_ID>",
            "<KEY_ID>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodUpdateLabels(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "name" => "My Application",
            "description" => "Connect your workspace to My Application.",
            "clientUri" => "https://example.com",
            "logoUri" => "https://example.com/logo.png",
            "privacyPolicyUrl" => "https://example.com/privacy",
            "termsUrl" => "https://example.com/terms",
            "contacts" => [],
            "tagline" => "Automate your workspace.",
            "tags" => [],
            "labels" => [],
            "images" => [],
            "supportUrl" => "https://example.com/support",
            "dataDeletionUrl" => "https://example.com/data-deletion",
            "redirectUris" => [],
            "postLogoutRedirectUris" => [],
            "enabled" => true,
            "type" => "confidential",
            "deviceFlow" => true,
            "teamId" => "5e5ea5c16897e",
            "userId" => "5e5ea5c16897e",
            "installationScopes" => [],
            "installationRedirectUrl" => "https://example.com/setup",
            "installs" => 12,
            "secrets" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "appId" => "5e5ea5c16897e",
                    "secret" => "[SECRET]",
                    "hint" => "f5c6c7",
                    "createdById" => "5e5ea5c16897e",
                    "createdByName" => "Walter White"
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'PUT',
                '/apps/%3CAPP_ID%3E/labels',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'labels'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                        'labels' => [],
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->updateLabels(
            "<APP_ID>",
            []
        );

        $this->assertInstanceOf(\Appwrite\Models\App::class, $response);
    }
    public function testMethodListSecrets(): void
    {
        $data = [
            "total" => 5,
            "secrets" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "appId" => "5e5ea5c16897e",
                    "secret" => "[SECRET]",
                    "hint" => "f5c6c7",
                    "createdById" => "5e5ea5c16897e",
                    "createdByName" => "Walter White"
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/apps/%3CAPP_ID%3E/secrets',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'queries', 'total'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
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

        $response = $this->apps->listSecrets(
            "<APP_ID>",
            queries: [],
            total: false
        );

        $this->assertInstanceOf(\Appwrite\Models\AppSecretList::class, $response);
    }
    public function testMethodCreateSecret(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "appId" => "5e5ea5c16897e",
            "secret" => "5f3c8d2a1b9e4f7a6c8b2d1e9f4a7b3c5d8e1f2a9b4c7d6e3f5a8b1c4d7e2f9a",
            "hint" => "f5c6c7",
            "createdById" => "5e5ea5c16897e",
            "createdByName" => "Walter White"
        ];

        $this->client
            ->expects()->call(
                'POST',
                '/apps/%3CAPP_ID%3E/secrets',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->createSecret(
            "<APP_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\AppSecretPlaintext::class, $response);
    }
    public function testMethodGetSecret(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "appId" => "5e5ea5c16897e",
            "secret" => "[SECRET]",
            "hint" => "f5c6c7",
            "createdById" => "5e5ea5c16897e",
            "createdByName" => "Walter White"
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/apps/%3CAPP_ID%3E/secrets/%3CSECRET_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'secretId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                        'secretId' => "<SECRET_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->getSecret(
            "<APP_ID>",
            "<SECRET_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\AppSecret::class, $response);
    }
    public function testMethodDeleteSecret(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'DELETE',
                '/apps/%3CAPP_ID%3E/secrets/%3CSECRET_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'secretId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                        'secretId' => "<SECRET_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->deleteSecret(
            "<APP_ID>",
            "<SECRET_ID>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodUpdateTeam(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "name" => "My Application",
            "description" => "Connect your workspace to My Application.",
            "clientUri" => "https://example.com",
            "logoUri" => "https://example.com/logo.png",
            "privacyPolicyUrl" => "https://example.com/privacy",
            "termsUrl" => "https://example.com/terms",
            "contacts" => [],
            "tagline" => "Automate your workspace.",
            "tags" => [],
            "labels" => [],
            "images" => [],
            "supportUrl" => "https://example.com/support",
            "dataDeletionUrl" => "https://example.com/data-deletion",
            "redirectUris" => [],
            "postLogoutRedirectUris" => [],
            "enabled" => true,
            "type" => "confidential",
            "deviceFlow" => true,
            "teamId" => "5e5ea5c16897e",
            "userId" => "5e5ea5c16897e",
            "installationScopes" => [],
            "installationRedirectUrl" => "https://example.com/setup",
            "installs" => 12,
            "secrets" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "appId" => "5e5ea5c16897e",
                    "secret" => "[SECRET]",
                    "hint" => "f5c6c7",
                    "createdById" => "5e5ea5c16897e",
                    "createdByName" => "Walter White"
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'PATCH',
                '/apps/%3CAPP_ID%3E/team',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'teamId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                        'teamId' => "<TEAM_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->updateTeam(
            "<APP_ID>",
            "<TEAM_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\App::class, $response);
    }
    public function testMethodDeleteTokens(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'DELETE',
                '/apps/%3CAPP_ID%3E/tokens',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->deleteTokens(
            "<APP_ID>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodGetUsage(): void
    {
        $data = [
            "range" => "30d",
            "installationsTotal" => 0,
            "usersTotal" => 0,
            "installations" => [
                [
                    "value" => 1,
                    "date" => "2020-10-15T06:38:00.000+00:00"
                ]
            ],
            "users" => [
                [
                    "value" => 1,
                    "date" => "2020-10-15T06:38:00.000+00:00"
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/apps/%3CAPP_ID%3E/usage',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['appId', 'range'], array_keys($params));
                    $expected = [
                        'appId' => "<APP_ID>",
                        'range' => UsageRange::TWENTYFOURHOURS(),
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->apps->getUsage(
            "<APP_ID>",
            range: UsageRange::TWENTYFOURHOURS()
        );

        $this->assertInstanceOf(\Appwrite\Models\UsageApp::class, $response);
    }
}
