<?php

namespace App\Core\BPMS\Shared\Services\ReportGenerator;

class FieldExtractor
{
    public function fields($field): string
    {
        $fields = explode(',', $field);
        $selectRaw = '';

        if (!str_contains($field, 'id')) {
            $selectRaw .= 'id, ';
        }

        foreach ($fields as $key => $field) {
            $newField = $this->addFieldWithoutParentheses($fields, $key, $field);
            if (!empty($newField)) {
                $selectRaw .= $newField;
                continue;
            }

            $selectRaw .= $this->addFieldWithParentheses($fields, $key, $field);
        }

        return $selectRaw;
    }

    private function addFieldWithoutParentheses(array $fields, mixed $key, string $field): string
    {
        if (str_contains($field, ')') or str_contains($field, '(')) {
            return '';
        }

        if (array_key_last($fields) == $key) {
            return "$field";
        }

        return "$field, ";
    }

    private function addFieldWithParentheses(array $fields, mixed $key, string $field): string
    {
        $aggregateJsonFunction = $this->convertAggregateFunctionToJsonAggregateFunction($fields, $key, $field);
        if (!is_null($aggregateJsonFunction)) {
            return $aggregateJsonFunction;
        }

        if (array_key_last($fields) == $key) {
            return sprintf("%s as %s", $field, substr($field, strpos($field, '(') + 1, -1));
        } else {
            return sprintf("%s as %s, ", $field, substr($field, strpos($field, '(') + 1, -1));
        }
    }

    private function convertAggregateFunctionToJsonAggregateFunction(array $fields, mixed $key, string $field): ?string
    {
        $isAJsonColumn = str_contains($field, ':');
        if (!$isAJsonColumn) {
            return null;
        }

        [$column, $jsonKey] = explode(':', substr($field, strpos($field, '(') + 1, -1));
        $aggregateFunction = substr($field, 0, strpos($field, '('));

        $isLastFieldOfFields = array_key_last($fields) == $key;
        if ($isLastFieldOfFields) {
            return sprintf("%s(JSON_EXTRACT(%s, \"$.%s\")) as %s", $aggregateFunction, $column, $jsonKey, $jsonKey);
        } else {
            return sprintf("%s(JSON_EXTRACT(%s, \"$.%s\")) as %s, ", $aggregateFunction, $column, $jsonKey, $jsonKey);
        }
    }
}
