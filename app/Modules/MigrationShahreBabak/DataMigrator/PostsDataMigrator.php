<?php

namespace App\Modules\MigrationShahreBabak\DataMigrator;

use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class PostsDataMigrator extends Command
{
    protected $signature = 'shahrebabak:migrate:posts';

    protected $description = 'Migrate all posts\'s data from old schema to the new one ';

    public function handle()
    {
        $this->info("Started migrating posts data\n");
        $output = new ConsoleOutput();
        $progressBar = new ProgressBar($output);
        $postsCount = DB::connection('wpbp-2')->table('wp_posts')->whereIn('post_type', ['post', 'page'])->count();
        $progressBar->start($postsCount);
        $this->info("\n");

        $this->startMigration($progressBar);

        $progressBar->finish();

        $this->info("\n");
        $this->info("Posts data migrated successfully\n");
    }

    public function startMigration(&$progressBar): void
    {
        DB::connection('wpbp-2')->table('wp_posts')->orderBy('id')->whereIn('post_type', ['post'])->chunk(100, function ($posts) use ($progressBar) {
            foreach ($posts as $post) {
                $postMeta = DB::connection('wpbp-2')->table('wp_postmeta')->where('post_id', $post->ID)->get();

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
            'creator_id' => 2,
            'published_at' => $post->post_date,
            'updated_at' => $post->post_modified,
        ];
    }

    public function persistDataToNewSchema($post): void
    {
        try {
            DB::table('cms_posts')->insertOrIgnore($post);

            DB::table('termmables')->insertOrIgnore([
                'entity_id' => $post['id'],
                'entity_type' => Post::class,
                'term_id' => 11,
                'term_type' => 'category',
                'is_main' => 1,
            ]);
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
        $attachment = DB::connection('wpbp-2')->table('wp_posts')
            ->where('post_parent', $postId)
            ->where('post_type', 'attachment')
            ->orderByDesc('ID')
            ->first();

        if (is_null($attachment)) {
            return null;
        }

        $metaValue = DB::connection('wpbp-2')
            ->table('wp_postmeta')
            ->where('post_id', $attachment->ID)
            ->where('meta_key', '_wp_attachment_metadata')
            ->first();

        if (is_null($metaValue)) {
            return null;
        }

        $unserializedMetaValue = unserialize($metaValue->meta_value);

        return isset($unserializedMetaValue['file']) ? ("http://shahrbabak.online/wp-content/uploads/" . $unserializedMetaValue['file']) : null;
    }
}
