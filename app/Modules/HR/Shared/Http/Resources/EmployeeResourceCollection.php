<?php

namespace App\Modules\HR\Shared\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResourceCollection extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'infos' => $this->infos,
            'full_name' => $this->full_name,
            'competency_items' => $this->competency_items,
            'salary' => $this->salary,
            'contract_type' => $this->contract_type,
            'description' => $this->description,
            'starts_at' => $this->starts_at,
            'ends_at' => $this->ends_at,
            'status' => $this->status,
            'supervisor_employee_id' => $this->supervisor_employee_id,
            'team_id' => $this->team_id,
            'position_id' => $this->position_id,
            'other_positions' => $this->other_positions,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'position' => new PositionResourceCollection($this->position),
        ];
    }
}
