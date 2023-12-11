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

        foreach ($topics as $topic) {
            $topic->close()->save();
        }
        // TODO: send email.
    }
}
