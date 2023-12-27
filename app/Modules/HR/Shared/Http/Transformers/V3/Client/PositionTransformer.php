<?php

namespace App\Modules\HR\Shared\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Http\Transformers\V3\Client\EmployeeTransformer;

class PositionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'employees',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'name_fa',
		'name_en',
		'is_hiring',
		'hidden',
		'meta',
		'roles',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'name_fa',
		'name_en',
		'is_hiring',
		'hidden',
		'meta',
		'roles',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'name_fa',
		'name_en',
		'is_hiring',
		'hidden',
		'meta',
		'roles',
	];*/

    public function includeEmployees(Position $position): Collection
    {
        $employees = $position->employees;

        return $this->collection($employees, new EmployeeTransformer($this->request), 'employees');
    }

}
