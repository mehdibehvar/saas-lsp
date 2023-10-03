<?php

namespace App\Modules\HR\Shared\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PositionResourceCollection extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name_fa' => $this->name_fa,
            'name_en' => $this->name_en,
            'team_ids' => $this->team_ids,
            'competency_model' => $this->competency_model,
            'duties' => $this->duties,
            'parent' => $this->parent,
            'is_hiring' => $this->is_hiring,
            'hidden' => $this->hidden,
            'meta' => $this->meta,
            'roles' => $this->roles,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
