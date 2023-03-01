<?php

namespace App\Services\Router;

use App\Http\Controllers\ErrorController;
use FastRoute;
use App\Core\Container;
use App\Core\Request;
use App\Contract\Service;

class Router implements Service
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function init()
    {
        $uri = '/';
        $http_method = $this->request->getMethod();

        if ($r = $this->request->query->get(\config('router.query_param'))) {
            $this->request->query->remove(\config('router.query_param'));
            $uri = rawurldecode($r);
        }

        $routes = require \config('router.route_file');

        $dispatcher = FastRoute\simpleDispatcher(function (FastRoute\RouteCollector $r) use ($routes) {
            if ($routes && ! empty($routes)) {
                foreach ($routes as $params) {
                    $r->addRoute($params['route'][0], $params['route'][1], $params['route'][2]);
                }
            }
        });

        $routeInfo = $dispatcher->dispatch($http_method, $uri);

        switch ($routeInfo[0]) {
            case FastRoute\Dispatcher::FOUND:
                $handler = $routeInfo[1];
                $params = $routeInfo[2];

                break;
            case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
                $handler = [ErrorController::class, 'methodNotAllowed'];
                $params = [];

                break;
            default:
                $handler = [ErrorController::class, 'notFound'];
                $params = [];
                break;
        }

        app()->call($handler, $params);
    }
}
