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

namespace App\Modules\CMS\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Modules\CMS\Entities\HookDownload;
use App\Modules\CMS\Notifications\SendFileShortLinkNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;
use Kavenegar\Laravel\Facade as Kavenegar;

class SendDownloadHookFile implements ShouldQueue
{
    private string $kavenegarSender;
    public function __construct()
    {
        $this->kavenegarSender = config('kavenegar.general_sender_number');
    }

    public function handle(BusinessEvent $event): void
    {
        $hookDownload  = $event->hookDownload;

        $this->sendNotification($hookDownload, $event->hashFileRoute);
    }

    private function sendNotification(HookDownload $hookDownload, string $fileShortLink): bool
    {
        if(($hookDownload->mobile && $hookDownload->email)){
            $this->sendSMSNotification($hookDownload, $fileShortLink);
            $this->sendEmailNotification($hookDownload, $fileShortLink);

            return true;
        }

        return $hookDownload->mobile
            ? $this->sendSMSNotification($hookDownload, $fileShortLink)
            : $this->sendEmailNotification($hookDownload, $fileShortLink);
    }

    private function sendEmailNotification(HookDownload $hookDownload, string $fileShortLink): bool
    {
        Notification::route('mail', $hookDownload->email)
            ->notify(new SendFileShortLinkNotification('mail', $hookDownload, $fileShortLink))
        ;

        return true;
    }

    private function sendSMSNotification(HookDownload $hookDownload, string $fileShortLink): bool
    {
        //TODO: Replace Kavenegar with notification service
        Kavenegar::send(
            $this->kavenegarSender,
            $hookDownload->mobile,
            sprintf("%s عزیز برای دانلود‌ %s از لینک زیر استفاده کنید:\n %s", ($hookDownload->name ?? 'دوست'), $hookDownload->hook->title_fa,$fileShortLink)
        );

        return true;
    }
}
