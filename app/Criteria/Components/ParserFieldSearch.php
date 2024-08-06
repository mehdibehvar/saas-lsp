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

namespace App\Criteria\Components;

class ParserFieldSearch
{
    public static function parse(array $fields = [], ?array $searchFields = null, ?array $dataKeys = null): array
    {
        if (self::hasValidSearchFields($searchFields)) {
            $acceptedConditions = config('repository.criteria.acceptedConditions', ['=', 'like']);
            $originalFields     = $fields;

            $searchFields = self::processSearchFields($searchFields, $acceptedConditions, $originalFields);

            if (self::hasDataKeys($dataKeys)) {
                $searchFields = array_unique(array_merge($dataKeys, $searchFields));
            }

            $fields = self::filterFields($originalFields, $searchFields);

            if (self::isEmptyFields($fields)) {
                throw new \Exception(trans('repository::criteria.fields_not_accepted', [
                    'field' => implode(',', $searchFields),
                ]));
            }
        }

        return $fields;
    }

    private static function hasValidSearchFields(?array $searchFields): bool
    {
        return null !== $searchFields && \count($searchFields);
    }

    private static function processSearchFields(array $searchFields, array $acceptedConditions, array &$originalFields): array
    {
        foreach ($searchFields as $index => $field) {
            $fieldParts         = explode(':', $field);
            $temporaryCondition = $originalFields[$fieldParts[0]] ?? false;

            if ($temporaryCondition && 2 === \count($fieldParts)) {
                $field                = self::validateFieldCondition($fieldParts, $acceptedConditions, $temporaryCondition, $originalFields);
                $searchFields[$index] = $field;
            }
        }

        return $searchFields;
    }

    private static function validateFieldCondition(array $fieldParts, array $acceptedConditions, string $temporaryCondition, array &$originalFields): string
    {
        list($field, $condition) = $fieldParts;

        if (\in_array($condition, $acceptedConditions, true)) {
            unset($originalFields[$temporaryCondition]);
            if (str_starts_with($condition, 'not') && $temporaryCondition !== $condition) {
                throw new \Exception("repository doesn't support {$condition} operator for `{$field}` filter");
            }
            $originalFields[$field] = $condition;
        }

        return $field;
    }

    private static function hasDataKeys(?array $dataKeys): bool
    {
        return null !== $dataKeys && \count($dataKeys);
    }

    private static function filterFields(array $originalFields, array $searchFields): array
    {
        $fields = [];
        foreach ($originalFields as $field => $condition) {
            if (is_numeric($field)) {
                $field     = $condition;
                $condition = '=';
            }
            if (\in_array($field, $searchFields, true)) {
                $fields[$field] = $condition;
            }
        }

        return $fields;
    }

    private static function isEmptyFields(array $fields): bool
    {
        return 0 === \count($fields);
    }
}
