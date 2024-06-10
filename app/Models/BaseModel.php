<?php

namespace App\Models;

use App\Models\Contracts\BaseModelContract;
use App\Models\Traits\CustomRelations;
use Closure;
use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model implements BaseModelContract
{
    use CustomRelations;
    public array $protectedFields = [];
}
