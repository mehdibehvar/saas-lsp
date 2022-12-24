<?php

namespace Modules\BPM\Processors;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ReportGenerator
{
    public function __construct(private array $reportData)
    {
    }

    public function generate()
    {
        dd($this->buildData());
    }

    public function labels(): array
    {
        return [];
    }

    private function buildData()
    {
        $query = $this->entity();

        $query->select($this->fields(), DB::raw("{$this->reportData['function']}(*)"));

        return $query->get()->groupBy(function ($data) {
            if ($this->reportData['value_grouping'] == 'daily') {
                return \Carbon\Carbon::parse($data->created_at)->format('Y-m-d');
            }

            if ($this->reportData['value_grouping'] == 'weekly') {
                return \Carbon\Carbon::parse($data->created_at)->format('W');
            }

            if ($this->reportData['value_grouping'] == 'monthly') {
                return \Carbon\Carbon::parse($data->created_at)->format('F');
            }

            if ($this->reportData['value_grouping'] == 'yearly') {
                return \Carbon\Carbon::parse($data->created_at)->format('Y');
            }
        })->groupBy(function ($data) {
            return $this->reportData['group_by'];
        });
    }

    private function type()
    {
        return $this->reportData['type'];
    }

    private function entity(): Builder
    {
        return (new $this->reportData['entity'])::query();
    }

    private function fields(): array
    {
        return explode(',', $this->reportData['field']);
    }

    private function groupBy()
    {
        return $this->reportData['group_by'];
    }
}
