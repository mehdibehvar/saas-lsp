<?php

namespace App\Core\BI\Services;

use Carbon\Carbon;
use Hekmatinasser\Verta\Verta;
use Illuminate\Support\Collection;

class PeriodicWidgetMaker
{
    private Collection $periods;

    public function __construct(private Carbon $startDate, private Carbon $endDate, private string $period)
    {
        $this->periods = collect();
        $this->generatePeriods();
    }

    protected function generatePeriods(): void
    {
        $currentDateTime = $this->startDate->clone()->startOf('day');

        while ($currentDateTime->lte($this->endDate->clone()->startOf('day'))) {
            $georgianDate = $currentDateTime->copy();
            $jalaliDate = verta($georgianDate);
            $this->periods->push([
                'georgian_date' => $georgianDate->format('Y-m-d'),
                'jalali_date' => $jalaliDate->format('Y-m-d'),
                'jalali_month' => $jalaliDate->format('Y-m'),
            ]);

            $currentDateTime->add(1, 'day');
        }
    }

    public function getPeriods(): Collection
    {
        return $this->periods;
    }

    public function makeLabels(string $displayFormat): array
    {
        $data = $this->periods;

        if ($this->period === 'month') {
            return $this->periods->groupBy(fn ($item) => $item['jalali_month'])->map(function ($item, $key) use ($displayFormat) {
                return Verta::parse($key)->format($displayFormat);
            })->values()->toArray();
        }
        return $data->pluck('jalali_date')->map(function ($item) use ($displayFormat) {
            return Verta::parse($item)->format($displayFormat);
        })->values()->toArray();
    }

    public function makeData(Collection $collection): Collection
    {
        $data = $this->periods->map(function ($item) use ($collection) {
            $value = 0;
            if ($collection->where('date', $item['georgian_date'])->first()) {
                $value = $collection->where('date', $item['georgian_date'])->sum('value');
            }
            $item['value'] = $value;

            return $item;
        });

        if ($this->period === 'month') {
            $data = $data->groupBy(fn ($item) => $item['jalali_month'])->map(function ($item) {
                return [
                    'value' => $item->pluck('value')->sum()
                ];
            })->values();
        }

        return $data->pluck('value');
    }
}
