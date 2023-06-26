<?php

namespace App\Core\BPMS\Shared\Services\ReportGenerator;

use App\Core\General\Utilities\Lang;
use BPM\Shared\Entities\Task;

class LabelGenerator
{
    public function generateTest(array $task, $label, string $valueGrouping): ?string
    {
        if ($label == 'created_at') {
            return $this->handleCreatedAtFieldTest($task, $valueGrouping);
        }

        if (str_contains($label, '=')) {
            [$labelKey, $modelAndColumn] = explode('=', $label);
            return $this->getValueFromVarTest($task['id'], $labelKey, $modelAndColumn);
        }

        return null;
    }

    private function handleCreatedAtFieldTest(array $chartData, string $valueGrouping): string
    {
        $persianDatetimeFormat = $this->valueGroupingAsPersianDateFormat($valueGrouping);
        return Lang::toPersian(verta($chartData['created_at'])->format($persianDatetimeFormat));
    }

    private function getValueFromVarTest($taskId, string $labelKey, string $modelAndColumn): string
    {
        [$model, $column] = explode('->', $modelAndColumn);

        return $model::find(Task::find($taskId)->{$labelKey})->{$column};
    }

    public function generate(array $chartData, string $label, string $valueGrouping): ?array
    {
        if ($label == 'created_at') {
            return $this->handleCreatedAtField($chartData, $valueGrouping);
        }

        if (str_contains($label, '=')) {
            [$labelKey, $modelAndColumn] = explode('=', $label);

            return $this->getValueFromVar($modelAndColumn);
        }

        return null;
    }

    private function handleCreatedAtField(array $chartData, string $valueGrouping): array
    {
        $persianDatetimeFormat = $this->valueGroupingAsPersianDateFormat($valueGrouping);
        $labels = [];
        $index = 0;

        foreach ($chartData as $data) {
            $labels[$index] = Lang::toPersian(verta($data['created_at'])->format($persianDatetimeFormat));
            $index++;
        }

        return $labels;
    }

    private function getValueFromVar(string $modelAndColumn)
    {
        [$model, $column] = explode('->', $modelAndColumn);

        return $model::find(5)->{$column};
    }

    public function valueGroupingAsPersianDateFormat(string $valueGrouping): string
    {
        return match ($valueGrouping) {
            'daily', 'weekly' => '%d',
            'monthly' => '%B',
            'yearly' => '%Y',
        };
    }
}
