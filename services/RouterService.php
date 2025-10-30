<?php

namespace Services;

use Illuminate\Routing\Router;

abstract class RouterService
{
    public static function init(Router $router): void
    {
        /** */
        $router->middleware('web')
            ->group(base_path('routes/web.php'));

        $router->middleware('web')
            ->prefix('hubspot-app')
            ->name('hubspot-app.')
            ->group(base_path('routes/hubspot-app.php'));
    }
}
