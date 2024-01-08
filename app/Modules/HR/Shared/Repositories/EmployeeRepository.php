<?php

namespace App\Modules\HR\Shared\Repositories;

use App\Modules\HR\Shared\Entities\Employee;
use App\Repositories\BaseRepository;

class EmployeeRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'full_name' => 'like',
		'salary' => '=',
		'contract_type' => 'in',
		'status' => 'in',
		'position_id' => '=',
		'user_id' => '=',
	];

    public function model()
    {
        return Employee::class;
    }
}
