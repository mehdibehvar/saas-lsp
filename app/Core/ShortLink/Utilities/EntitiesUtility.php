<?php

namespace App\Core\ShortLink\Utilities;

use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Enums\ShortLinkSource;
use Illuminate\Database\Eloquent\Model;

class EntitiesUtility
{
    public static function haveShortLink(Model $entity, ?ShortLinkSource $source = null): bool
    {
        return (bool)self::findShortLink($entity, $source);
    }

    public static function findShortLink(Model $entity, ?ShortLinkSource $source = null): ?ShortLink
    {
        return ShortLink::query()
            ->where('entity_type', '=', $entity->getMorphClass())
            ->where('entity_id', '=', $entity->getKey())
            ->where('source', '=', $source)
            ->first();
    }
}
