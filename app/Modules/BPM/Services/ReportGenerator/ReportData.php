<?php

namespace Modules\BPM\Services\ReportGenerator;

use App\Utilities\Lang;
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

        $labels = [];
        foreach ($data as $task) {
            $labels[] = $this->labelGenerator->generateTest((array)$task, $this->reportData['label'], $this->reportData['value_grouping']);
        }

        $this->finialData = json_decode(json_encode($data), true);

        return [
            'labels' => $labels,
            'data' => $this->flattenMultiDimensionalArray($this->finialData),
        ];
    }

    public function labels()
    {
//        return $this->labelGenerator->generate($this->finialData, $this->reportData['label'], $this->reportData['value_grouping']);
    }

    public function type()
    {
        return $this->reportData['type'];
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
