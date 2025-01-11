<?php

namespace App\Core\BPMS\Http\Resources;

use App\Core\BPMS\Entities\Task;
use App\Http\Resources\BaseResourceTransformer;

/**
 * @property-read Task $resource
 */
class TaskFormTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id' => $this->resource->id,
            'user_id' => $this->resource->user_id,
            'username' => $this->resource->username,
            'mobile' => $this->resource->mobile,
            'email' => $this->resource->email,
            'entity_type' => $this->resource->entity_type,
            'entity_id' => $this->resource->entity_id,
            'merged_entity_type_entity_id' => $this->resource->entity_type . '-' . $this->resource->entity_id,
            'entity_title' => $this->resource->entity_title,
            'owner_id' => $this->resource->owner_id,
            'owner_display_name' => $this->resource->owner?->display_name,
            'normalized_description' => !empty($this->resource->description) ?
                str_replace(PHP_EOL, '<br />', $this->resource->description) : '',
            'description_for_textarea' => !empty($this->resource->description) ?
                str_replace(['<br>', '<br />', '<br/>'], PHP_EOL, $this->resource->description) : '',
            'state_id' => $this->resource->state_id,
            'next_followup_date' => $this->resource->next_followup_date?->format('Y-m-d H:i:s') ??
                now()->addHour()->format('Y-m-d H:i:s'),
            'source_id' => $this->resource->source_id,
            'source_title' => $this->resource->source?->title ?? null,
        ];
    }
}
