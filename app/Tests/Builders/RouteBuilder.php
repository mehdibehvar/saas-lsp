<?php

namespace App\Tests\Builders;
use Faker\Factory;
use Illuminate\Support\Facades\Route;

class RouteBuilder
{
    private array|string $middleware = [];
    private function __construct(
        private string $module,
        private string $method,
        private string $endpoint,
        private string $side,
        private string $version
    ) {
    }

    public function withSide(string $side): self
    {
        $this->side = $side;
        return $this;
    }

    public function withMiddleware(array|string $middleware): self
    {
        $this->middleware = is_array($middleware) ? $middleware : [$middleware];
        return $this;
    }

    public function withVersion(string $version): self
    {
        $this->version = $version;
        return $this;
    }

    public static function aRoute(): RouteBuilder
    {
        $faker = Factory::create();

        return new RouteBuilder(
            module: $faker->word(),
            method: $faker->randomElement(['GET', 'POST', 'PUT', 'PATCH', 'DELETE']),
            endpoint: $faker->slug(),
            side: 'admin',
            version: 'v3'
        );
    }

    public function build(): array
    {
        $uri = $this->buildUri();
        $name = $this->buildRouteName();

        $route = Route::match(
            [$this->method],
            $uri, fn() => response()->json(['message' => 'OK'])
        )->name($name);

        if (!empty($this->middleware)) $route->middleware($this->middleware);

        return [
            'module' => $this->module,
            'method' => $this->method,
            'uri' => $uri,
            'name' => $name
        ];
    }

    private function buildUri(): string
    {
        return "api/{$this->side}/{$this->version}/{$this->module}/{$this->endpoint}";
    }

    private function buildRouteName(): string
    {
        return "{$this->module}.api.{$this->side}.{$this->version}.{$this->endpoint}";
    }
}
