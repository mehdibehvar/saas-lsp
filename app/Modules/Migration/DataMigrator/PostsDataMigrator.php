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
        $postsCount = DB::connection('migration_source_db')->table('lo7l_posts')->whereIn('post_type', ['post', 'page'])->count();
        $progressBar->start($postsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Posts data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('migration_source_db')->table('lo7l_posts')->orderBy('id')->whereIn('post_type', ['post', 'page'])->chunk(100, function ($posts) use ($progressBar) {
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
        return [
            'id' => $post->ID,
            'slug' => urldecode($post->post_name),
            'wp_slug' => $post->post_name,
            'type' => $post->post_type,
            'author_id' => $post->post_author,
            'title' => $post->post_title,
            'content' => $post->post_content,
            'thumbnail' => $this->getThumbnail($post->ID),
            'status' => $this->convertWordpressStatusToCmsStatus($post->post_status),
            'published_at' => $post->post_date,
            'deadline' => $post->post_date,
            'created_at' => $post->post_date,
            'updated_at' => $post->post_modified,
        ];
    }

    public function persistDataToNewSchema($post): void
    {
        try {
            DB::table('cms_posts')->insertOrIgnore($post);
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }

    private function convertWordpressStatusToCmsStatus(string $status): string
    {
        return match ($status) {
            'publish' => PostStatus::Published->value,
            'draft', 'auto-draft', 'private', 'inherit', 'future' => PostStatus::Draft->value,
            'pending' => PostStatus::Pending->value,
            'trash' => PostStatus::Trash->value,
        };
    }

    private function getThumbnail($postId)
    {
//        $metaValue = $postMeta->where('meta_key', '_wp_attachment_metadata')->first();

        $attachment = DB::connection('migration_source_db')->table('lo7l_posts')
            ->where('post_parent', $postId)
            ->where('post_type', 'attachment')
            ->orderByDesc('ID')
            ->first();

        if (is_null($attachment)) {
            return null;
        }

        $metaValue = DB::connection('migration_source_db')
            ->table('lo7l_postmeta')
            ->where('post_id', $attachment->ID)
            ->where('meta_key', '_wp_attachment_metadata')
            ->first();

        if (is_null($metaValue)) {
            return null;
        }

        $unserializedMetaValue = unserialize($metaValue->meta_value);

        return isset($unserializedMetaValue['file']) ? ("https://s.7learn.com/uploads/" . $unserializedMetaValue['file']) : null;
    }
}
