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

namespace App\Core\Notify\Http\Resources\API\V1;

use App\Core\Notify\Entities\NotificationUser;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property NotificationUser $resource
 */
class NotificationUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     */
    public function toArray($request): array|Arrayable|\JsonSerializable
    {
        return [
            'id'                   => $this->resource->id,
            'title'                => $this->resource->notification_title,
            'subject'              => $this->resource->notification_subject,
            'message'              => $this->resource->notification_message,
            'type'                 => $this->resource->notification_type->name,
            'status'               => $this->resource->status->name,
            'status_in_locale'     => $this->resource->status->locale(),
            'visibility'           => $this->resource->notification_visibility->name,
            'visibility_in_locale' => $this->resource->notification_visibility->locale(),
            'send_at_in_jalali'    => $this->when(null !== $this->resource->send_at, function () {
                return verta($this->resource->send_at);
            }),
            'read_at_in_jalali' => $this->when(null !== $this->resource->read_at, function () {
                return verta($this->resource->read_at);
            }),
            'create_at_in_jalali'  => verta($this->resource->created_at),
            'updated_at_in_jalali' => verta($this->resource->updated_at),
        ];
    }
}
