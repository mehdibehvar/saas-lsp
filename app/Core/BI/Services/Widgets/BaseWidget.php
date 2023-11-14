<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Entities\Widget;
use App\Core\BI\Services\Types\StructureType;
use Carbon\Carbon;
use Illuminate\Http\Request;

abstract class BaseWidget
{
    protected string $period;
    protected Carbon $startDate;
    protected Carbon $endDate;

    public function __construct(protected Widget $widget, protected Request $request)
    {
        $this->period = $this->request->get('period', 'day');
        [$startDate, $endDate] = $this->getDatePeriod();
        $this->startDate = $this->request->get('start_date', $startDate);
        $this->endDate = $this->request->get('end_date', $endDate);

        if (method_exists($this, 'init')) {
            $this->init();
        }
    }

    abstract protected function structure(): StructureType;

    public function getStructure(?string $method = null): array
    {
        $structure = $this->structure();

        $structure->getStructureByMethod($method);

        return $structure->getOptions();
    }

    public function transform(array $data, ?string $method = null): array
    {
        $structure = $this->structure();

        if ($method && $structure->hasTab() && ! $structure->methodExistInStructure($method)) {
            return $data[0];
        }

        if ($structure->hasTab()) {
            $transform['has_tab'] = true;
            $transform['tabs'] = $data;
        } else {
            $transform['has_tab'] = false;
            $transform = $data[0];
        }

        if ($structure->hasFilter()) {
            $transform['has_filter'] = true;
        }

        if (property_exists($this, 'titleTab')) {
            $transform['title'] = $this->titleTab;
        }

        return $transform;
    }

    protected function getPeriodDateFormat(): string
    {
        return match ($this->period) {
            'month' => "date_format(created_at,'%Y-%m-%d')",
            'day' => "date_format(created_at,'%Y-%m-%d')",
        };
    }

    public function getDisplayFormat(): string
    {
        return match ($this->period) {
            'month' => '%B %Y',
            'day' => '%d %B',
        };
    }

    private function getDatePeriod(): array
    {
        $numberOfDay = $this->getNumberOfScale($this->period);
        $start = now()->sub('day', $numberOfDay);
        $end = now();

        return [$start, $end];
    }

    private function getNumberOfScale(string $period): int
    {
        return match ($period) {
            'month' => 365 + (int) verta()->format('L'),
            'day' => verta()->daysInMonth,
        };
    }
}