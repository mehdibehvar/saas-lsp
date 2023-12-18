### How to send notification using this module
Pay attention to the code below
```php
use App\Core\Notify\DTOs\NotificationDto;
use App\Core\Notify\Services\NotificationService\NotificationService;
use App\Core\Notify\Enums\NotificationType;

$notificationDto = (new NotificationDto($templateNotification))
    ->setTitle('The title of your notification')
    ->setSubject('The subject of your notification')
    ->setType(NotificationType::INAPP->name)
    ->setUsers([$user->id]);

resolve(NotificationService::class)
    ->createNotification($notificationDto);
```
### Notes
- به همین راحتی می تونید اطلاعیه های خودتون رو ارسال کنید فقط دقت داشته باشید که برای هر channel باید این فرآیند رو تکرار کنید.
- فرق بین title و subject رو من این جور فهمیدم که title یه عنوان برای خود اطلاعیه است که تو سیستم برای متمایز کردن اطلاعیه ها استفاده میشه اما subject عنوانی هست که برای نمایش به کاربر استفاده میشه


