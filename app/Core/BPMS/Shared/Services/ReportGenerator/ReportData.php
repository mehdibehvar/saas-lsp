<?php

namespace App\Core\BPMS\Shared\Services\ReportGenerator;

use App\Core\BPMS\Shared\Services\ReportGenerator\FieldExtractor;
use App\Core\BPMS\Shared\Services\ReportGenerator\LabelGenerator;
use Illuminate\Support\Facades\DB;

class ReportData
{
    private array $finialData = [];

    private FieldExtractor $fieldExtractor;
    private LabelGenerator $labelGenerator;

    public function __construct(private array $reportData)
    {
        $this->fieldExtractor = new FieldExtractor();
        $this->labelGenerator = new LabelGenerator();
    }

    public function buildData()
    {
        $data = DB::table(app($this->entity())->getTable())
            ->selectRaw($this->fieldExtractor->fields($this->reportData['field']))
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
        $data = $data->toArray();

        $this->finialData = json_decode(json_encode($data), true);

        return [
            $this->reportData['type'] => [
                'labels' => $this->labels($data),
                'colors' => $this->randomColor(count($data)),
                'data' => $this->flattenMultiDimensionalArray($this->finialData),
            ]
        ];
    }

    private function labels($data): array
    {
        $labels = [];
        foreach ($data as $task) {
            $labels[] = $this->labelGenerator->generateTest((array)$task, $this->reportData['label'], $this->reportData['value_grouping']);
        }

        return $labels;
    }


    private function valueGrouping(): ?string
    {
        return $this->reportData['value_grouping'];
    }

    private function entity()
    {
        return (new $this->reportData['entity'])::class;
    }

    private function groupBy()
    {
        return $this->reportData['group_by'];
    }

    private function flattenMultiDimensionalArray(array $array): array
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

    private function randomColor(int $count): array
    {
        $colors = [];
        foreach (range(1, $count) as $item) {
            $colors[] = '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
        }
        return $colors;
    }
}
