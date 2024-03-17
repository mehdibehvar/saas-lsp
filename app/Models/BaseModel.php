<?php

namespace App\Models;

use App\Models\Relations\CustomHasOne;
use Illuminate\Database\Eloquent\Model;
use Closure;

class BaseModel extends Model
{
    public array $protectedFields = [];

    public function customHasOne($related, Closure $baseConstraints): CustomHasOne
    {
        $instance = new $related;
        $query = $instance->newQuery();

        return new CustomHasOne($query, $this, $baseConstraints);
    }
}
