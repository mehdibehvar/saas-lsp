<?php

namespace App\Core\Notify\Services\NotificationTemplateService;

use App\Core\Notify\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Entities\NotificationTemplate;
use App\Core\Notify\Repositories\NotificationTemplateRepository;

class NotificationTemplateService
{
    public function __construct(
        private readonly NotificationTemplateRepository $notifTemplateRepo
    ) {
    }

    public function createTemplate(BaseNotificationTemplate $template): NotificationTemplate
    {
        return $this->notifTemplateRepo->createIfNotExist([
            'name'       => $template->getName(),
            'identifier' => $template->getIdentifier(),
            'type'       => $template->type(),
        ], [
            'vars' => array_keys($template->getVars()),
        ]);
    }
}
