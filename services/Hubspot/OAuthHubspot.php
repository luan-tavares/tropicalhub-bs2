<?php

namespace Services\Hubspot;

use LTL\Hubspot\Concerns\WithRequestException;
use LTL\Hubspot\Resources\V1;

class OAuthHubspot extends V1\OAuthHubspot implements WithRequestException {}
