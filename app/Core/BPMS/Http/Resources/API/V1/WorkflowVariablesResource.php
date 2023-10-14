<?php

namespace App\Core\BPMS\Http\Resources\API\V1;

use App\Core\BPMS\Entities\WorkflowVariable;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property WorkflowVariable $resource
 */
class WorkflowVariablesResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'name_en' => $this->resource->normalizedName(),
            'name_fa' => $this->resource->name_fa,
            'description' => $this->resource->description,
            'type' => $this->resource->type,
            'payload' => $this->resource->payload,
            'display_in_client_form' => $this->resource->display_in_client_form,
        ];
    }

    public function with($request)
    {
        return [
            'success' => true
        ];
    }
}
