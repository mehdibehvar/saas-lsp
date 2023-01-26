<?php

namespace App\Core\WpImporter\Listeners;

use Core\Term\Entities\Term;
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
        $importedEntities = ImportLog::query()
            ->where('in_site_type', '=', $type)
            ->get();
        $wpEntities = $repo->entities(self::perPage, (int) $page);
        if ($total < self::perPage) {
            $total = count($wpEntities);
        }
        foreach ($wpEntities as $wpEntity) {
            $method = "{$type}Import";

            // skip foreach if entity was imported.
            if ($importedEntities->where('in_site_id', '=', $this->getWpID($wpEntity, $type))->first()) {
                continue;
            }

            $entity = $this->$method($wpEntity, $importedEntities);
            // skip foreach if entity exists.
            if (is_null($entity)) {
                continue;
            }
            ++$imported;

            $log = $this->saveLog($wpEntity, $entity, $type);
            $importedEntities->push($log);
        }
        $stats[$type]['imported'] = $imported;
        $stats[$type]['total'] = $total;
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
        if (User::query()
            ->when(isset($wpEntity['user_email']), function (Builder $query) use ($wpEntity) {
                $query->where('email', '=', $wpEntity['user_email']);
            })
            ->when(isset($wpEntity['user_login']) && is_numeric($wpEntity['user_login']), function (Builder $query) use ($wpEntity) {
                $query->where('mobile', '=', $wpEntity['user_login']);
            })
            ->exists()) {
            return null;
        }
        $entity = new User;
        $entity->email = $wpEntity['user_email'] ?? null;
        $entity->display_name = $wpEntity['display_name'] ?? null;
        //$entity->password = $wpEntity['user_pass'];
        $entity->mobile = isset($wpEntity['user_login']) && is_numeric($wpEntity['user_login']) ? $wpEntity['user_login'] : null;
        $entity->save();

        return $entity;
    }

    private function categoriesImport($wpEntity, Collection $importedEntities): ?Term
    {
        if (Term::query()
            ->where('type', '=', 'category')
            ->when(isset($wpEntity['slug']), function (Builder $query) use ($wpEntity) {
                $query->where('slug', '=', $wpEntity['slug']);
            })
            ->exists()) {
            return null;
        }
        $entity = new Term;
        $entity->slug = $wpEntity['slug'] ?? null;
        $entity->name_en = $wpEntity['slug'] ?? null;
        $entity->name_fa = $wpEntity['name'] ?? null;
        $entity->content = $wpEntity['description'] ?? null;
        $parent = null;
        if (! is_null($wpEntity['parent']) && $wpEntity['parent'] != 0) {
            $parentInSite = $wpEntity['parent'];
            $log = $importedEntities->where('in_site_type', '=', 'categories')
                ->where('in_site_id', '=', $parentInSite)->first();
            $parent = $log->entity_id;
        }
        $entity->parent_id = $parent;
        $entity->save();

        return $entity;
    }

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
}
