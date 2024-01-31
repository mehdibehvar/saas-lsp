<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\ShortLink\Console;

use App\Core\General\Utilities\UrlParser;
use App\Core\ShortLink\Entities\AddShortLinkToEntity;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Core\ShortLink\Utilities\EntitiesUtility;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\Post;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Support\Entities\Topic;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class UpdateShortLink extends Command
{
    use AddShortLinkToEntity;

    protected $signature = 'shortlink:update {entity}';

    protected $description = 'Update short links of a model';

    public function __construct(
        private readonly LinkShortener $shortener
    ) {
        parent::__construct();
    }

    public function handle(): void
    {
        $entity               = $this->argument('entity');
        $entityMorphClassName = $this->getEntityMorphClassName($entity);
        if (null === $entityMorphClassName) {
            $this->error('entity namespace is invalid, please enter like: App\\\Modules\\\CMS\\\Entities\\\Hook');

            return;
        }

        $this->info(' ');
        $this->info('Updating short links ...');
        $this->info(' ');

        $output          = new ConsoleOutput();
        $progressBar     = new ProgressBar($output);
        $shortLinksCount = ShortLink::query()->where('entity_type', $entityMorphClassName)->count();
        $progressBar->start($shortLinksCount);

        ShortLink::query()
            ->with(['entity'])
            ->where('entity_type', $entityMorphClassName)
            ->orderBy('id')
            ->chunk(10, function ($shortLinks) use ($progressBar, $entity): void {
                foreach ($shortLinks as $shortLink) {
                    $this->forceUpdate($shortLink, $entity);
                    $progressBar->advance();
                }
            })
        ;

        $this->info("\n");
        $this->info('done');
    }

    private function forceUpdate(ShortLink $shortLink, string $entityName): ?ShortLink
    {
        $shortLink = EntitiesUtility::findShortLink($shortLink->entity);
        $url       = $this->getUrl($entityName, $shortLink->entity);
        $data      = $this->prepareData($url, $shortLink->entity);
        $this->emptyColumn($shortLink->entity);
        $updatedShortLink = $this->updateShortLink($shortLink, $data);
        $this->addEntityToShortLink($shortLink->entity, $shortLink);

        return $updatedShortLink;
    }

    private function updateShortLink($shortLink, $data): ?ShortLink
    {
        try {
            return $this->shortener->update($shortLink, $data);
        } catch (ShortenerExceptions $e) {
            Log::error($e->getMessage(), array_merge(
                $data->toArray(),
                debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
            ));
        }

        return null;
    }

    private function getEntityMorphClassName(string $entity): ?string
    {
        return [
            Hook::class => (new Hook())->getMorphClass(),
        ][$entity] ?? null;
    }

    private function getUrl(string $entityName, Model $entity): string
    {
        return match ($entityName) {
            Post::class => UrlParser::parse(
                $entity,
                setting('post_url_variabled')
            ),
            Hook::class => UrlParser::parse(
                $entity,
                setting('hook_url_variabled')
            ),
            Product::class => UrlParser::parse(
                $entity,
                setting('lms_product_url_variabled')
            ),
            Course::class => UrlParser::parse(
                $entity,
                setting('hlms_course_url_variabled')
            ),
            Topic::class => UrlParser::parse(
                $entity,
                setting('support_topic_url_variabled')
            ),
        };
    }

    private function prepareData($url, $entity): LinkData
    {
        $defaultDomain = DomainUtility::getDefault();

        return (new LinkData($url))
            ->setSlug($this->getEntitySlug($entity))
            ->setEntityType($entity->getMorphClass())
            ->setEntityId($entity->getKey())
            ->setDomainId($defaultDomain?->id)
        ;
    }

    private function getEntitySlug($entity): ?string
    {
        return match (\get_class($entity)) {
            Post::class    => 'p' . base_convert((string) $entity->id, 10, 32),
            Product::class => 'c' . base_convert((string) $entity->id, 10, 32),
            Course::class  => 'h' . base_convert((string) $entity->id, 10, 32),
            Topic::class   => 't' . base_convert((string) $entity->id, 10, 32),
            Hook::class    => 'f' . base_convert((string) $entity->id, 10, 32),
        };
    }
}
