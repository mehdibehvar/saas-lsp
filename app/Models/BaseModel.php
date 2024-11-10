<?php

namespace App\Models;

use App\Models\Contracts\BaseModelContract;
use App\Models\Traits\CustomRelations;
use Illuminate\Database\Eloquent\Model;

abstract class BaseModel extends Model implements BaseModelContract
{
    use CustomRelations;
    public array $protectedFields = [];

    protected function asJson($value)
    {
        return json_encode(
            $value,
            JSON_PRESERVE_ZERO_FRACTION | JSON_UNESCAPED_UNICODE
        );
    }
}
