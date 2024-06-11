<?php
declare (strict_types = 1);

namespace App\Core\User\Services\Auth\Types;

use Illuminate\Support\Collection;

class AuthPriorityCollection extends Collection
{
    public function offsetSet($key, $value): void
    {
        if (!$value instanceof AuthPriority) {
            throw new \InvalidArgumentException('Value must be an instance of AuthPriority');
        }
        parent::offsetSet($key, $value);
    }

    public function offsetGet($key): ?AuthPriority
    {
        return parent::offsetGet($key);
    }

    public function put($key, $value): self
    {
        if (!$value instanceof AuthPriority) {
            throw new \InvalidArgumentException('Value must be an instance of AuthPriority');
        }
        parent::put($key, $value);
        return $this;
    }
}
