<?php

namespace App\Modules\CMS\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\Channels\KavenegarChannel;
use App\Core\ShortLink\Entities\ShortLink;
use App\Modules\CMS\Notifications\SendFileShortLinkNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendDownloadHookFile implements ShouldQueue
{
    public function __construct()
    {
    }

    public function handle(BusinessEvent $event): void
    {
        $hookDownload = $event->hookDownload;
        $hook = $event->hook;
        $fileShortLink = ShortLink::query()
            ->where('url', $hook->download_short_url)
            ->where('entity_type', 'cms_hooks')
            ->where('entity_id', $hook->id)
            ->first()
            ->short_url;

        if($hookDownload->mobile && $hookDownload->email){
            Notification::route(KavenegarChannel::class, $hookDownload->mobile)
                ->notify(new SendFileShortLinkNotification(KavenegarChannel::class, $hookDownload->mobile, $fileShortLink));
        }

        if($hookDownload->mobile){
            Notification::route(KavenegarChannel::class, $hookDownload->mobile)
                ->notify(new SendFileShortLinkNotification(KavenegarChannel::class, $hookDownload->mobile, $fileShortLink));
        }

        if($hookDownload->email){
            Notification::route('mail', $hookDownload->mobile)
                ->notify(new SendFileShortLinkNotification(KavenegarChannel::class, $hookDownload->email, $fileShortLink));
        }
    }
}
