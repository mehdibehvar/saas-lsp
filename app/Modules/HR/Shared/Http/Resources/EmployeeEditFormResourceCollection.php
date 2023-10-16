<?php

namespace App\Modules\HR\Shared\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeEditFormResourceCollection extends JsonResource
{
    public function __construct($resource, private $positions, private $teams, private $contractTypes, private $statuses)
    {
        parent::__construct($resource);
    }

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'infos' => $this->infos,
            'full_name' => $this->full_name,
            'mobile' => $this->mobile,
            'gender' => $this->gender,
            'address' => $this->address,
            'competency_items' => $this->competency_items,
            'salary' => $this->salary,
            'contract_type' => $this->contract_type,
            'description' => $this->description,
            'starts_at' => !is_null($this->starts_at) ? Carbon::parse($this->starts_at)->format('Y-m-d') : null,
            'ends_at' => !is_null($this->ends_at) ? Carbon::parse($this->ends_at)->format('Y-m-d') : null,
            'status' => $this->status,
            'supervisor_employee_id' => $this->supervisor_employee_id,
            'team_id' => $this->team_id,
            'position_id' => $this->position_id,
            'other_positions' => $this->other_positions,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user' => $this->user,
            'supervisor' => $this->supervisor,
            'positions' => $this->positions,
            'teams' => $this->teams,
            'contract_types' => $this->contractTypes,
            'statuses' => $this->statuses,
        ];
    }
}
