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

use App\Core\ShortLink\Entities\AddShortLinkToEntity;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Utilities\DomainUtility;
use App\Core\ShortLink\Utilities\EventsUtility;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\Post;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Support\Entities\Topic;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

abstract class BaseShortLinkRestoreCommand extends Command
{
    use AddShortLinkToEntity;

    protected string $hookMorphClass;

    protected string $postMorphClass;

    protected string $productMorphClass;

    protected string $courseMorphClass;

    protected string $topicMorphClass;

    public function __construct(
        protected readonly LinkShortener $shortener
    ) {
        $this->hookMorphClass    = (new Hook())->getMorphClass();
        $this->postMorphClass    = (new Post())->getMorphClass();
        $this->productMorphClass = (new Product())->getMorphClass();
        $this->courseMorphClass  = (new Course())->getMorphClass();
        $this->topicMorphClass   = (new Topic())->getMorphClass();
        parent::__construct();
    }

    protected function forceUpdate(ShortLink $shortLink): ?ShortLink
    {
        $data = $this->prepareData($shortLink);
        $this->emptyColumn($shortLink->entity);
        $updatedShortLink = $this->updateShortLink($shortLink, $data);
        $this->addEntityToShortLink($shortLink->entity, $updatedShortLink);

        return $updatedShortLink;
    }

    protected function updateShortLink(ShortLink $shortLink, LinkData $data): ?ShortLink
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

    protected function isValidEntityType(string $entityType): bool
    {
        $entityTypesList = [
            $this->hookMorphClass,
            $this->postMorphClass,
            $this->productMorphClass,
            $this->courseMorphClass,
            $this->topicMorphClass,
        ];

        return \in_array($entityType, $entityTypesList, true);
    }

    protected function prepareData(ShortLink $shortLink): LinkData
    {
        $defaultDomain = DomainUtility::getDefault();

        return (new LinkData($shortLink->url))
            ->setSlug(EventsUtility::getSlug($shortLink->entity))
            ->setEntityType($shortLink->entity->getMorphClass())
            ->setEntityId($shortLink->entity->getKey())
            ->setDomainId($defaultDomain?->id)
        ;
    }
}
