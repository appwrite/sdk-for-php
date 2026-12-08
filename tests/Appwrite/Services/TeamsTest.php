<?php

declare(strict_types=1);

namespace Appwrite\Services;

use Appwrite\Client;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use PHPUnit\Framework\TestCase;

final class TeamsTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    private Client&MockInterface $client;
    private Teams $teams;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->teams = new Teams($this->client);
    }

    public function testMethodList(): void
    {
        $data = [
            "total" => 5,
            "teams" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "name" => "VIP",
                    "total" => 7,
                    "prefs" => [],
                    "ssoRequired" => true
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/teams',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['queries', 'search', 'total'], array_keys($params));
                    $expected = [
                        'queries' => [],
                        'search' => "<SEARCH>",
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

        $response = $this->teams->list(
            queries: [],
            search: "<SEARCH>",
            total: false
        );

        $this->assertInstanceOf(\Appwrite\Models\TeamList::class, $response);
    }
    public function testMethodCreate(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "name" => "VIP",
            "total" => 7,
            "prefs" => [],
            "ssoRequired" => true
        ];

        $this->client
            ->expects()->call(
                'POST',
                '/teams',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'name', 'roles'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'name' => "<NAME>",
                        'roles' => [],
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->create(
            "<TEAM_ID>",
            "<NAME>",
            roles: []
        );

        $this->assertInstanceOf(\Appwrite\Models\Team::class, $response);
    }
    public function testMethodGet(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "name" => "VIP",
            "total" => 7,
            "prefs" => [],
            "ssoRequired" => true
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/teams/%3CTEAM_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId'], array_keys($params));
                    $expected = [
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

        $response = $this->teams->get(
            "<TEAM_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\Team::class, $response);
    }
    public function testMethodUpdateName(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "name" => "VIP",
            "total" => 7,
            "prefs" => [],
            "ssoRequired" => true
        ];

        $this->client
            ->expects()->call(
                'PUT',
                '/teams/%3CTEAM_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'name'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'name' => "<NAME>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->updateName(
            "<TEAM_ID>",
            "<NAME>"
        );

        $this->assertInstanceOf(\Appwrite\Models\Team::class, $response);
    }
    public function testMethodDelete(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'DELETE',
                '/teams/%3CTEAM_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId'], array_keys($params));
                    $expected = [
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

        $response = $this->teams->delete(
            "<TEAM_ID>"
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
                '/teams/%3CTEAM_ID%3E/installations',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'queries', 'total'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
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

        $response = $this->teams->listInstallations(
            "<TEAM_ID>",
            queries: [],
            total: false
        );

        $this->assertInstanceOf(\Appwrite\Models\AppInstallationList::class, $response);
    }
    public function testMethodCreateInstallation(): void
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
                'POST',
                '/teams/%3CTEAM_ID%3E/installations',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'appId', 'authorizationDetails'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'appId' => "<APP_ID>",
                        'authorizationDetails' => "<AUTHORIZATION_DETAILS>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->createInstallation(
            "<TEAM_ID>",
            "<APP_ID>",
            authorizationDetails: "<AUTHORIZATION_DETAILS>"
        );

        $this->assertInstanceOf(\Appwrite\Models\AppInstallation::class, $response);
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
                '/teams/%3CTEAM_ID%3E/installations/%3CINSTALLATION_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'installationId'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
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

        $response = $this->teams->getInstallation(
            "<TEAM_ID>",
            "<INSTALLATION_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\AppInstallation::class, $response);
    }
    public function testMethodUpdateInstallation(): void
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
                'PUT',
                '/teams/%3CTEAM_ID%3E/installations/%3CINSTALLATION_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'installationId', 'authorizationDetails'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'installationId' => "<INSTALLATION_ID>",
                        'authorizationDetails' => "<AUTHORIZATION_DETAILS>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->updateInstallation(
            "<TEAM_ID>",
            "<INSTALLATION_ID>",
            authorizationDetails: "<AUTHORIZATION_DETAILS>"
        );

        $this->assertInstanceOf(\Appwrite\Models\AppInstallation::class, $response);
    }
    public function testMethodDeleteInstallation(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'DELETE',
                '/teams/%3CTEAM_ID%3E/installations/%3CINSTALLATION_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'installationId'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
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

        $response = $this->teams->deleteInstallation(
            "<TEAM_ID>",
            "<INSTALLATION_ID>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodListMemberships(): void
    {
        $data = [
            "total" => 5,
            "memberships" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "userId" => "5e5ea5c16897e",
                    "userName" => "John Doe",
                    "userEmail" => "john@appwrite.io",
                    "userPhone" => "+1 555 555 5555",
                    "teamId" => "5e5ea5c16897e",
                    "teamName" => "VIP",
                    "invited" => "2020-10-15T06:38:00.000+00:00",
                    "joined" => "2020-10-15T06:38:00.000+00:00",
                    "confirm" => true,
                    "mfa" => true,
                    "userAccessedAt" => "2020-10-15T06:38:00.000+00:00",
                    "roles" => []
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/teams/%3CTEAM_ID%3E/memberships',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'queries', 'search', 'total'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'queries' => [],
                        'search' => "<SEARCH>",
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

        $response = $this->teams->listMemberships(
            "<TEAM_ID>",
            queries: [],
            search: "<SEARCH>",
            total: false
        );

        $this->assertInstanceOf(\Appwrite\Models\MembershipList::class, $response);
    }
    public function testMethodCreateMembership(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "userId" => "5e5ea5c16897e",
            "userName" => "John Doe",
            "userEmail" => "john@appwrite.io",
            "userPhone" => "+1 555 555 5555",
            "teamId" => "5e5ea5c16897e",
            "teamName" => "VIP",
            "invited" => "2020-10-15T06:38:00.000+00:00",
            "joined" => "2020-10-15T06:38:00.000+00:00",
            "confirm" => true,
            "mfa" => true,
            "userAccessedAt" => "2020-10-15T06:38:00.000+00:00",
            "roles" => []
        ];

        $this->client
            ->expects()->call(
                'POST',
                '/teams/%3CTEAM_ID%3E/memberships',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'roles', 'email', 'userId', 'phone', 'url', 'name', 'membershipId'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'roles' => [],
                        'email' => "email@example.com",
                        'userId' => "<USER_ID>",
                        'phone' => "+12065550100",
                        'url' => "https://example.com",
                        'name' => "<NAME>",
                        'membershipId' => "<MEMBERSHIP_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->createMembership(
            "<TEAM_ID>",
            [],
            email: "email@example.com",
            userId: "<USER_ID>",
            phone: "+12065550100",
            url: "https://example.com",
            name: "<NAME>",
            membershipId: "<MEMBERSHIP_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\Membership::class, $response);
    }
    public function testMethodGetMembership(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "userId" => "5e5ea5c16897e",
            "userName" => "John Doe",
            "userEmail" => "john@appwrite.io",
            "userPhone" => "+1 555 555 5555",
            "teamId" => "5e5ea5c16897e",
            "teamName" => "VIP",
            "invited" => "2020-10-15T06:38:00.000+00:00",
            "joined" => "2020-10-15T06:38:00.000+00:00",
            "confirm" => true,
            "mfa" => true,
            "userAccessedAt" => "2020-10-15T06:38:00.000+00:00",
            "roles" => []
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/teams/%3CTEAM_ID%3E/memberships/%3CMEMBERSHIP_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'membershipId'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'membershipId' => "<MEMBERSHIP_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->getMembership(
            "<TEAM_ID>",
            "<MEMBERSHIP_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\Membership::class, $response);
    }
    public function testMethodUpdateMembership(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "userId" => "5e5ea5c16897e",
            "userName" => "John Doe",
            "userEmail" => "john@appwrite.io",
            "userPhone" => "+1 555 555 5555",
            "teamId" => "5e5ea5c16897e",
            "teamName" => "VIP",
            "invited" => "2020-10-15T06:38:00.000+00:00",
            "joined" => "2020-10-15T06:38:00.000+00:00",
            "confirm" => true,
            "mfa" => true,
            "userAccessedAt" => "2020-10-15T06:38:00.000+00:00",
            "roles" => []
        ];

        $this->client
            ->expects()->call(
                'PATCH',
                '/teams/%3CTEAM_ID%3E/memberships/%3CMEMBERSHIP_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'membershipId', 'roles'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'membershipId' => "<MEMBERSHIP_ID>",
                        'roles' => [],
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->updateMembership(
            "<TEAM_ID>",
            "<MEMBERSHIP_ID>",
            []
        );

        $this->assertInstanceOf(\Appwrite\Models\Membership::class, $response);
    }
    public function testMethodDeleteMembership(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'DELETE',
                '/teams/%3CTEAM_ID%3E/memberships/%3CMEMBERSHIP_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'membershipId'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'membershipId' => "<MEMBERSHIP_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->deleteMembership(
            "<TEAM_ID>",
            "<MEMBERSHIP_ID>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodUpdateMembershipStatus(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "userId" => "5e5ea5c16897e",
            "userName" => "John Doe",
            "userEmail" => "john@appwrite.io",
            "userPhone" => "+1 555 555 5555",
            "teamId" => "5e5ea5c16897e",
            "teamName" => "VIP",
            "invited" => "2020-10-15T06:38:00.000+00:00",
            "joined" => "2020-10-15T06:38:00.000+00:00",
            "confirm" => true,
            "mfa" => true,
            "userAccessedAt" => "2020-10-15T06:38:00.000+00:00",
            "roles" => []
        ];

        $this->client
            ->expects()->call(
                'PATCH',
                '/teams/%3CTEAM_ID%3E/memberships/%3CMEMBERSHIP_ID%3E/status',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'membershipId', 'userId', 'secret'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'membershipId' => "<MEMBERSHIP_ID>",
                        'userId' => "<USER_ID>",
                        'secret' => "<SECRET>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->updateMembershipStatus(
            "<TEAM_ID>",
            "<MEMBERSHIP_ID>",
            "<USER_ID>",
            "<SECRET>"
        );

        $this->assertInstanceOf(\Appwrite\Models\Membership::class, $response);
    }
    public function testMethodGetPrefs(): void
    {
        $data = [];

        $this->client
            ->expects()->call(
                'GET',
                '/teams/%3CTEAM_ID%3E/prefs',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId'], array_keys($params));
                    $expected = [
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

        $response = $this->teams->getPrefs(
            "<TEAM_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\Preferences::class, $response);
    }
    public function testMethodUpdatePrefs(): void
    {
        $data = [];

        $this->client
            ->expects()->call(
                'PUT',
                '/teams/%3CTEAM_ID%3E/prefs',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'prefs'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'prefs' => [],
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->updatePrefs(
            "<TEAM_ID>",
            []
        );

        $this->assertInstanceOf(\Appwrite\Models\Preferences::class, $response);
    }
    public function testMethodListSSODomains(): void
    {
        $data = [
            "total" => 5,
            "domains" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "teamId" => "5e5ea5c16897e",
                    "domain" => "example.com",
                    "status" => "unverified",
                    "recordName" => "_5e5ea5c15117e.example.com",
                    "recordValue" => "team:5e5ea5c16897e"
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/teams/%3CTEAM_ID%3E/sso/domains',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'queries', 'total'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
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

        $response = $this->teams->listSSODomains(
            "<TEAM_ID>",
            queries: [],
            total: false
        );

        $this->assertInstanceOf(\Appwrite\Models\SsoDomainList::class, $response);
    }
    public function testMethodCreateSSODomain(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "teamId" => "5e5ea5c16897e",
            "domain" => "example.com",
            "status" => "unverified",
            "recordName" => "_5e5ea5c15117e.example.com",
            "recordValue" => "team:5e5ea5c16897e"
        ];

        $this->client
            ->expects()->call(
                'POST',
                '/teams/%3CTEAM_ID%3E/sso/domains',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'domain'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'domain' => "example.com",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->createSSODomain(
            "<TEAM_ID>",
            "example.com"
        );

        $this->assertInstanceOf(\Appwrite\Models\SsoDomain::class, $response);
    }
    public function testMethodGetSSODomain(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "teamId" => "5e5ea5c16897e",
            "domain" => "example.com",
            "status" => "unverified",
            "recordName" => "_5e5ea5c15117e.example.com",
            "recordValue" => "team:5e5ea5c16897e"
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/teams/%3CTEAM_ID%3E/sso/domains/%3CDOMAIN_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'domainId'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'domainId' => "<DOMAIN_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->getSSODomain(
            "<TEAM_ID>",
            "<DOMAIN_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\SsoDomain::class, $response);
    }
    public function testMethodDeleteSSODomain(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'DELETE',
                '/teams/%3CTEAM_ID%3E/sso/domains/%3CDOMAIN_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'domainId'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'domainId' => "<DOMAIN_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->deleteSSODomain(
            "<TEAM_ID>",
            "<DOMAIN_ID>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodUpdateSSODomainStatus(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "teamId" => "5e5ea5c16897e",
            "domain" => "example.com",
            "status" => "unverified",
            "recordName" => "_5e5ea5c15117e.example.com",
            "recordValue" => "team:5e5ea5c16897e"
        ];

        $this->client
            ->expects()->call(
                'PATCH',
                '/teams/%3CTEAM_ID%3E/sso/domains/%3CDOMAIN_ID%3E/status',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'domainId'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'domainId' => "<DOMAIN_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->updateSSODomainStatus(
            "<TEAM_ID>",
            "<DOMAIN_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\SsoDomain::class, $response);
    }
    public function testMethodListSSOProviders(): void
    {
        $data = [
            "total" => 5,
            "providers" => [
                [
                    "\$id" => "5e5ea5c16897e",
                    "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
                    "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
                    "teamId" => "5e5ea5c16897e",
                    "type" => "oidc",
                    "name" => "Okta",
                    "roles" => [],
                    "enabled" => true,
                    "oidcClientId" => "0oa8k2f9xQe1Vb3Zd5d7",
                    "oidcClientSecretSet" => true,
                    "oidcWellKnownURL" => "https://example.okta.com/.well-known/openid-configuration",
                    "oidcAuthorizationURL" => "[OIDCAUTHORIZATIONURL]",
                    "oidcTokenURL" => "[OIDCTOKENURL]",
                    "oidcUserInfoURL" => "[OIDCUSERINFOURL]"
                ]
            ]
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/teams/%3CTEAM_ID%3E/sso/providers',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'queries', 'total'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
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

        $response = $this->teams->listSSOProviders(
            "<TEAM_ID>",
            queries: [],
            total: false
        );

        $this->assertInstanceOf(\Appwrite\Models\SsoProviderList::class, $response);
    }
    public function testMethodCreateOidcSsoProvider(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "teamId" => "5e5ea5c16897e",
            "type" => "oidc",
            "name" => "Okta",
            "roles" => [],
            "enabled" => true,
            "oidcClientId" => "0oa8k2f9xQe1Vb3Zd5d7",
            "oidcClientSecretSet" => true,
            "oidcWellKnownURL" => "https://example.okta.com/.well-known/openid-configuration",
            "oidcAuthorizationURL" => "[OIDCAUTHORIZATIONURL]",
            "oidcTokenURL" => "[OIDCTOKENURL]",
            "oidcUserInfoURL" => "[OIDCUSERINFOURL]"
        ];

        $this->client
            ->expects()->call(
                'POST',
                '/teams/%3CTEAM_ID%3E/sso/providers/oidc',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'name', 'roles', 'clientId', 'clientSecret', 'wellKnownURL', 'authorizationURL', 'tokenURL', 'userInfoURL', 'enabled'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'name' => "<NAME>",
                        'roles' => [],
                        'clientId' => "<CLIENT_ID>",
                        'clientSecret' => "<CLIENT_SECRET>",
                        'wellKnownURL' => "wellKnownURL",
                        'authorizationURL' => "authorizationURL",
                        'tokenURL' => "tokenURL",
                        'userInfoURL' => "userInfoURL",
                        'enabled' => false,
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->createOidcSsoProvider(
            "<TEAM_ID>",
            "<NAME>",
            [],
            "<CLIENT_ID>",
            "<CLIENT_SECRET>",
            wellKnownURL: "wellKnownURL",
            authorizationURL: "authorizationURL",
            tokenURL: "tokenURL",
            userInfoURL: "userInfoURL",
            enabled: false
        );

        $this->assertInstanceOf(\Appwrite\Models\SsoProvider::class, $response);
    }
    public function testMethodUpdateOidcSsoProvider(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "teamId" => "5e5ea5c16897e",
            "type" => "oidc",
            "name" => "Okta",
            "roles" => [],
            "enabled" => true,
            "oidcClientId" => "0oa8k2f9xQe1Vb3Zd5d7",
            "oidcClientSecretSet" => true,
            "oidcWellKnownURL" => "https://example.okta.com/.well-known/openid-configuration",
            "oidcAuthorizationURL" => "[OIDCAUTHORIZATIONURL]",
            "oidcTokenURL" => "[OIDCTOKENURL]",
            "oidcUserInfoURL" => "[OIDCUSERINFOURL]"
        ];

        $this->client
            ->expects()->call(
                'PUT',
                '/teams/%3CTEAM_ID%3E/sso/providers/oidc/%3CPROVIDER_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'providerId', 'name', 'roles', 'clientId', 'clientSecret', 'wellKnownURL', 'authorizationURL', 'tokenURL', 'userInfoURL', 'enabled'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'providerId' => "<PROVIDER_ID>",
                        'name' => "<NAME>",
                        'roles' => [],
                        'clientId' => "<CLIENT_ID>",
                        'clientSecret' => "<CLIENT_SECRET>",
                        'wellKnownURL' => "wellKnownURL",
                        'authorizationURL' => "authorizationURL",
                        'tokenURL' => "tokenURL",
                        'userInfoURL' => "userInfoURL",
                        'enabled' => false,
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->updateOidcSsoProvider(
            "<TEAM_ID>",
            "<PROVIDER_ID>",
            "<NAME>",
            [],
            "<CLIENT_ID>",
            clientSecret: "<CLIENT_SECRET>",
            wellKnownURL: "wellKnownURL",
            authorizationURL: "authorizationURL",
            tokenURL: "tokenURL",
            userInfoURL: "userInfoURL",
            enabled: false
        );

        $this->assertInstanceOf(\Appwrite\Models\SsoProvider::class, $response);
    }
    public function testMethodGetSSOProvider(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "teamId" => "5e5ea5c16897e",
            "type" => "oidc",
            "name" => "Okta",
            "roles" => [],
            "enabled" => true,
            "oidcClientId" => "0oa8k2f9xQe1Vb3Zd5d7",
            "oidcClientSecretSet" => true,
            "oidcWellKnownURL" => "https://example.okta.com/.well-known/openid-configuration",
            "oidcAuthorizationURL" => "[OIDCAUTHORIZATIONURL]",
            "oidcTokenURL" => "[OIDCTOKENURL]",
            "oidcUserInfoURL" => "[OIDCUSERINFOURL]"
        ];

        $this->client
            ->expects()->call(
                'GET',
                '/teams/%3CTEAM_ID%3E/sso/providers/%3CPROVIDER_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'providerId'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'providerId' => "<PROVIDER_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->getSSOProvider(
            "<TEAM_ID>",
            "<PROVIDER_ID>"
        );

        $this->assertInstanceOf(\Appwrite\Models\SsoProvider::class, $response);
    }
    public function testMethodDeleteSSOProvider(): void
    {
        $data = '';

        $this->client
            ->expects()->call(
                'DELETE',
                '/teams/%3CTEAM_ID%3E/sso/providers/%3CPROVIDER_ID%3E',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'providerId'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'providerId' => "<PROVIDER_ID>",
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->deleteSSOProvider(
            "<TEAM_ID>",
            "<PROVIDER_ID>"
        );

        $this->assertSame($data, $response);
    }
    public function testMethodUpdateSSORequired(): void
    {
        $data = [
            "\$id" => "5e5ea5c16897e",
            "\$createdAt" => "2020-10-15T06:38:00.000+00:00",
            "\$updatedAt" => "2020-10-15T06:38:00.000+00:00",
            "name" => "VIP",
            "total" => 7,
            "prefs" => [],
            "ssoRequired" => true
        ];

        $this->client
            ->expects()->call(
                'PATCH',
                '/teams/%3CTEAM_ID%3E/sso/required',
                Mockery::any(),
                Mockery::on(function (array $params): bool {
                    $this->assertSame(['teamId', 'required'], array_keys($params));
                    $expected = [
                        'teamId' => "<TEAM_ID>",
                        'required' => false,
                    ];
                    $this->assertSame($expected, array_intersect_key($params, $expected));

                    return true;
                })
            )
            ->andReturn($data);
        $this->client
            ->allows()->getConfig(Mockery::any())
            ->andReturn('');

        $response = $this->teams->updateSSORequired(
            "<TEAM_ID>",
            false
        );

        $this->assertInstanceOf(\Appwrite\Models\Team::class, $response);
    }
}
