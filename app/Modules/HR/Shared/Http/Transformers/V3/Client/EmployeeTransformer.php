<?php

namespace App\Modules\HR\Shared\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Http\Transformers\V3\Client\PositionTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\HR\Shared\Http\Transformers\V3\Client\EmployeeTransformer;

class EmployeeTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'position',
		'user',
		'supervisor',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'full_name',
		'salary',
		'contract_type',
		'status',
		'position_id',
		'user_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'full_name',
		'salary',
		'contract_type',
		'status',
		'position_id',
		'user_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'full_name',
		'salary',
		'contract_type',
		'status',
		'position_id',
		'user_id',
	];*/

    public function includePosition(Employee $employee): Item
    {
        $position = $employee->position;

        return $this->item($position, new PositionTransformer($this->request), 'position');
    }
    public function includeUser(Employee $employee): Item
    {
        $user = $employee->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeSupervisor(Employee $employee): Item
    {
        $supervisor = $employee->supervisor;

        return $this->item($supervisor, new EmployeeTransformer($this->request), 'supervisor');
    }

}
