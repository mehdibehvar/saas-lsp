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

use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Enums\NotificationVisibility;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int                    $id
 * @property string                 $notification_title
 * @property string                 $notification_subject
 * @property string                 $notification_message
 * @property NotificationStatus     $status
 * @property NotificationVisibility $notification_visibility
 * @property NotificationType       $notification_type
 * @property null|Carbon            $send_at
 * @property null|Carbon            $read_at
 * @property Carbon                 $created_at
 * @property Carbon                 $updated_at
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
            'id'                   => $this->id,
            'title'                => $this->notification_title,
            'subject'              => $this->notification_subject,
            'message'              => $this->notification_message,
            'type'                 => $this->notification_type->name,
            'status'               => $this->status->name,
            'status_in_locale'     => $this->status->locale(),
            'visibility'           => $this->notification_visibility->name,
            'visibility_in_locale' => $this->notification_visibility->locale(),
            'send_at_in_jalali'    => $this->when(null !== $this->send_at, function () {
                return verta($this->send_at);
            }),
            'read_at_in_jalali' => $this->when(null !== $this->read_at, function () {
                return verta($this->read_at);
            }),
            'create_at_in_jalali'  => verta($this->created_at),
            'updated_at_in_jalali' => verta($this->updated_at),
        ];
    }
}
