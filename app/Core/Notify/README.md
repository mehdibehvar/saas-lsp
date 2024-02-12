### How to send notification using this module
Pay attention to the code below

```php
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Services\Notification\NotificationCreator;

/**
 * @var array<string> $channels 
 * @see \App\Core\Notify\Enums\Channel::class 
 */
$channels = [];
$content = (new NotificationContent($channels, 'The title of your notification'))
    ->setSubject('The subject of your notification')
    ->setMailTheme('The Email theme of your email notification')
    ->setMailContent('Email message')
    ->setSmsContent('SMS message')
    ->setAppContent('INAPP message')
    ->setTelegramContent('Telegram message')
;
/** @var array<int> $userIds */
$userIds = [];
resolve(NotificationCreator::class)
    ->handle(new NotificationData($content, $userIds));
```
