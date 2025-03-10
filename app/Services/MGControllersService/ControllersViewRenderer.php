<?php

namespace App\Services\MGControllersService;

use App\Collections\V3RouteControllerCollection;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Exception;
use Illuminate\View\View;

class ControllersViewRenderer
{
    public function __construct(
        private readonly string $method,
        private readonly string $url,
        private readonly string $viewPath,
        private readonly V3RouteControllerCollection $controllers,
    ) {
    }

    /**
     * @throws Exception
     */
    public function handle(): View
    {
        $result = [];
        $request = request();

        foreach ($this->controllers as $controllerDTO) {
            $controllerExecutor = new ControllerExecutor($request, $controllerDTO, $this->url, $this->method);
            $response = $controllerExecutor->getResponse();
            $result[$controllerExecutor->getResponseKey()] = $response;
        }

        return WebResponse::view($this->viewPath, ['data' => $result]);
    }
}
