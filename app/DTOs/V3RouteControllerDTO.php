<?php

declare(strict_types=1);

namespace App\DTOs;

use Closure;

class V3RouteControllerDTO
{
    public function __construct(
        private readonly string $controller,
        private readonly string $controllerMethod,
        private readonly ?Closure $controllerMethodArgs = null,
        private readonly ?Closure $v3Params = null,
    ) {
    }

    public function getController(): string
    {
        return $this->controller;
    }

    public function getControllerMethod(): string
    {
        return $this->controllerMethod;
    }

    public function getControllerMethodArgs(): ?Closure
    {
        return $this->controllerMethodArgs;
    }

    public function getV3Params(): ?Closure
    {
        return $this->v3Params;
    }

    /**
     * Returns key used to map controller's response in result array
     */
    public function getResponseKey(): string
    {
        $formattedControllerName = str_replace(
            ['Controller', 'API', 'Api'],
            '',
            class_basename($this->controller)
        );

        $capitalizedMethodName = ucfirst($this->controllerMethod);

        return "{$formattedControllerName}{$capitalizedMethodName}Data";
    }
}
