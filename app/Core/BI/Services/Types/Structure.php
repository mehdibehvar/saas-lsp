<?php

namespace App\Core\BI\Services\Types;

use App\Core\BI\Services\Contracts\WidgetFilterable;
use App\Core\BI\Services\Contracts\WidgetSelectable;
use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Widgets\BaseWidget;
use Illuminate\Support\Arr;

class Structure extends BaseType
{
    private array $extra = [];

    public function __construct(private BaseWidget $widget)
    {
    }

    public function make(string $type, string $method, string $title = null, bool $load = true): self
    {
        if ($this->hasTab()) {
            $this->options[] = compact('type', 'method', 'title', 'load');

            return $this;
        }

        $this->options = compact('type', 'method', 'title', 'load');

        return $this;
    }

    public function addButton(string $url, ColorEnum $color, string $type = 'href', string $title = null): self
    {
        $color = $color->toCssName();

        $this->extra['buttons'][] = compact('url', 'type', 'color', 'title');

        return $this;
    }

    public function addTitle(string $title): self
    {
        $this->extra['title'] = $title;

        return $this;
    }

    public function getStructureByMethod(string $method = null): void
    {
        $structure = $this->options;

        if (! $this->hasTab()) {
            $structure = [$structure];
        }

        if ($method) {
            $methodExistInStructure = $this->methodExistInStructure($method);
            if (! $methodExistInStructure) {
                $structure = [['method' => $method]];
            } else {
                $structure = $methodExistInStructure;
                $structure['load'] = true;
                $structure = [$structure];
            }
        }
        $this->options = $structure;
    }

    public function hasTab(): bool
    {
        return $this->widget instanceof WidgetTabable;
    }

    public function hasFilter(): bool
    {
        return $this->widget instanceof WidgetFilterable;
    }

    public function hasSelect(): bool
    {
        return $this->widget instanceof WidgetSelectable;
    }

    public function getSelectOption(): array
    {
        if ($this->hasSelect()) {
            return $this->widget->selectOption()->toArray();
        }

        return [];
    }

    public function methodExistInStructure(string $method): mixed
    {
        return Arr::first($this->options, fn ($item) => $item['method'] === $method);
    }

    public function getExtra(): array
    {
        return $this->extra;
    }
}