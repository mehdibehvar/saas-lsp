<?php

namespace App\Core\Platform\Entities;

use ArrayAccess;
use Illuminate\Support\Collection;

class SettingStore implements ArrayAccess
{
    public function __construct(private Collection $settings)
    {
    }

    public function all()
    {
        return $this->settings ? $this->settings->all() : [];
    }

    public function get($key, $default = null)
    {
        return $this->settings->get($key) ?? $default;
    }

    public function set($settings = [])
    {
        Setting::setMany($settings);
    }

    public function offsetExists($key): bool
    {
        return $this->settings->has($key);
    }

    public function offsetGet($key): mixed
    {
        return $this->get($key);
    }

    public function offsetSet($key, $value): void
    {
        $this->set([$key => $value]);
    }

    public function offsetUnset($key): void
    {
        $this->settings->forget($key);
    }

    public function __get($key)
    {
        return $this->offsetGet($key);
    }

    public function __set($key, $value)
    {
        $this->offsetSet($key, $value);
    }
}
