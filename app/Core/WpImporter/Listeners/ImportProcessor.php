<?php

namespace App\Core\WpImporter\Listeners;

use App\Core\Comment\Entities\Comment;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Core\User\Entities\User;
use App\Core\WpImporter\Contracts\WPApi;
use App\Core\WpImporter\Entities\ImportLog;
use App\Core\WpImporter\Entities\ImportSite;
use App\Core\WpImporter\Repositories\Categories;
use App\Core\WpImporter\Repositories\Comments;
use App\Core\WpImporter\Repositories\Posts;
use App\Core\WpImporter\Repositories\Tags;
use App\Core\WpImporter\Repositories\Users;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostType;

class ImportProcessor implements ShouldQueue
{
    use Dispatchable;

    const perPage = [
        'users' => 100,
        'categories' => 100,
        'tags' => 100,
        'posts' => 50,
        'comments' => 100,
    ];

    public function __construct(protected ImportSite $importSite)
    {
    }

    public function handle()
    {
        $type = $this->importSite->in_process;
        if (! in_array($type, ['users', 'categories', 'tags', 'posts', 'comments'])) {
            return;
        }

        $repo = $this->getRepo($type);
        if (! $repo) {
            return;
        }

        $stats = $this->importSite->payload;
        $total = $stats[$type]['total'] ?? 0;
        $imported = $stats[$type]['imported'] ?? 0;
        $perPage = $this->getPerPage($type);
        $page = $imported == 0 ? 1 : (($imported / $perPage) + 1);
        $importedEntities = ImportLog::all();

        $wpEntities = $repo->entities($perPage, (int) $page);
        foreach ($wpEntities as $wpEntity) {
            ++$imported;
            // skip foreach if entity was imported.
            if ($importedEntities
                ->where('resource_type', '=', $type)
                ->where('resource_id', '=', $this->getWpID($wpEntity, $type))
                ->first()) {
                continue;
            }
            try {
                $importer = "{$type}Import";
                $entity = $this->$importer($wpEntity, $importedEntities);
            } catch (Exception $e) {
                // TODO: log error and entity was skipped.
                // TODO: add is_transferred column in import_logs
                $entity = null;
                continue;
            }
            $log = $this->saveLog($wpEntity, $entity, $type);
            $importedEntities->push($log);
        }

        $stats[$type]['imported'] = $imported;
        $this->importSite->payload = $stats;
        if ($imported >= $total) {
            $this->importSite->in_process = $this->nextType($type);
        }
        if ($this->importSite->in_process) {
            self::dispatch($this->importSite);
        }
        $this->importSite->save();
    }

    private function usersImport($wpEntity): User
    {
        $entity = User::query()
            ->where(function (Builder $query) use ($wpEntity) {
                $query->when(isset($wpEntity['user_email']), function (Builder $query) use ($wpEntity) {
                    $query->where('email', '=', $wpEntity['user_email']);
                });
            })
            ->orWhere(function (Builder $query) use ($wpEntity) {
                $query->when(isset($wpEntity['user_login']) && is_numeric($wpEntity['user_login']), function (Builder $query) use ($wpEntity) {
                    $query->where('mobile', '=', $wpEntity['user_login']);
                });
            })
            ->first();
        if ($entity) {
            return $entity;
        }
        $entity = new User;
        $entity->email = $wpEntity['user_email'] ?? null;
        $entity->display_name = $wpEntity['display_name'] ?? null;
        $entity->real_name = $wpEntity['display_name'] ?? null;
        if (isset($wpEntity['user_login']) && is_numeric($wpEntity['user_login'])) {
            $entity->mobile = $wpEntity['user_login'];
        }
        // TODO: set role subscriber for all user.
        $entity->created_at_fa = $wpEntity['user_registered'] ? verta($wpEntity['user_registered']) : null;
        $entity->created_at = $wpEntity['user_registered'] ?? now();
        $entity->updated_at = $wpEntity['user_registered'] ?? now();
        $entity->save();

        return $entity;
    }

    private function categoriesImport($wpEntity, Collection $importedEntities): Term
    {
        $slug = urldecode($wpEntity['slug']);
        $entity = Term::query()
            ->where('type', '=', TermType::Category->value)
            ->where('slug', '=', $slug)
            ->first();
        if ($entity) {
            return $entity;
        }
        $entity = new Term;
        $entity->type = TermType::Category->value;
        $entity->slug = $slug;
        $entity->name_en = $slug;
        $entity->name_fa = $wpEntity['name'] ?? null;
        $entity->content = $wpEntity['description'] ?? null;
        $parent = null;
        if (! is_null($wpEntity['parent']) && $wpEntity['parent'] != 0) {
            $parentInSite = $wpEntity['parent'];
            $log = $importedEntities
                ->where('resource_type', '=', 'categories')
                ->where('resource_id', '=', $parentInSite)
                ->first();
            $parent = $log->destination_id;
        }
        $entity->parent_id = $parent;
        $entity->save();

        return $entity;
    }

    private function tagsImport($wpEntity, Collection $importedEntities): Term
    {
        $slug = urldecode($wpEntity['slug']);
        $entity = Term::query()
            ->where('type', '=', TermType::Tag->value)
            ->where('slug', '=', $slug)
            ->first();
        if ($entity) {
            return $entity;
        }
        $entity = new Term;
        $entity->type = TermType::Tag->value;
        $entity->slug = $slug;
        $entity->name_en = $slug;
        $entity->name_fa = $wpEntity['name'] ?? null;
        $entity->content = $wpEntity['description'] ?? null;
        $parent = null;
        if (! is_null($wpEntity['parent']) && $wpEntity['parent'] != 0) {
            $parentInSite = $wpEntity['parent'];
            $log = $importedEntities
                ->where('resource_type', '=', 'tags')
                ->where('resource_id', '=', $parentInSite)
                ->first();
            $parent = $log->destination_id;
        }
        $entity->parent_id = $parent;
        $entity->save();

        return $entity;
    }

