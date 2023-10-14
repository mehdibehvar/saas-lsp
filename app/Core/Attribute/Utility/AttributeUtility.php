<?php

namespace App\Core\Attribute\Utility;

use App\Core\Term\Entities\Term;

class AttributeUtility
{
    public static function getAllAttributesForCategory(Term $category, int $categoryId, bool $isEffectiveInPrice = true)
    {
        $attributes = $category->attributes()
            ->with('values')
            ->where('is_effective_in_price', $isEffectiveInPrice)
            ->get();

        // Recursively get attributes from parent categories
        if ($category->parent_id) {
            $parentCategory = Term::find($category->parent_id);
            $parentAttributes = self::getAllAttributesForCategory($parentCategory, $categoryId);
            $attributes = $attributes->concat($parentAttributes);
        }

        return $attributes;
    }
}
