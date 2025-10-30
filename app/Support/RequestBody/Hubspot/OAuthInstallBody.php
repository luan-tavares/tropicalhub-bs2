<?php

namespace App\Support\RequestBody\Hubspot;

abstract class OAuthInstallBody
{
    public static function get(string $code): array
    {
        return [
            'grant_type'    => 'authorization_code',
            'client_id'     => config('_hubspot.app.client-id'),
            'client_secret' => config('_hubspot.app.client-secret'),
            'redirect_uri'  => route('hubspot-app.install'),
            'code'          => $code,
        ];
    }
}
