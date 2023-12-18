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
 * @property string                     $title
 * @property string                     $subject
 * @property string                     $message
 * @property NotificationStatus         $status
 * @property NotificationVisibility     $visibility
 * @property NotificationType       $type
 * @property int                        $success_count
 * @property int                        $failed_count
 * @property int                        $notifiers_count
 * @property Carbon                     $created_at
 * @property Carbon                     $updated_at
 */
class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     */
    public function toArray($request): array|\JsonSerializable|Arrayable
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
