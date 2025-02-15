<?php

namespace App\Tests\Feature\Api\AccessControl;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\APITestBase;
use Illuminate\Routing\Route as RoutingRoute;

class BaseAccessVerifierTest extends APITestBase
{

    protected function collectV3Endpoints(): Collection
    {
        return collect(Route::getRoutes()->getRoutes())
            ->filter(fn($route) => $route->getName())
            ->filter(fn($route) => Str::containsAll($route->getName(), ['.api.', '.v3.']))
            ->filter(fn($route) => !in_array($route->getName(), $this->getBlacklistedRouteNames()));
    }

    protected function collectAdminGetRoute(): ?RoutingRoute
    {
        $routes = $this->collectV3Endpoints()
            ->filter(fn($route) => $route->methods()[0] === 'GET')
            ->filter(fn($route) => Str::containsAll($route->getName(), ['.admin.', 'index']));

        return $routes->isEmpty() ? null : $routes->random();
    }

    protected function collectClientGetRoute(): ?RoutingRoute
    {
        $routes = $this->collectV3Endpoints()
            ->filter(fn($route) => $route->methods()[0] === 'GET')
            ->filter(fn($route) => Str::containsAll($route->getName(), ['.client.', 'index']));

        return $routes->isEmpty() ? null : $routes->random();
    }

    protected function getBlacklistedRouteNames(): array
    {
        // TODO: Fix issues and remove routes from blacklist
        return [
            "cms.api.admin.v3.hook-download.index",
            "core.media.api.admin.v3.media.index",
            "core.notify.api.admin.v3.notification-user.index",
            "core.notify.api.admin.v3.notification-message.index",
            "core.notify.api.admin.v3.predefined-message.index",

            "core.media.api.client.v3.media.index",
            "core.notify.api.client.v3.notification-user.index",
            "core.notify.api.client.v3.notification-message.index",
            "core.user.api.client.v3.user-request.index",
            "core.quiz.api.client.v3.answersheet.index",
            "core.quiz.api.client.v3.answer.index",
            "lms.product.api.client.v3.product-item.index",
            "lms.qc.api.client.v3.review.index"
        ];
    }
}
