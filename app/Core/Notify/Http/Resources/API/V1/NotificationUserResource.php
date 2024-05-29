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

use App\Core\Notify\Entities\NotificationRecipient;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;

/**
 * @property NotificationRecipient $resource
 */
class NotificationUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     */
    public function toArray($request): array|Arrayable|JsonSerializable
    {
        return [
            'id'                   => $this->resource->id,
            'status'               => $this->resource->status->name,
            'status_in_locale'     => $this->resource->status->locale(),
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
