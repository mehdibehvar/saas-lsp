<?php

namespace App\Modules\Support\Command;

use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicSection;
use App\Modules\Support\Enums\TopicStatus;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Symfony\Component\Console\Command\Command as SymfonyCommand;

class CloseOldTopicsCommand extends Command
{
    protected $signature = 'support:close-old-topic';

    protected $description = 'Close old topics';

    public const DAYS_TO_CHECK = 5;

    public function handle(): int
    {
        $topics = Topic::query()
            ->where('section', TopicSection::TICKETING)
            ->where('status', TopicStatus::OTHERS_REPLIED)
            ->where(
                'last_replied_at',
                '<',
                Carbon::now()
                    ->subDays(self::DAYS_TO_CHECK)
                    ->toDateTimeString()
            )
            ->get()
        ;

        if ($topics->isEmpty()) {
            $this->output->writeln('<info>No topics found.</info>');

            return SymfonyCommand::SUCCESS;
        }

        $totalCount = $topics->count();
        $this->withProgressBar($topics, function (Topic $topic) {
            $topic->close()->save();
        });

        // TODO: send notification.

        $this->output->newLine();
        $this->output->writeln("<info>{$totalCount} topics have been updated.</info>");

        return SymfonyCommand::SUCCESS;
    }
}
