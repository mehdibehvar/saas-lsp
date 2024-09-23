<?php

namespace App\Modules\Support\Command;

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
        $topicsCount = Topic::query()
            ->selectRaw('count(support_topics.id) as topics_count')
            ->join('lms_product_items', 'lms_product_items.id', '=', 'support_topics.entity_id')
            ->join('lms_products', 'lms_products.id', '=', 'lms_product_items.product_id')
            ->where('support_topics.entity_type', 'lms_product_items')
            ->whereNull('support_topics.community_id')
            ->whereNotNull('lms_products.community_id')
            ->first()
            ?->topics_count ?? 0;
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
            ->selectRaw('support_topics.id as support_topics_id, lms_products.community_id')
            ->join('lms_product_items', 'lms_product_items.id', '=', 'support_topics.entity_id')
            ->join('lms_products', 'lms_products.id', '=', 'lms_product_items.product_id')
            ->where('support_topics.entity_type', 'lms_product_items')
            ->whereNull('support_topics.community_id')
            ->whereNotNull('lms_products.community_id')
            ->chunk(100, function ($topics) use ($progressBar) {
                foreach ($topics as $topic) {
                    Topic::query()->where('id', $topic->support_topics_id)->update([
                        'community_id' => $topic->community_id,
                    ]);

                    $progressBar->advance();
                }
            })
        ;
    }
}
