<?php

namespace Modules\BPM\Services\ReportGenerator;

use App\Utilities\Lang;
use Illuminate\Support\Facades\DB;

class ReportData
{
    private array $finialData = [];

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
            ->get();

        $data->groupBy(function ($data) {
            return match ($this->valueGrouping()) {
                'daily' => \Carbon\Carbon::parse($data->created_at)->format('Y-m-d'),
                'weekly' => \Carbon\Carbon::parse($data->created_at)->format('W'),
                'monthly' => \Carbon\Carbon::parse($data->created_at)->format('F'),
                'yearly' => \Carbon\Carbon::parse($data->created_at)->format('Y'),
            };
        });

        $this->finialData = json_decode(json_encode($data), true);

        return $this->flattenMultiDimensionalArray($this->finialData);
    }

    public function labels()
    {
        $labels = explode(',', $this->reportData['labels']);

        $foundLabel = [];
        foreach ($labels as $label) {
            if (str_contains($label, '=')) {
                [$labelKey, $modelAndColumn] = explode('=', $label);

                $foundLabel[] = $this->getValueFromVar($modelAndColumn);
            } else {
                $index = 0;
                foreach ($this->finialData as $data) {
                    $foundLabel[$index] = Lang::toPersian(verta($data['created_at'])->format($this->valueGroupingAsPersianDateFormat()));
                    $index++;
                }
            }
        }

        return $foundLabel;
    }


    private function valueGrouping(): ?string
    {
        return $this->reportData['value_grouping'];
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

    private function addFieldWithParentheses(array $fields, mixed $key, string $field): string
    {
        if (str_contains($field, ':') and array_key_last($fields) == $key) {
            [$column, $jsonKey] = explode(':', substr($field, strpos($field, '(') + 1, -1));
            $aggregateFunction = substr($field, 0, strpos($field, '('));
            return '' . $aggregateFunction . '(JSON_EXTRACT(' . $column . ', "$.' . $jsonKey . '")) as ' . $jsonKey . '';
        }
        if (str_contains($field, ':') and array_key_last($fields) != $key) {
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

    public function flattenMultiDimensionalArray(array $array): array
    {
        $flattenedArray = [];
        $index = 0;
        foreach ($array as $anotherArray) {
            foreach ($anotherArray as $key => $value) {
                if ($key == 'created_at') {
                    continue;
                }
                $flattenedArray[$index] = $value;
                $index++;
            }
        }

        return $flattenedArray;
    }
}
