<?php

namespace App\Modules\HR\Shared\Validators;

use App\Core\Access\Entities\Role;
use App\Core\General\Contracts\EntityValidator;
use App\Modules\HR\Shared\Entities\Team;

class AddCareerPositionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'position_id' => 'nullable|exists:hr_positions,id',
            'name_fa' => 'required|string',
            'name_en' => 'required|string',
            'team_ids' => 'nullable|array',
            'parent_id' => 'nullable|exists:hr_positions,id',
            'icon' => 'required|array',
            'color' => 'required|array',
            'min_salary' => 'required|numeric',
            'max_salary' => 'required|numeric',
            'work_hours' => 'required|numeric',
            'is_hiring' => 'nullable|in:on',
            'roles' => 'required|array',
        ];
    }

    public function hasCustomError(): bool
    {
        foreach ($this->requestData['team_ids'] ?? [] as $id) {
            if (!Team::find($id)) {
                $this->setError('تیم انتخاب شده نادرست است');

                return true;
            }
        }

        foreach ($this->requestData['roles'] as $role) {
            if(!Role::find($role)){
                $this->setError('نقش انتخاب شده نادرست است');

                return true;
            }
        }

        return false;
    }
}
