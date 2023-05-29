<?php

namespace App\Modules\Migration\DataMigrator;

use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;
use Illuminate\Console\Command;

class CommentDataMigrator extends Command
{
    protected $signature = 'migrate:comments';

    protected $description = 'Migrate all comment\'s data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating comments data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $progressBarStepDependsOCommentsCount = DB::connection('migration_source_db')->table('lo7l_comments')->count();
        $progressBar->start($progressBarStepDependsOCommentsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Comments data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('lo7l_comments')->orderBy('id')->chunk(100, function ($comments) use ($progressBar) {
            foreach ($comments as $comment) {
                $commentMeta = DB::connection('migration_source_db')->table('lo7l_commentmeta')->where('comment_id', $comment->comment_ID)->get();

                $comment = $this->mapOldSchemaToNew($comment, $commentMeta);

                $this->persistDataToNewSchema($comment);

                $progressBar->advance();
            }
        });
    }

    public function mapOldSchemaToNew($post, $postMeta): array
    {
        return [

        ];
    }

    public function persistDataToNewSchema($comment): void
    {
        DB::table('comments')->insertOrIgnore($comment);
    }
}
