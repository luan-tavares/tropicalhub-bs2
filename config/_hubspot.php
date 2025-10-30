<?php

return [
    "token" => env("HUBSPOT_OAUTH", null),
    "portal" => env("HUBSPOT_PORTAL_ID", null),
    "app" => [
        "client-id" => env("HUBSPOT_APP_CLIENT_ID", null),
        "client-secret" => env("HUBSPOT_APP_CLIENT_SECRET", null)
    ]
];
