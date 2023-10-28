<?php

namespace App\Core\Comment\Commands;

use App\Core\Comment\Entities\Comment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class UpdateCommentsStarts extends Command
{
    protected $signature = 'comments:update-star';

    protected $description = 'Update all comment\'s stars';

    public function handle()
    {
        $this->info("Started migrating comments data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $commentsCount = DB::connection('migration_source_db')
            ->table('lo7l_comments')
            ->where('comment_type', '!=', 'item-comment')
            ->count();
        $progressBar->start($commentsCount);
        $this->info("\n");
        $this->updateStars($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("All comments' stars updated");
    }

    public function updateStars(&$progressBar)
    {
        DB::connection('migration_source_db')
            ->table('lo7l_comments')
            ->where('comment_type', '!=', 'item-comment')
            ->orderBy('comment_ID')
            ->chunk(100, function ($comments) use ($progressBar) {
                foreach ($comments as $comment) {
                    $this->updateCommentStar($comment);

                    $progressBar->advance();
                }
            });
    }

    public function updateCommentStar($comment)
    {
        $commentStar = (int)DB::connection('migration_source_db')
            ->table('lo7l_commentmeta')
            ->where('comment_id', $comment->comment_ID)
            ->where('meta_key', 'rate')
            ->first()
            ?->meta_value;

        $comment = Comment::query()->find($comment->comment_ID);
        if (!$comment) {
            return;
        }

        if ($commentStar == 0) {
            return;
        }

        $comment->rate = $commentStar;
        $comment->save();
    }
}
