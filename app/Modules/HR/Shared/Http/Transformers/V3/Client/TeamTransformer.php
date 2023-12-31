<?php

namespace App\Modules\HR\Shared\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\HR\Shared\Entities\Team;
use App\Modules\HR\Shared\Http\Transformers\V3\Client\EmployeeTransformer;

class TeamTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'manager',
		'employees',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'name_fa',
		'name_en',
		'manger_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'name_fa',
		'name_en',
		'manger_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'name_fa',
		'name_en',
		'manger_id',
	];*/

    public function includeManager(Team $team): Item
    {
        $manager = $team->manager;

        return $this->item($manager, new EmployeeTransformer($this->request), 'manager');
    }
    public function includeEmployees(Team $team): Collection
    {
        $employees = $team->employees;

        return $this->collection($employees, new EmployeeTransformer($this->request), 'employees');
    }

}
