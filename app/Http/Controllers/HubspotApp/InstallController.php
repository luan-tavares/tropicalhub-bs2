<?php

namespace App\Http\Controllers\HubspotApp;

use App\Http\Controllers\Controller;
use App\Models\RefreshTokenModel;
use App\Support\RequestBody\Hubspot\OAuthInstallBody;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Services\Hubspot\OAuthHubspot;

class InstallController extends Controller
{
    public function __invoke(Request $request)
    {
        if (!$request->code) {
            return response()->json(['error' => 'Code missing']);
        }

        $request = OAuthInstallBody::get($request->code);

        $hubspotResource = OAuthHubspot::createOrRefresh($request);

        if ($hubspotResource->error()) {
            dump($hubspotResource->toJson());

            return;
        }

        $accessToken = $hubspotResource->access_token;

        $hubspotTokenInfo = OAuthHubspot::getAccessToken($accessToken);

        if ($hubspotTokenInfo->error()) {
            dump($hubspotTokenInfo->toJson());

            return;
        }

        $portal = $hubspotTokenInfo->hub_id;

        $model = RefreshTokenModel::where('hubspot_portal_id', $portal)->firstOrNew();


        $model->hubspot_portal_id = $portal;
        $model->domain = $hubspotTokenInfo->hub_domain;
        $model->refresh_token = $hubspotResource->refresh_token;

        $model->save();

        $disk = Storage::disk('s3');
        $path = "tokens/{$portal}";

        $disk->put($path, $accessToken);

        return redirect("https://app.hubspot.com/integrations-settings/{$portal}/installed");
    }
}
