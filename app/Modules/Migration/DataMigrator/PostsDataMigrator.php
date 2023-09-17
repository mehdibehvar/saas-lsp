<?php

namespace App\Modules\Migration\DataMigrator;

use App\Core\Term\Entities\Term;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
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

                $this->insertTermsForPost($post);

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
            'meta' => json_encode([
                'is_featured' => false,
                'views' => $this->getViewsFromPostMeta($postMeta),
            ]),
            'created_at' => $post->post_date,
            'updated_at' => $post->post_modified,
        ];
    }

    public function insertTermsForPost($post)
    {
        $termTaxonomyIds = DB::connection('migration_source_db')
            ->table('lo7l_term_relationships')
            ->where('object_id', $post['id'])
            ->pluck('term_taxonomy_id')
            ->toArray();

        $termIds = DB::connection('migration_source_db')
            ->table('lo7l_term_taxonomy')
            ->whereIn('term_taxonomy_id', $termTaxonomyIds)
            ->whereIn('taxonomy', ['post_tag', 'category'])
            ->pluck('term_id')
            ->toArray();

        $terms = DB::connection('migration_source_db')
            ->table('lo7l_terms')
            ->whereIn('term_id', $termIds)
            ->get();

        foreach ($terms as $term) {
            $fromTermTable = Term::where('slug', $term->slug)->first();
            if (is_null($fromTermTable)) {
                return;
            }

            DB::table('termmables')
                ->insert([
                    'entity_type' => (new Post())->getMorphClass(),
                    'entity_id' => $post['id'],
                    'term_id' => $fromTermTable->id,
                    'term_type' => $fromTermTable->type,
                    'is_main' => ($fromTermTable->type == 'category') ? 1 : 0,
                ]);
        }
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
        $attachment = DB::connection('migration_source_db')->table('lo7l_posts')
            ->where('post_parent', $postId)
            ->where('post_type', 'attachment')
            ->orderBy('ID', 'asc')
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

    private function getViewsFromPostMeta($postMeta)
    {
        return (int)($postMeta->where('meta_key', 'visits')->first()?->meta_value ?? 0);
    }
}
