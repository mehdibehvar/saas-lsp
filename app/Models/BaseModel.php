<?php

namespace App\Models;

use Closure;
use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    public array $protectedFields = [];

    public function custom($related, Closure $baseConstraints)
    {
        $instance = new $related;
        $query = $instance->newQuery();

        return new CustomHasOneRelation($query, $this, $baseConstraints);
    }
}
