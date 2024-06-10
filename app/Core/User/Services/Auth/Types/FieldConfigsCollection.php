<?php
declare (strict_types = 1);

namespace App\Core\User\Services\Auth\Types;

use Illuminate\Support\Collection;

use function Sentry\trace;

class FieldConfigsCollection extends Collection
{
    public function offsetSet($key, $value): void
    {
        if (!$value instanceof AuthFieldConfig) {
            throw new \InvalidArgumentException('Value must be an instance of AuthFieldConfig, but '.gettype($value));
        }
        parent::offsetSet($key, $value);
    }

    public function offsetGet($key): ?AuthFieldConfig
    {
        return parent::offsetGet($key);
    }

    public function put($key, $value): self
    {
        if (!$value instanceof AuthFieldConfig) {
            throw new \InvalidArgumentException('Value must be an instance of AuthFieldConfig, but '.gettype($value));
        }
        parent::put($key, $value);
        return $this;
    }
}
