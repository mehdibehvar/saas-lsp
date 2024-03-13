<?php

namespace App\Models;

use App\Models\Relations\JsonHasMany;
use App\Models\Relations\JsonHasOne;
use Closure;
use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    public array $protectedFields = [];

    public function jsonHasOne($related, Closure $baseConstraints): JsonHasOne
    {
        $instance = new $related;
        $query = $instance->newQuery();

        return new JsonHasOne($query, $this, $baseConstraints);
    }

    public function jsonHasMany($related, Closure $baseConstraints): JsonHasMany
    {
        $instance = new $related;
        $query = $instance->newQuery();

        return new JsonHasMany($query, $this, $baseConstraints);
    }
}
