<?php

declare(strict_types=1);

namespace Appwrite\Enums;

use JsonSerializable;
use Stringable;

class ProjectPolicyId implements JsonSerializable, Stringable
{
    private static ProjectPolicyId $PASSWORDDICTIONARY;
    private static ProjectPolicyId $PASSWORDHISTORY;
    private static ProjectPolicyId $PASSWORDSTRENGTH;
    private static ProjectPolicyId $PASSWORDPERSONALDATA;
    private static ProjectPolicyId $PASSWORDPWNED;
    private static ProjectPolicyId $PASSWORDROTATION;
    private static ProjectPolicyId $SESSIONALERT;
    private static ProjectPolicyId $SESSIONDURATION;
    private static ProjectPolicyId $SESSIONINVALIDATION;
    private static ProjectPolicyId $SESSIONLIMIT;
    private static ProjectPolicyId $USERLIMIT;
    private static ProjectPolicyId $MEMBERSHIPPRIVACY;
    private static ProjectPolicyId $MFAFACTORS;
    private static ProjectPolicyId $DENYALIASEDEMAIL;
    private static ProjectPolicyId $DENYDISPOSABLEEMAIL;
    private static ProjectPolicyId $DENYFREEEMAIL;
    private static ProjectPolicyId $DENYCORPORATEEMAIL;
    private static ProjectPolicyId $DENYREALTIMEGUESTS;
    private static ProjectPolicyId $PASSKEY;
    private static ProjectPolicyId $ACCOUNTDEVICES;
    private static ProjectPolicyId $AIDATA;

