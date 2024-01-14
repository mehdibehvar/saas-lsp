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
