<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use LTL\Hubspot\Hubspot;

abstract class OAuthHubspotService
{
    private static array $oAuth = [];

    private static Carbon $lastGetDate;

    public static function put(int $portal, string $accessToken): void
    {
        self::disk()->put("tokens/{$portal}", $accessToken);
    }

    public static function set(int $portal): void
    {
        Hubspot::setGlobalOAuth(self::get($portal));
    }

    public static function setPecege(): void
    {
        $portal = config('_hubspot.portal');
        Hubspot::setGlobalOAuth(self::get($portal));
    }

    public static function get(int $portal): string
    {
        $now = new Carbon;

        if (!array_key_exists($portal, self::$oAuth)) {

            return self::getFromStorage($now, $portal);
        }

        if ($now->diffInMinutes(self::$lastGetDate) > 10) {
            return self::getFromStorage($now, $portal);
        }

        return self::$oAuth[$portal];
    }

    private static function getFromStorage(CarbonInterface $now, int $portal): string|null
    {
        self::$oAuth[$portal] = self::disk()->get("tokens/{$portal}");

        self::$lastGetDate = $now;

        return self::$oAuth[$portal];
    }

    private static function disk(): Filesystem
    {
        return Storage::disk('s3');
    }
}
