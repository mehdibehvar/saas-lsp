<?php

if (! function_exists('dump')) {
    function dump($data)
    {
        var_dump($data);
    }
}

if (! function_exists('dd')) {
    function dd($data)
    {
        dump($data);
        die();
    }
}

if (! function_exists('app')) {
    function app($abstract = null)
    {
        if (is_null($abstract)) {
            return \App\Core\Container::getInstance();
        }

        return \App\Core\Container::getInstance()->get($abstract);
    }
}

if (! function_exists('config')) {
    function config($key = null, $default = null)
    {
        $config = app(\App\Core\Config::class);

        if (is_array($key)) {
            foreach ($key as $name => $value) {
                $config->set($name, $value);
            }

            return;
        }

        return $config->get($key, $default);
    }
}

if (! function_exists('response')) {
    function response(): \App\Core\Response
    {
        return app(\App\Core\Response::class);
    }
}

if (! function_exists('request')) {
    function request(): \App\Core\Request
    {
        return app(\App\Core\Request::class);
    }
}

if (! function_exists('logger')) {
    function logger(): \App\Services\Logger\MonoLogger
    {
        return app(\App\Services\Logger\MonoLogger::class);
    }
}

if (! function_exists('storage')) {
    function storage(): \App\Services\Storage\Filesystem
    {
        return app(\App\Services\Storage\Filesystem::class);
    }
}
