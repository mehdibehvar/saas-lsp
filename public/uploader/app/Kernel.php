<?php

namespace App;

use App\Core\Config;
use App\Core\Request;
use App\Core\Response;
use App\Core\Container;
use Exception;

class Kernel
{
    private $container;

    public function __construct(array $configs)
    {
        $this->registerBaseBindings($configs);

        $this->registerServices();

        $this->registerApp();
    }

    public function sendResponse()
    {
        $this->container->get(Response::class)->send();
    }

    public function resolve($name)
    {
        return $this->container->get($name);
    }

    protected function registerBaseBindings(array $configs)
    {
        $container = Container::getInstance();
        $container->set(Container::class, $container);
        $this->container = $container;

        $config = new Config($configs);
        $container->set(Config::class, $config);

        $container->set(Request::class, Request::createFromGlobals());

        $response = $container->get(Response::class);
        $container->set(Response::class, $response);
    }

    protected function registerServices()
    {
        $config = $this->container->get(Config::class);

        foreach ($config->get('services', []) as $key => $service) {
            $this->container->set($key, $this->container->get($service));
            $this->container->get($key)->init();
        }
    }

    protected function registerApp()
    {
        $this->container->set('app', $this);
    }

    protected function __clone()
    {
    }

    /**
     * @throws \Exception
     */
    public function __wakeup()
    {
        throw new Exception("Cannot unserialize a singleton.");
    }
}