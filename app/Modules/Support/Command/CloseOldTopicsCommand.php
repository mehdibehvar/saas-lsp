<?php

namespace App\Modules\Support\Command;

use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicSection;
use App\Modules\Support\Enums\TopicStatus;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class CloseOldTopicsCommand extends Command
{
    protected $signature = 'support:close-old-topic';

    protected $description = 'close old topic';

    public const DAYS_TO_CHECK = 5;

    public static function handle(): void
    {
        $topics = Topic::query()
            ->where('subject', TopicSection::TICKETING)
            ->where('status', TopicStatus::OTHERS_REPLIED)
            ->where('last_replied_at', '<', Carbon::now()->subDays(self::DAYS_TO_CHECK)->toDateTimeString())
            ->get()
        ;

        if ($topics->isEmpty()) {
            return;
        }

        foreach ($topics as $topic) {
            $topic->close()->save();
        }
        // TODO: send email.
    }
}
