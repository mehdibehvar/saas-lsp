<?php

namespace App\Modules\Support\Listeners;

use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Carbon;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicSection;
use App\Modules\Support\Enums\TopicStatus;

class CloseOldTopics
{
    use Dispatchable;

    const DAYS_TO_CHECK = 5;

    public static function handle(): void
    {
        $topics = Topic::query()
            ->where('subject', TopicSection::TICKETING)
            ->where('status', TopicStatus::OTHERS_REPLIED)
            ->where('last_replied_at', '<', Carbon::now()->subDays(self::DAYS_TO_CHECK)->toDateTimeString())
            ->get();

        if ($topics->isEmpty()) {
            return;
        }

        $html = '<ul class="my-2">';
        foreach ($topics as $topic) {
            $topic->close()->save();
            $html .= "<li><a href='$topic->url'>$topic->title</a></li>";
        }
        $html .= "</ul>";
        // TODO: send email.
        // MailService::send( 'avand.loghman+cron@gmail.com', $topics->count() . ' تاپیک بسته شد', 'support.cron-close-topics', ['html'=> $html] );
    }
}
