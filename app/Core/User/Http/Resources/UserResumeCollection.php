<?php

declare(strict_types = 1);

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

namespace App\Core\User\Http\Resources;

use App\Core\User\Entities\Resume;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property Resume $resource */
class UserResumeCollection extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                => $this->resource->id,
            'user_id'           => $this->resource->user_id,
            'type'              => $this->resource->type,
            'level'             => $this->resource->level,
            'target'            => $this->resource->target,
            'status'            => $this->resource->status,
            'avatar'            => $this->resource->avatar,
            'banner'            => $this->resource->banner,
            'full_name'         => $this->resource->full_name,
            'position'          => $this->resource->position,
            'description'       => $this->resource->description,
            'short_description' => $this->resource->short_description,
            'experiences'       => $this->resource->experiences,
            'languages'         => $this->resource->languages,
            'education'         => $this->resource->education,
            'skills'            => $this->resource->skills,
            'courses'           => $this->resource->courses,
            'certifications'    => $this->resource->certifications,
            'portfolio'         => $this->resource->portfolio,
            'contact_info'      => $this->resource->contact_info,
            'social_info'       => $this->resource->social_info,
            'created_at'        => $this->resource->created_at,
            'updated_at'        => $this->resource->updated_at,
            'path'              => $this->getResumePath(),
        ];
    }

    private function getResumePath(): string
    {
        return \sprintf('%s/%s', $this->resource->type->value, $this->resource->user->slug);
    }
}
