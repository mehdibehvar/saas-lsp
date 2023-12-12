<?php

namespace App\Core\Term\Utilities;

class TermUtility
{
    public static function flatDescendants($model, $key = null, $descendName = "children_nodes"): array
    {
        $result = [];
        foreach ($model[$descendName] as $child) {
            $result[] = is_null($key) ? $child : $child[$key];
            if ($child[$descendName]) {
                $result = array_merge($result, self::flatDescendants($child, $key, $descendName));
            }
        }
        return $result;
    }
}
