<?php

namespace App\Modules\Support\Console;

use App\Modules\Support\Entities\Topic;
use Illuminate\Console\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class SetCommunityIdForTopicsCommand extends Command
{
    protected $signature = 'topics:set-community';

    protected $description = 'If a topic does not have community it will set its product\'s community for it';

    public function handle()
    {
        $this->info("Started process\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $topicsCount = Topic::query()->whereNull('community_id')->count();
        $progressBar->start($topicsCount);
        $this->info("\n");

        $this->start($progressBar);

        $progressBar->finish();
        $this->info("\n");
        $this->info("Finished\n");
    }

    public function start(&$progressBar)
    {
        Topic::query()
            ->with(['entity.product'])
            ->whereNull('community_id')
            ->where('entity_type', 'lms_product_items')
            ->chunkById(100, function ($topics) use ($progressBar){
                foreach ($topics as $topic) {
                    $communityId = $topic->entity?->product?->community_id;
                    $topic->update([
                        'community_id' => $communityId,
                    ]);

                    $progressBar->advance();
                }
            });
    }
}
