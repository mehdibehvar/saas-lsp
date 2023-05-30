<?php

namespace App\Modules\Migration\DataMigrator;

use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class PostsDataMigrator extends Command
{
    protected $signature = 'migrate:posts';

    protected $description = 'Migrate all posts\'s data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating posts data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $progressBarStepDependsOnPostsCount = DB::connection('migration_source_db')->table('lo7l_posts')->count();
        $progressBar->start($progressBarStepDependsOnPostsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Posts data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('lo7l_posts')->orderBy('id')->chunk(100, function ($posts) use ($progressBar) {
            foreach ($posts as $post) {
                $postMeta = DB::connection('migration_source_db')->table('lo7l_postmeta')->where('post_id', $post->ID)->get();

                $post = $this->mapOldSchemaToNew($post, $postMeta);

                $this->persistDataToNewSchema($post);

                $progressBar->advance();
            }
        });
    }

    public function mapOldSchemaToNew($post, $postMeta): array
    {
        //TODO: Attach files
        //TODO: Post type,
        return [
            'id' => $post->ID,
            'slug' => $post->post_name,
            'type' => PostType::Post->value,
            'author_id' => $post->post_author,
            'title' => $post->post_title,
            'content' => $post->post_content,
            'status' => $this->convertWordpressStatusToCmsStatus($post->post_status),
            'published_at' => $post->post_date,
            'updated_at' => $post->post_modified,
        ];
    }

    public function persistDataToNewSchema($post): void
    {
        try {
            DB::table('cms_posts')->insertOrIgnore($post);
        }catch (\Exception $exception){
            dd($exception->getMessage());
        }
    }

    private function convertWordpressStatusToCmsStatus(string $status): string
    {
        //TODO: Private, inherit, auto-draft, future,

        return match ($status) {
            'publish' => PostStatus::Published->value,
            'draft', 'auto-draft', 'private', 'inherit', 'future' => PostStatus::Draft->value,
            'pending' => PostStatus::Pending->value,
            'trash' => PostStatus::Trash->value,
        };
    }
}
