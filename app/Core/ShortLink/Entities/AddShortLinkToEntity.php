<?php

namespace App\Core\ShortLink\Entities;

use App\Modules\CMS\Entities\Hook;

trait AddShortLinkToEntity
{
    private function addEntityToShortLink($entity, ShortLink $shortLink = null): bool
    {
        $column = $this->getEntityColumn($entity);
        if ($shortLink && $column) {
            return $this->updateEntityColumn($entity, $shortLink, $column);
        }

        return false;
    }

    private function updateEntityColumn($entity, $shortLink, $column): bool
    {
        return $entity->update([
            $column => $shortLink->short_url,
        ]);
    }

    private function getEntityColumn($entity): ?string
    {
        $entityAsClass = \get_class($entity);
        $list = [
            Hook::class => 'landing_short_url',
        ];

        return $list[$entityAsClass] ?? null;
    }

    private function emptyColumn($entity): bool
    {
        $entityAsClass = \get_class($entity);
        $list = [
            Hook::class => 'landing_short_url',
        ];

        if(!isset($list[$entityAsClass])){
            return false;
        }

        return $entity->update([
            $list[$entityAsClass] => null,
        ]);
    }
}
