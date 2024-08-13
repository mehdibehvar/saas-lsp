<?php

namespace App\Core\BPMS\Http\Resources\API\V1;

use App\Core\BPMS\Entities\Workflow;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Workflow $resource
 */
class WorkflowResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'name_en' => $this->resource->name_en,
            'name_fa' => $this->resource->name_fa,
            'welcome_message' => $this->resource->welcome_message,
            'variables' => WorkflowVariablesResource::collection($this->resource->variables)
        ];
    }

    public function with($request)
    {
        return [
            'success' => true
        ];
    }
}
