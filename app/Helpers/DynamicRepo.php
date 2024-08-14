<?php

namespace App\Helpers;

use App\Core\Persona\Repositories\PersonaRepository;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Modules\LMS\Product\Repositories\ProductItemRepository;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use App\Repositories\BaseRepository;

class DynamicRepo
{
    public static function get(string $modelType): BaseRepository
    {
        return match($modelType) {
            'lms_products' => resolve(ProductRepository::class),
            'lms_product_items' => resolve(ProductItemRepository::class),
            'core_personas' => resolve(PersonaRepository::class),
        };
    }

    public static function getModel(string $modelType, string $modelId = null)
    {
        if ($modelId) {
            return self::get($modelType)->find($modelId);
        }

        return null;
    }

    public static function getTitle(string $modelType, string $modelId = null)
    {
        $column = match($modelType) {
            'lms_products', 'lms_product_items' => 'title',
            'core_personas' => 'name',
        };

        $title = EntitiesMap::toPersian($modelType);

        if ($modelId) {
            $repo = self::get($modelType)->find($modelId, [$column]);
            $title = $repo ? $repo->{$column} : $title;
        }

        return $title;
    }
}