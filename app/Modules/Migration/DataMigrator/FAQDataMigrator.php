<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\SuperType\Entities\SuperType;
use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\Post;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\OKB\Entities\OKBTopic;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class FAQDataMigrator extends Command
{
    protected $signature = 'migrate:faqs';

    protected $description = 'Migrate all faqs\' data from old schema to the new one';

    public function handle()
    {
        $this->info("Started migrating faqs data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $faqsCount = DB::connection('migration_source_db')->table('lo7l_faqs')->count();
        $progressBar->start($faqsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Faqs data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('lo7l_faqs')->orderBy('id')->chunk(100, function ($faqs) use ($progressBar) {
            foreach ($faqs as $faq) {
                $okbTopic = $this->mapOldSchemaToNewOKBTopic($faq);

                $this->persistDataToNewSchema($okbTopic);

                $progressBar->advance();
            }
        });
    }

    public function mapOldSchemaToNewOKBTopic($faq): array
    {
        $meta = [];
        if (!empty($faq->answer_media)) {
            $meta['voice']['url'] = $faq->answer_media;
            $meta['voice']['user_id'] = $faq->answer_owner;
        }

        return [
            'super_type_id' => $this->getFAQSuperTypeId(),
            'creator_id' => $faq->created_by,
            'title' => $faq->question,
            'content' => $faq->answer,
            'is_public' => 1,
            'views' => $faq->views,
            'likes' => 0,
            'meta' => json_encode($meta),
            'entity_type' => $this->mapOldPostTypeToEntityType($faq->pagetype),
            'entity_id' => $this->mapPageIdToEntityId($faq->pagetype, $faq->pageid),
            'deleted_at' => $faq->deleted_at,
            'created_at' => $faq->created_at,
            'updated_at' => $faq->updated_at,
        ];
    }

    public function persistDataToNewSchema($okbTopic): void
    {
        try {
            DB::table('okb_topics')->insertOrIgnore($okbTopic);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    private function getFAQSuperTypeId()
    {
        $okbSuperType = SuperType::query()
            ->where('entity_type', (new OKBTopic())->getMorphClass())
            ->where('name_en', 'faq')
            ->first();
        if (!is_null($okbSuperType)) {
            return $okbSuperType->id;
        }

        $okbSuperType = SuperType::create([
            'creator_id' => User::findByEmail('god@loghman.solutions')?->id ?? 5510,
            'entity_type' => (new OKBTopic())->getMorphClass(),
            'name_en' => 'faq',
            'name_fa' => 'سوالات متداول',
            'description' => 'سوالات متداول',
            'payload' => json_encode(['icon' => null, 'color' => '#0a78cd']),
        ]);

        return $okbSuperType->id;
    }


    private function mapOldPostTypeToEntityType($postType)
    {
        return match ($postType) {
            'post' => (new Post())->getMorphClass(),
            'course' => (new Product())->getMorphClass(),
            default => null,
        };
    }

    private function mapPageIdToEntityId($postType, $pageId)
    {
        if (in_array($postType, ['post', 'course'])) {
            return $pageId;
        }

        return null;
    }
}
