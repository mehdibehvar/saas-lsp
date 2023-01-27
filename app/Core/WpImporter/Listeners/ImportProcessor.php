<?php

namespace App\Core\WpImporter\Listeners;

use Core\Term\Entities\Term;
use Core\Term\Enums\TermType;
use Core\User\Entities\User;
use Core\WpImporter\Contracts\WPApi;
use Core\WpImporter\Entities\ImportLog;
use Core\WpImporter\Entities\ImportSite;
use Core\WpImporter\Repositories\Categories;
use Core\WpImporter\Repositories\Comments;
use Core\WpImporter\Repositories\Posts;
use Core\WpImporter\Repositories\Tags;
use Core\WpImporter\Repositories\Users;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use Modules\CMS\Entities\Post;
use Modules\CMS\Enums\PostType;

class ImportProcessor implements ShouldQueue
{
    use Dispatchable;

    const perPage = 100;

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

        $stats = $this->importSite->stats;
        $total = $stats[$type]['total'] ?? 0;
        $imported = $stats[$type]['imported'] ?? 0;
        $page = $imported == 0 ? 1 : (($imported / self::perPage) + 1);
        $importedEntities = ImportLog::all();
        $wpEntities = $repo->entities(self::perPage, (int) $page);
        foreach ($wpEntities as $wpEntity) {
            ++$imported;
            // skip foreach if entity was imported.
            if ($importedEntities
                ->where('in_site_type', '=', $type)
                ->where('in_site_id', '=', $this->getWpID($wpEntity, $type))
                ->first()) {
                continue;
            }
            $method = "{$type}Import";
            $entity = $this->$method($wpEntity, $importedEntities);
            $log = $this->saveLog($wpEntity, $entity, $type);
            $importedEntities->push($log);
        }
        $stats[$type]['imported'] = $imported;
        $this->importSite->stats = $stats;
        if ($imported >= $total) {
            $this->importSite->in_process = null;
        } else {
            self::dispatch($this->importSite);
        }
        $this->importSite->save();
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

    private function usersImport($wpEntity): ?User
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
        $entity = $entity ?? new User;
        $entity->email = $wpEntity['user_email'] ?? null;
        $entity->display_name = $wpEntity['display_name'] ?? null;
        //$entity->password = $wpEntity['user_pass'];
        if (isset($wpEntity['user_login']) && is_numeric($wpEntity['user_login'])) {
            $entity->mobile = $wpEntity['user_login'];
        }
        $entity->save();

