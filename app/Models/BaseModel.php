<?php

namespace App\Models;

use App\Models\Relations\CustomHasMany;
use App\Models\Relations\CustomHasOne;
use Closure;
use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    public array $protectedFields = [];

    public function customHasOne($related, Closure $baseConstraints, string $localKey = null, string $foreignKey = null): CustomHasOne
    {
        $instance = $this->newRelatedInstance($related);

        $localKey = $localKey ?: $this->getKeyName();

        $foreignKey = $foreignKey ?: $this->getForeignKey();

        return new CustomHasOne($instance->newQuery(), $this, $baseConstraints, $foreignKey, $localKey);
    }

    public function customHasMany($related, Closure $baseConstraints, string $localKey = null, string $foreignKey = null): CustomHasMany
    {
        $instance = $this->newRelatedInstance($related);

        $localKey = $localKey ?: $this->getKeyName();

        $foreignKey = $foreignKey ?: $this->getForeignKey();

        return new CustomHasMany($instance->newQuery(), $this, $baseConstraints, $foreignKey, $localKey);
    }
}
