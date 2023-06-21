<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\User\Entities\User;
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
                $tkbReply = $this->mapOldSchemaToNewOKBReply($faq);

                $this->persistDataToNewSchema($okbTopic, $tkbReply);

                $progressBar->advance();
            }
        });
    }

    public function mapOldSchemaToNewOKBTopic($faq): array
    {
        return [
//            'super_type_id' => null,
            'creator_id' => $faq->created_by,
            'title' => $faq->question,
            'content' => $faq->question,
            'is_public' => 1,
            'views' => $faq->views,
            'likes' => 0,
            'deleted_at' => $faq->deleted_at,
        ];
    }

    public function mapOldSchemaToNewOKBReply($faq, $okbTopicId): array
    {
        return [

        ];
    }

    public function persistDataToNewSchema($okbTopic, $tkbReply): void
    {
        try {
            DB::table('okb_topic')->insertOrIgnore($okbTopic);
            DB::table('okb_reply')->insertOrIgnore($tkbReply);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }


}
