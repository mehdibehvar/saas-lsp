<?php

namespace App\Core\Notify\Utilities;

use App\Core\Notify\DTOs\NotificationData;
use League\Csv\Exception;

class NotificationRecipientManager
{
    private NotificationData $notificationData;

    public function __construct(NotificationData $notificationData)
    {
        $this->notificationData = $notificationData;
    }

    /**
     * @throws Exception
     */
    public function filterRecipients(callable $callback): array
    {
        $filteredRecipients = [];
        foreach ($this->notificationData->getRecipients() as $recipient) {
            try {
                if ($callback($recipient)) {
                    $filteredRecipients[] = $recipient;
                }
            } catch (\Exception $e) {
                throw new Exception("error on recipient filter =>" . $e->getMessage());
            }
        }
        return $filteredRecipients;
    }

    public function updateRecipients(array $filteredRecipients): NotificationData
    {
        return new NotificationData(
            $this->notificationData->getContent(),
            $filteredRecipients,
            $this->notificationData->getType()
        );
    }
}
