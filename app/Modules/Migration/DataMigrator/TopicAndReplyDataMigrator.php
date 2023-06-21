<?php

namespace App\Modules\Migration\DataMigrator;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\Support\Entities\Community;
use App\Modules\Support\Enums\TopicSection;
use App\Modules\Support\Enums\TopicStatus;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class TopicAndReplyDataMigrator extends Command
{
    protected $signature = 'migrate:topics-and-replies';

    protected $description = 'Migrate all topics and replies data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating topics and replies data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $topicsCount = DB::connection('migration_source_db')->table('topics')->count();
        $repliesCount = DB::connection('migration_source_db')->table('replies')->count();
        $progressBar->start($topicsCount + $repliesCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Topics and replies data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        $this->createCommunities();

        DB::connection('migration_source_db')->table('topics')->orderBy('id')->chunk(100, function ($topics) use ($progressBar) {
            foreach ($topics as $topic) {
                $topic = $this->mapOldTopicSchemaToNew($topic);

                $this->persistTopicDataToNewSchema($topic);

                $progressBar->advance();
            }
        });

        DB::connection('migration_source_db')->table('replies')->orderBy('id')->chunk(100, function ($replies) use ($progressBar) {
            foreach ($replies as $reply) {
                $reply = $this->mapOldRepliesSchemaToNew($reply);

                $this->persistRepliesDataToNewSchema($reply);

                $progressBar->advance();
            }
        });
    }

    public function mapOldTopicSchemaToNew($topic): array
    {
        //TODO: Are votes likes? - hide_in_community
        return [
            'id' => $topic->id,
            'creator_id' => $topic->creator_id,
            'community_id' => Community::where('slug', Product::find($topic->product_id)->slug)->first()?->id,
            'section' => TopicSection::TICKETING->value,
            'title' => $topic->title,
            'content' => $topic->content,
            'entity_type' => ProductItem::class,
            'entity_id' => $topic->product_item_id,
            'status' => $this->convertTopicStatus($topic->status),
            'second' => $topic->second,
            'views' => $topic->views,
            'likes' => 0,
            'likes_log' => null,
            'reply_count' => $topic->reply_count,
            'is_anonymous' => $topic->is_anonymous,
            'closed_at' => $topic->closed_at,
            'closed_by' => $topic->closed_by,
            'resolved_at' => $topic->resolved_at,
            'resolved_by' => $topic->resolved_by,
            'first_replied_at' => $topic->first_replied_at,
            'first_replied_by' => $topic->first_replied_by,
            'last_replied_at' => $topic->last_replied_at,
            'last_replied_by' => $topic->last_replied_by,
            'creator_last_seen_at' => $topic->creator_last_seen_at,
            'deleted_by' => $topic->deleted_by,
            'deleted_at' => $topic->deleted_at,
            'created_at' => $topic->opened_at,
            'updated_at' => $topic->updated_at,
        ];
    }

    public function mapOldRepliesSchemaToNew($reply): array
    {
        return [
            'id' => $reply->id,
            'replier_id' => $reply->replier_id,
            'topic_id' => $reply->topic_id,
            'content' => $reply->content,
            'is_verified' => $reply->is_verified,
            'likes' => 0,
            'likes_log' => null,
            'deleted_at' => $reply->deleted_at,
            'created_at' => $reply->replied_at,
            'updated_at' => $reply->updated_at,
        ];
    }

    public function persistTopicDataToNewSchema($topic): void
    {
        try {
            DB::table('support_topics')->insertOrIgnore($topic);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    public function persistRepliesDataToNewSchema($reply): void
    {
        try {
            DB::table('support_replies')->insertOrIgnore($reply);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    public function createCommunities(): void
    {
        $products = Product::all();
        foreach ($products as $product) {
            Community::query()->firstOrCreate([
                'slug' => strtolower($product->slug),
            ], [
                'name_en' => str_replace('-', ' ', $product->slug),
                'name_fa' => $product->title,
                'is_active' => 1,
            ]);
        }
    }

    private function convertTopicStatus($status)
    {
        return match ($status) {
            1 => TopicStatus::OPENED->value,
            2 => TopicStatus::OWNER_REPLIED->value,
            3 => TopicStatus::OTHERS_REPLIED->value,
            4 => TopicStatus::CLOSED->value,
            5 => TopicStatus::RESOLVED->value,
        };
    }
}
