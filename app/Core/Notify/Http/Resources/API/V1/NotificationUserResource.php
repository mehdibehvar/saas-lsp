<?php

namespace App\Core\Notify\Http\Resources\API\V1;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Enums\NotificationVisibility;

/**
 * @property int                        $id
 * @property string                     $notification_title
 * @property string                     $notification_subject
 * @property string                     $notification_message
 * @property NotificationStatus         $status
 * @property NotificationVisibility     $notification_visibility
 * @property NotificationType           $notification_type
 * @property null|Carbon                $send_at
 * @property null|Carbon                $read_at
 * @property Carbon                     $created_at
 * @property Carbon                     $updated_at
 */
class NotificationUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     */
    public function toArray($request): array|\JsonSerializable|Arrayable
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
