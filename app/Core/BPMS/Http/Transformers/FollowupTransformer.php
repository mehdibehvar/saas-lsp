<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Http\Transformers;

use App\Core\BPMS\Entities\Followup;
use App\Core\Media\Enums\MediaDefaultReplacementEnum;
use App\Http\Resources\BaseResourceTransformer;
use Illuminate\Support\Facades\Vite;

/**
 * @property Followup $resource
 */
class FollowupTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'creator_name'            => $this->resource->creator->display_name     ?? config('user.system_name'),
            'creator_avatar'          => $this->resource->creator
                ? get_media_url($this->resource->creator->avatar_image, get_default_media(MediaDefaultReplacementEnum::WORKFLOW_CREATOR_AVATAR))
                : get_default_media(MediaDefaultReplacementEnum::WORKFLOW_CREATOR_AVATAR),
//            'creator_avatar'          => $this->resource->creator->avatar_url       ?? Vite::asset(config('workflow.default_avatar_url')),
            'workflow_name'           => $this->resource->task?->workflow?->name_fa ?? '',
            'task_entity_title'       => $this->resource->task?->entity_title       ?? '',
            'description'             => $this->resource->description,
            'task_changes_log'        => (array) TaskChangeLogTransformer::make(
                $this->request,
                $this->resource->payload
            ),
            'duplicated_request_data' => (array) DuplicatedRequestDataTransformer::make(
                $this->request,
                $this->resource->payload
            ),
            'channel'                 => $this->resource->channel,
            'type'                    => $this->resource->type,
            'payload'                 => $this->resource->payload,
            'success_probability'     => $this->resource->success_probability,
            'current_state'           => $this->resource->currentState,
            'created_at'              => $this->resource->created_at,
            'isEnrollment'            => false,
        ];
    }
}
