<?php

namespace App\Models;

use App\Models\Relations\CustomHasMany;
use App\Models\Relations\CustomHasOne;
use Closure;
use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    public array $protectedFields = [];

    public function customHasOne($related, Closure $baseConstraints): CustomHasOne
    {
        $instance = new $related;
        $query = $instance->newQuery();

        return new CustomHasOne($query, $this, $baseConstraints);
    }

    public function customHasMany($related, Closure $baseConstraints): CustomHasMany
    {
        $instance = new $related;
        $query = $instance->newQuery();

        return new CustomHasMany($query, $this, $baseConstraints);
    }
}
