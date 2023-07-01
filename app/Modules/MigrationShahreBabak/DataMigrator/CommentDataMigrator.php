<?php

namespace App\Modules\MigrationShahreBabak\DataMigrator;

use App\Core\Comment\Enums\CommentStatus;
use App\Modules\CMS\Entities\Post;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;
use Illuminate\Console\Command;

class CommentDataMigrator extends Command
{
    protected $signature = 'shahrebabak:migrate:comments';

    protected $description = 'Migrate all comment\'s data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating comments data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $commentsCount = DB::connection('migration_source_db')->table('lo7l_comments')->where('comment_type', '!=', 'item-comment')->count();
        $progressBar->start($commentsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Comments data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('lo7l_comments')->where('comment_type', '!=', 'item-comment')->orderBy('comment_ID')->chunk(100, function ($comments) use ($progressBar) {
            foreach ($comments as $comment) {
                $commentMeta = DB::connection('migration_source_db')->table('lo7l_commentmeta')->where('comment_id', $comment->comment_ID)->get();

                $comment = $this->mapOldSchemaToNew($comment, $commentMeta);

                $this->persistDataToNewSchema($comment);

                $progressBar->advance();
            }
        });
    }

    public function mapOldSchemaToNew($comment, $commentMeta): array
    {
        return [
            'id' => $comment->comment_ID,
            'entity_id' => $comment->comment_post_ID,
            'entity_type' => Post::class,
            'author_id' => $comment->user_id,
            'author_email' => $comment->comment_author_email,
            'author_name' => $comment->comment_author,
            'content' => $comment->comment_content,
            'status' => $this->convertWordpressCommentStatus($comment->comment_approved),
            'parent_id' => $comment->comment_parent == 0 ? null : $comment->comment_parent,
            'ip' => $comment->comment_author_IP,
            'created_at' => $comment->comment_date,
        ];
    }

    public function persistDataToNewSchema($comment): void
    {
        try {
            DB::table('core_comments')->insertOrIgnore($comment);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    private function convertWordpressCommentStatus($status): string
    {
        return match ($status) {
            "0" => CommentStatus::Pending->value,
            "1" => CommentStatus::Approved->value,
            "post-trashed", "trash" => CommentStatus::Trash->value,
            "spam" => CommentStatus::Spam->value,
        };
    }
}
