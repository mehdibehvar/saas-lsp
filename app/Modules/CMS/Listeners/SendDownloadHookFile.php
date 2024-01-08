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
use App\Core\Notify\Channels\KavenegarChannel;
use App\Core\Platform\Entities\Setting;
use App\Core\ShortLink\Entities\ShortLink;
use App\Modules\CMS\Entities\HookDownload;
use App\Modules\CMS\Notifications\SendFileShortLinkNotification;
use App\Modules\CMS\Utilities\HookFileHashMaker;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendDownloadHookFile implements ShouldQueue
{
    public function __construct()
    {
    }

    public function handle(BusinessEvent $event): void
    {
        $hookDownload  = $event->hookDownload;

        $panelUrl = Setting::query()->where('key', 'panel_url')->first()->value;

        $route = route('cms.hook.download', $hookDownload->id);
        $hash = HookFileHashMaker::make($hookDownload, $panelUrl);
        $fullUrl = sprintf("%s?h=%s", $route, $hash);

        $this->sendNotification($hookDownload, $fullUrl);
    }

    private function sendNotification(HookDownload $hookDownload, string $fileShortLink): bool
    {
        return (($hookDownload->mobile && $hookDownload->email) || $hookDownload->mobile)
            ? $this->sendSMSNotification($hookDownload, $fileShortLink)
            : $this->sendEmailNotification($hookDownload, $fileShortLink);
    }

    private function sendEmailNotification(HookDownload $hookDownload, string $fileShortLink): bool
    {
        Notification::route('mail', $hookDownload->email)
            ->notify(new SendFileShortLinkNotification('mail', $hookDownload->email, $fileShortLink))
        ;

        return true;
    }

    private function sendSMSNotification(HookDownload $hookDownload, string $fileShortLink): bool
    {
        Notification::route(KavenegarChannel::class, $hookDownload->mobile)
            ->notify(new SendFileShortLinkNotification(KavenegarChannel::class, $hookDownload->mobile, $fileShortLink))
        ;

        return true;
    }
}
