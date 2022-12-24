<?php

namespace Modules\BPM\Services\ReportGenerator;

use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ReportData
{
    public function __construct(private array $reportData)
    {
    }

    public function type()
    {
        return $this->reportData['type'];
    }

    public function buildData()
    {
        $data = DB::table(app($this->entity())->getTable())
            ->selectRaw($this->fields())
            ->groupBy($this->groupBy())
            ->get()
            ->toArray();

        return json_decode(json_encode($data), true);
    }

    public function labels()
    {
        $labels = explode(',', $this->reportData['labels']);

        $foundLabel = [];
        foreach ($labels as $label) {
            if (str_contains($label, '=')) {
                [$labelKey, $modelAndColumn] = explode('=', $label);

                $foundLabel[] = $this->getValueFromVar($modelAndColumn);
            }
        }

        return $foundLabel;
    }

    private function getValueFromVar(string $modelAndColumn)
    {
        [$model, $column] = explode('->', $modelAndColumn);

        return $model::find(5)->{$column};
    }

    private function entity()
    {
        return (new $this->reportData['entity'])::class;
    }

    private function fields(): string
    {
        $fields = explode(',', $this->reportData['field']);
        $selectRaw = '';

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

    private function groupBy()
    {
        return $this->reportData['group_by'];
    }

    public function valueGroupingAsPersianDateFormat(): string
    {
        return match ($this->reportData['value_grouping']) {
            'daily', 'weekly' => '%d',
            'monthly' => '%B',
            'yearly' => '%Y',
        };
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

    public function addFieldWithParentheses(array $fields, mixed $key, string $field): string
    {
        if (str_contains($field, ':') and array_key_last($fields) == $key) {
            [$column, $jsonKey] = explode(':', substr($field, strpos($field, '(') + 1, -1));
            $aggregateFunction = substr($field, 0, strpos($field, '('));
            return '' . $aggregateFunction . '(JSON_EXTRACT(' . $column . ', "$.' . $jsonKey . '")) as ' . $jsonKey . '';
        }
        if(str_contains($field, ':') and array_key_last($fields) != $key){
            [$column, $jsonKey] = explode(':', substr($field, strpos($field, '(') + 1, -1));
            $aggregateFunction = substr($field, 0, strpos($field, '('));
            return '' . $aggregateFunction . '(JSON_EXTRACT(' . $column . ', "$.' . $jsonKey . '")) as ' . $jsonKey . ', ';
        }

        if (array_key_last($fields) == $key) {
            return sprintf("%s as %s", $field, substr($field, strpos($field, '(') + 1, -1));
        } else {
            return sprintf("%s as %s, ", $field, substr($field, strpos($field, '(') + 1, -1));
        }
    }
}
