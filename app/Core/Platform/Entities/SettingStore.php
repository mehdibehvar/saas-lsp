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
        $value = $this->settings->get($key);
        if (null !== $value) {
            return $value;
        }

        /** @var Setting $valueObject */
        $valueObject = Setting::query()
            ->where('key', $key)
            ->first();
        if(null === $valueObject || null === $valueObject->value) {
            return $default;
        }
        $this->offsetSet($key, $valueObject->value);

        return $valueObject->value;
    }

    public function set($settings = [])
    {
        foreach ($settings as $key => $value) {
            $this->settings->put($key, $value);
        }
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
