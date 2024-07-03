<?php

namespace App\Models;

use App\Models\Contracts\BaseModelContract;
use App\Models\Traits\CustomRelations;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

class BaseModel extends Model implements BaseModelContract
{
    use CustomRelations;
    public array $protectedFields = [];

    public function mapMorphClass(string $model): string
    {
        return Relation::getMorphedModel($model);
    }
}
