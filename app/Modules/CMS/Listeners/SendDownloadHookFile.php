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
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Modules\CMS\Entities\HookDownload;
use App\Modules\CMS\Notifications\SendFileShortLinkNotification;
use App\Modules\CMS\Services\HookFileHashMakerService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendDownloadHookFile implements ShouldQueue
{
    private HookFileHashMakerService $hookFileHashMakerService;

    public function __construct(
        private readonly LinkShortener $shortener
    )
    {
        $this->hookFileHashMakerService = new HookFileHashMakerService();
    }

    public function handle(BusinessEvent $event): void
    {
        $hookDownload  = $event->hookDownload;

        $shortLink = $this->createShortLink($hookDownload, $event->hashFileRoute)->short_url;

        $this->sendNotification($hookDownload, $shortLink);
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

    private function createShortLink(HookDownload $hookDownload, $url): ShortLink
    {
        $defaultDomain   = DomainUtility::getDefault();

        $data = (new LinkData($url))
            ->setEntityType('cms_hook_downloads')
            ->setEntityId($hookDownload->getKey())
            ->setDomainId($defaultDomain?->id)
        ;

        return $this->shortener->createAndSkipDuplicateSlug($data);
    }
}
