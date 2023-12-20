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
 * @property string                 $title
 * @property string                 $subject
 * @property string                 $message
 * @property NotificationStatus     $status
 * @property NotificationVisibility $visibility
 * @property NotificationType       $type
 * @property int                    $success_count
 * @property int                    $failed_count
 * @property int                    $notifiers_count
 * @property Carbon                 $created_at
 * @property Carbon                 $updated_at
 */
class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     */
    public function toArray($request): array|Arrayable|\JsonSerializable
    {
        return [
            'id'                       => $this->id,
            'title'                    => $this->title,
            'subject'                  => $this->subject,
            'message'                  => $this->message,
            'type'                     => $this->type->name,
            'overall_status'           => $this->status->name,
            'overall_status_in_locale' => $this->status->locale(),
            'visibility'               => $this->visibility->name,
            'visibility_in_locale'     => $this->visibility->locale(),
            'notifiers_count'          => $this->notifiers_count,
            'success_count'            => $this->success_count,
            'failed_count'             => $this->failed_count,
            'create_at_in_jalali'      => verta($this->created_at),
            'updated_at_in_jalali'     => verta($this->updated_at),
        ];
    }
}