    private function __construct(private readonly string $value)
    {
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public static function PASSWORDDICTIONARY(): ProjectPolicyId
    {
        self::$PASSWORDDICTIONARY ??= new ProjectPolicyId('password-dictionary');

        return self::$PASSWORDDICTIONARY;
    }
    public static function PASSWORDHISTORY(): ProjectPolicyId
    {
        self::$PASSWORDHISTORY ??= new ProjectPolicyId('password-history');

        return self::$PASSWORDHISTORY;
    }
    public static function PASSWORDSTRENGTH(): ProjectPolicyId
    {
        self::$PASSWORDSTRENGTH ??= new ProjectPolicyId('password-strength');

        return self::$PASSWORDSTRENGTH;
    }
    public static function PASSWORDPERSONALDATA(): ProjectPolicyId
    {
        self::$PASSWORDPERSONALDATA ??= new ProjectPolicyId('password-personal-data');

        return self::$PASSWORDPERSONALDATA;
    }
    public static function PASSWORDPWNED(): ProjectPolicyId
    {
        self::$PASSWORDPWNED ??= new ProjectPolicyId('password-pwned');

        return self::$PASSWORDPWNED;
    }
    public static function PASSWORDROTATION(): ProjectPolicyId
    {
        self::$PASSWORDROTATION ??= new ProjectPolicyId('password-rotation');

        return self::$PASSWORDROTATION;
    }
    public static function SESSIONALERT(): ProjectPolicyId
    {
        self::$SESSIONALERT ??= new ProjectPolicyId('session-alert');

        return self::$SESSIONALERT;
    }
    public static function SESSIONDURATION(): ProjectPolicyId
    {
        self::$SESSIONDURATION ??= new ProjectPolicyId('session-duration');

        return self::$SESSIONDURATION;
    }
    public static function SESSIONINVALIDATION(): ProjectPolicyId
    {
        self::$SESSIONINVALIDATION ??= new ProjectPolicyId('session-invalidation');

        return self::$SESSIONINVALIDATION;
    }
    public static function SESSIONLIMIT(): ProjectPolicyId
    {
        self::$SESSIONLIMIT ??= new ProjectPolicyId('session-limit');

        return self::$SESSIONLIMIT;
    }
    public static function USERLIMIT(): ProjectPolicyId
    {
        self::$USERLIMIT ??= new ProjectPolicyId('user-limit');

        return self::$USERLIMIT;
    }
    public static function MEMBERSHIPPRIVACY(): ProjectPolicyId
    {
        self::$MEMBERSHIPPRIVACY ??= new ProjectPolicyId('membership-privacy');

        return self::$MEMBERSHIPPRIVACY;
    }
    public static function MFAFACTORS(): ProjectPolicyId
    {
        self::$MFAFACTORS ??= new ProjectPolicyId('mfa-factors');

        return self::$MFAFACTORS;
    }
    public static function DENYALIASEDEMAIL(): ProjectPolicyId
    {
        self::$DENYALIASEDEMAIL ??= new ProjectPolicyId('deny-aliased-email');

        return self::$DENYALIASEDEMAIL;
    }
    public static function DENYDISPOSABLEEMAIL(): ProjectPolicyId
    {
        self::$DENYDISPOSABLEEMAIL ??= new ProjectPolicyId('deny-disposable-email');

        return self::$DENYDISPOSABLEEMAIL;
    }
    public static function DENYFREEEMAIL(): ProjectPolicyId
    {
        self::$DENYFREEEMAIL ??= new ProjectPolicyId('deny-free-email');

        return self::$DENYFREEEMAIL;
    }
    public static function DENYCORPORATEEMAIL(): ProjectPolicyId
    {
        self::$DENYCORPORATEEMAIL ??= new ProjectPolicyId('deny-corporate-email');

        return self::$DENYCORPORATEEMAIL;
    }
    public static function DENYREALTIMEGUESTS(): ProjectPolicyId
    {
        self::$DENYREALTIMEGUESTS ??= new ProjectPolicyId('deny-realtime-guests');

        return self::$DENYREALTIMEGUESTS;
    }
    public static function PASSKEY(): ProjectPolicyId
    {
        self::$PASSKEY ??= new ProjectPolicyId('passkey');

        return self::$PASSKEY;
    }
    public static function ACCOUNTDEVICES(): ProjectPolicyId
    {
        self::$ACCOUNTDEVICES ??= new ProjectPolicyId('account-devices');

        return self::$ACCOUNTDEVICES;
    }
    public static function AIDATA(): ProjectPolicyId
    {
        self::$AIDATA ??= new ProjectPolicyId('ai-data');

        return self::$AIDATA;
    }

    public static function from(string $value): self
    {
        return match ($value) {
            'password-dictionary' => self::PASSWORDDICTIONARY(),
            'password-history' => self::PASSWORDHISTORY(),
            'password-strength' => self::PASSWORDSTRENGTH(),
            'password-personal-data' => self::PASSWORDPERSONALDATA(),
            'password-pwned' => self::PASSWORDPWNED(),
            'password-rotation' => self::PASSWORDROTATION(),
            'session-alert' => self::SESSIONALERT(),
            'session-duration' => self::SESSIONDURATION(),
            'session-invalidation' => self::SESSIONINVALIDATION(),
            'session-limit' => self::SESSIONLIMIT(),
            'user-limit' => self::USERLIMIT(),
            'membership-privacy' => self::MEMBERSHIPPRIVACY(),
            'mfa-factors' => self::MFAFACTORS(),
            'deny-aliased-email' => self::DENYALIASEDEMAIL(),
            'deny-disposable-email' => self::DENYDISPOSABLEEMAIL(),
            'deny-free-email' => self::DENYFREEEMAIL(),
            'deny-corporate-email' => self::DENYCORPORATEEMAIL(),
            'deny-realtime-guests' => self::DENYREALTIMEGUESTS(),
            'passkey' => self::PASSKEY(),
            'account-devices' => self::ACCOUNTDEVICES(),
            'ai-data' => self::AIDATA(),
            default => throw new \InvalidArgumentException('Unknown ProjectPolicyId value: ' . $value),
        };
    }
}
