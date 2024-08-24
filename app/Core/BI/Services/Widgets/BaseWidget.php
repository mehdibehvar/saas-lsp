<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Entities\Widget;
use App\Core\BI\Services\Types\Structure;
use App\Core\User\Entities\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

abstract class BaseWidget
{
    protected string $period;
    protected Carbon $startDate;
    protected Carbon $endDate;

    public function __construct(
        protected Dashboard $dashboard,
        protected Widget $widget,
        protected Request $request,
        protected User $user,
    ) {
        $this->period = $this->request->get('period', 'day');
        [$this->startDate, $this->endDate] = $this->getDatePeriod($this->request->get('start_date'), $this->request->get('end_date'));

        if (method_exists($this, 'init')) {
            $this->init();
        }
    }

    abstract protected function structure(): Structure;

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

        if ($structure->getExtra()) {
            $transform = array_merge($transform, $structure->getExtra());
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

    private function getDatePeriod(string $startDate = null, string $endDate = null): array
    {
        $numberOfDay = $this->getNumberOfScale($this->period);
        $start = $startDate ? Carbon::parse($startDate) : now()->sub('day', $numberOfDay);
        $end = $endDate ? Carbon::parse($endDate) : now();

        return [$start->startOfDay(), $end->endOfDay()];
    }

    private function getNumberOfScale(string $period): int
    {
        return match ($period) {
            'month' => 365 + (int) verta()->format('L'),
            'day' => verta()->daysInMonth,
        };
    }

    protected function convertToModel(Collection|array $data, array $mapper): Collection
    {
        $collect = collect();
        foreach ($data as $item) {
            $object = [];
            foreach ($mapper as $key => $attribute) {
                if (is_callable($attribute)) {
                    $object[$key] = $attribute($item);
                } else {
                    $object[$key] = data_get($item, $attribute);
                }
            }
            $collect->push(collect($object));
        }

        return $collect;
    }
}
