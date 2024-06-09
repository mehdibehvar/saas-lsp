<?php
declare (strict_types = 1);

namespace App\Core\User\Services\Auth\Types;

use Illuminate\Support\Collection;

class AuthFieldCollection extends Collection
{
    public function offsetSet($key, $value): void
    {
        if (!$value instanceof AuthField) {
            throw new \InvalidArgumentException('Value must be an instance of AuthField');
        }
        parent::offsetSet($key, $value);
    }

    public function offsetGet($key): ?AuthField
    {
        return parent::offsetGet($key);
    }

    public function put($key, $value): self
    {
        if (!$value instanceof AuthField) {
            throw new \InvalidArgumentException('Value must be an instance of AuthField');
        }
        parent::put($key, $value);
        return $this;
    }
}