    private function postsImport($wpEntity, Collection $importedEntities): Post
    {
        $slug = urldecode($wpEntity['post_name']);
        $entity = Post::query()
            ->where('type', '=', PostType::Post->value)
            ->where('slug', '=', $slug)
            ->first();
        if ($entity) {
            return $entity;
        }
        $entity = new Post;
        $entity->type = PostType::Post->value;
        $entity->slug = $slug;
        $entity->title = $wpEntity['post_title'] ?? null;
        $entity->note = $wpEntity['post_excerpt'] ?? null;
        $entity->content = $wpEntity['post_content'] ?? null;
        $author = $importedEntities
            ->where('resource_type', '=', 'users')
            ->where('resource_id', '=', $wpEntity['post_author'])
            ->first();
        $entity->author_id = $author ? $author->destination_id : 0;
        $entity->created_at = $wpEntity['user_registered'] ?? now();
        $entity->updated_at = $wpEntity['post_modified'] ?? ($wpEntity['user_registered'] ?? now());
        $entity->save();

        $allTerms = [];
        $mainCategories = $importedEntities
            ->where('resource_type', '=', 'categories')
            ->whereIn('resource_id', $wpEntity['post_category'] ?? [])
            ->pluck('destination_id');
        $allTerms = $allTerms + $this->termNormalizer($mainCategories, TermType::Category->value, true);
        $categories = $importedEntities
            ->where('resource_type', '=', 'categories')
            ->whereIn('resource_id', $wpEntity['categories'] ?? [])
            ->pluck('destination_id');
        $categories = $categories->except($mainCategories);
        $allTerms = $allTerms + $this->termNormalizer($categories, TermType::Category->value);
        $tags = $importedEntities
            ->where('resource_type', '=', 'tags')
            ->whereIn('resource_id', $wpEntity['tags'] ?? [])
            ->pluck('destination_id');
        $allTerms = $allTerms + $this->termNormalizer($tags, TermType::Tag->value);
        $entity->terms()->sync($allTerms);

        return $entity;
    }

    private function commentsImport($wpEntity, Collection $importedEntities): Comment
    {
        $entity = new Comment;
        $entity->author_name = $wpEntity['comment_author'];
        $entity->author_email = $wpEntity['comment_author_email'];

        $author = null;
        if (! is_null($wpEntity['user_id']) && $wpEntity['user_id'] != 0) {
            $authorInSite = $wpEntity['user_id'];
            $log = $importedEntities
                ->where('resource_type', '=', 'users')
                ->where('resource_id', '=', $authorInSite)
                ->first();
            $author = $log->destination_id;
        }
        $entity->author_id = $author;

        $parent = null;
        if (! is_null($wpEntity['comment_parent']) && $wpEntity['comment_parent'] != 0) {
            $parentInSite = $wpEntity['comment_parent'];
            $log = $importedEntities
                ->where('resource_type', '=', 'comments')
                ->where('resource_id', '=', $parentInSite)
                ->first();
            $parent = $log->destination_id;
        }
        $entity->parent_id = $parent;

        $post = 0;
        if (! is_null($wpEntity['comment_post_ID']) && $wpEntity['comment_post_ID'] != 0) {
            $postInSite = $wpEntity['comment_post_ID'];
            $log = $importedEntities
                ->where('resource_type', '=', 'posts')
                ->where('resource_id', '=', $postInSite)
                ->first();
            $post = $log->destination_id;
        }
        $entity->entity_id = $post;
        $entity->entity_type = 'cms_posts';

        $entity->content = $wpEntity['comment_content'];
        $entity->ip = $wpEntity['comment_author_IP'];
        $entity->status = CommentStatus::Pending->value;
        $entity->created_at = $wpEntity['comment_date'] ?? now();
        $entity->updated_at = $wpEntity['comment_date'] ?? now();
        $entity->save();

        return $entity;
    }

    private function getPerPage($type): int
    {
        return self::perPage[$type] ?? 100;
    }

    private function getRepo($type): ?WPApi
    {
        $map = [
            'users' => Users::class,
            'categories' => Categories::class,
            'tags' => Tags::class,
            'posts' => Posts::class,
            'comments' => Comments::class,
        ];

        if (! isset($map[$type])) {
            return null;
        }

        return new $map[$type]($this->importSite->site_url, $this->importSite->api_key);
    }

    private function saveLog($wpEntity, $entity, $type): ImportLog
    {
        $log = new ImportLog;
        $log->site_id = $this->importSite->getKey();
        $log->resource_id = $this->getWpID($wpEntity, $type);
        $log->resource_type = $type;
        $log->destination_id = $entity?->getKey();
        $log->destination_type = $entity ? get_class($entity) : null;
        $log->save();

        return $log;
    }

    private function getWpID($wpEntity, $type): mixed
    {
        if ($type == 'comments') {
            return $wpEntity['comment_ID'];
        }

        return in_array($type, ['categories', 'tags']) ? $wpEntity['term_id'] : $wpEntity['ID'];
    }

    private function termNormalizer($terms, $type, $is_main = false): array
    {
        $cats = [];
        foreach ($terms as $term) {
            $cats[$term] = ['term_type' => $type, 'is_main' => ($is_main ? 1 : 0)];
        }

        return $cats;
    }

    private function nextType($currentType)
    {
        return match ($currentType) {
            'users' => 'categories',
            'categories' => 'tags',
            'tags' => 'posts',
            'posts' => 'comments',
            default => null,
        };
    }
}
