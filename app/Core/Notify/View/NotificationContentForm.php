<?php

namespace App\Core\Notify\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notify\DTOs\NotifyContent;
use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Http\Transformers\EventNotifyConfigTransformer;
use App\Core\Notify\Http\Transformers\NotificationContentTransformer;
use App\Transformers\EnumTransformer;
use Illuminate\View\Component;

class NotificationContentForm extends Component
{
    public function __construct(
        private readonly ?object $notification = null,
        private readonly ?array  $customVariableKeys = null,
        public readonly string $uniqueId = '',
    ) {
    }

    public function render()
    {
        $request = request();
        $customVariableKeys = $this->customVariableKeys;
        $notificationChannels = (new EnumTransformer($request))
            ->transformMany(NotificationChannel::activeChannels())
            ->toArray()
        ;
        $mailThemes = (new EnumTransformer($request))
            ->transformMany(EmailTheme::cases())
            ->toArray()
        ;
        $notification = $this->notification;
        if ($this->notification instanceof Notification) {
            $notification = NotificationContentTransformer::make($request, $this->notification);
        }
        if ($this->notification instanceof EventNotifyConfig) {
            $notification = EventNotifyConfigTransformer::make($request, $this->notification);
        }

        return WebResponse::view(
            'components._notification-content-form',
            compact(
                'notificationChannels',
                'mailThemes',
                'notification',
                'customVariableKeys',
            )
        );
    }
}