        return $entity;
    }

    private function categoriesImport($wpEntity, Collection $importedEntities): ?Term
    {
        $slug = urldecode($wpEntity['slug']);
        $entity = Term::query()
            ->where('type', '=', TermType::Category->value)
            ->where('slug', '=', $slug)
            ->first();
        // TODO: when entity exists change data or not.
        $entity = $entity ?? new Term;
        $entity->type = TermType::Category->value;
        $entity->slug = $slug;
        $entity->name_en = $slug;
        $entity->name_fa = $wpEntity['name'] ?? null;
        $entity->content = $wpEntity['description'] ?? null;
        $parent = null;
        if (! is_null($wpEntity['parent']) && $wpEntity['parent'] != 0) {
            $parentInSite = $wpEntity['parent'];
            $log = $importedEntities
                ->where('in_site_type', '=', 'categories')
                ->where('in_site_id', '=', $parentInSite)
                ->first();
            $parent = $log->entity_id;
        }
        $entity->parent_id = $parent;
        $entity->save();

        return $entity;
    }

    private function tagsImport($wpEntity, Collection $importedEntities): ?Term
    {
        $slug = urldecode($wpEntity['slug']);
        $entity = Term::query()
            ->where('type', '=', TermType::Tag->value)
            ->where('slug', '=', $slug)
            ->first();
        $entity = $entity ?? new Term;
        $entity->type = TermType::Tag->value;
        $entity->slug = $slug;
        $entity->name_en = $slug;
        $entity->name_fa = $wpEntity['name'] ?? null;
        $entity->content = $wpEntity['description'] ?? null;
        $parent = null;
        if (! is_null($wpEntity['parent']) && $wpEntity['parent'] != 0) {
            $parentInSite = $wpEntity['parent'];
            $log = $importedEntities
                ->where('in_site_type', '=', 'tags')
                ->where('in_site_id', '=', $parentInSite)
                ->first();
            $parent = $log->entity_id;
        }
        $entity->parent_id = $parent;
        $entity->save();

        return $entity;
    }

    private function postsImport($wpEntity, Collection $importedEntities): ?Post
    {
        $slug = urldecode($wpEntity['post_name']);
        $entity = Post::query()
            ->where('type', '=', PostType::Post->value)
            ->where('slug', '=', $slug)
            ->first();
        $entity = $entity ?? new Post;
        $entity->type = PostType::Post->value;
        $entity->slug = $slug;
        $entity->title = $wpEntity['post_title'] ?? null;
        $entity->note = $wpEntity['post_excerpt'] ?? null;
        $entity->content = $wpEntity['post_content'] ?? null;
        $author = $importedEntities
            ->where('in_site_type', '=', 'users')
            ->where('in_site_id', '=', $wpEntity['post_author'])
            ->first();
        $entity->author_id = $author ? $author->entity_id : 0;
        $entity->save();

        $allTerms = [];
        $mainCategories = $importedEntities
            ->where('in_site_type', '=', 'categories')
            ->whereIn('in_site_id', $wpEntity['post_category'] ?? [])
            ->pluck('entity_id');
        $allTerms = $allTerms + $this->termNormalizer($mainCategories, TermType::Category->value, true);
        $categories = $importedEntities
            ->where('in_site_type', '=', 'categories')
            ->whereIn('in_site_id', $wpEntity['categories'] ?? [])
            ->pluck('entity_id');
        $categories = $categories->except($mainCategories);
        $allTerms = $allTerms + $this->termNormalizer($categories, TermType::Category->value);
        $tags = $importedEntities
            ->where('in_site_type', '=', 'tags')
            ->whereIn('in_site_id', $wpEntity['tags'] ?? [])
            ->pluck('entity_id');
        $allTerms = $allTerms + $this->termNormalizer($tags, TermType::Tag->value);
        $entity->terms()->sync($allTerms);

        return $entity;
    }

    /*private function commentsImport($wpEntity, Collection $importedEntities): ?Term
    {
        $slug = urldecode($wpEntity['slug']);
        $entity = Term::query()
            ->where('type', '=', 'tag')
            ->where('slug', '=', $slug)
            ->first();
        $entity = $entity ?? new Term;
        $entity->type = TermType::Tag->value;
        $entity->slug = $slug;
        $entity->name_en = $slug;
        $entity->name_fa = $wpEntity['name'] ?? null;
        $entity->content = $wpEntity['description'] ?? null;
        $parent = null;
        if (! is_null($wpEntity['parent']) && $wpEntity['parent'] != 0) {
            $parentInSite = $wpEntity['parent'];
            $log = $importedEntities
                ->where('in_site_type', '=', 'tags')
                ->where('in_site_id', '=', $parentInSite)
                ->first();
            $parent = $log->entity_id;
        }
        $entity->parent_id = $parent;
        $entity->save();

        return $entity;
    }*/

    private function saveLog($wpEntity, $entity, $type): ImportLog
    {
        $log = new ImportLog;
        $log->site_id = $this->importSite->getKey();
        $log->in_site_id = $this->getWpID($wpEntity, $type);
        $log->in_site_type = $type;
        $log->entity_id = $entity->getKey();
        $log->entity_type = get_class($entity);
        $log->save();

        return $log;
    }

    private function getWpID($wpEntity, $type): mixed
    {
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
}
