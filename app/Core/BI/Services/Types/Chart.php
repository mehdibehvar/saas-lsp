<?php

namespace App\Core\BI\Services\Types;

use App\Core\BI\Services\Enums\ColorEnum;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class Chart extends BaseType
{
    private array $datasets = [];
    private array $yaxis = [];

    public function __construct()
    {
        $colors = ColorEnum::shuffle();
        $this->options = [
            'chart' => [
                'type' => 'line',
                'height' => 380,
                'width' => '100%',
                'toolbar' => [
                    'show' => false,
                ],
                'stacked' => false,
                'zoom' => [
                    'enabled' => true,
                ],
                'fontFamily' => 'iransansx-fanum',
                'foreColor' => '#373d3f',
//                'locales' => ["fa_local"],
//                'defaultLocale' => 'fa',
            ],

            'plotOptions' => [
                'bar' => [
                    'horizontal' => false,
                ],
            ],

            'colors' => $colors,

            'series' => [],

            'dataLabels' => [
                'enabled' => false
            ],

            'labels' => [],

            'title' => [
                'text' => [],
                'align' => 'center'
            ],

            'subtitle' => [
                'text' => '',
                'align' => 'center',
            ],

            'xaxis' => [
                'categories' => [],
            ],

            'yaxis' => [],

            'grid' => [
                'xaxis' => [
                    'lines' => [
                        'show' => false
                    ]
                ],
                'yaxis' => [
                    'lines' => [
                        'show' => false,
                    ],
                ],
            ],

            'markers' => [
                'size' => 4,
//                'colors' => [],
                'strokeColors' => "#fff",
                'strokeWidth' => 2,
                'strokeOpacity' => 0.9,
                'strokeDashArray' => 0,
                'fillOpacity' => 1,
                'shape' => "circle",
                'radius' => 3,
                'showNullDataPoints' => true,
                'hover' => [
                    'size' => 7,
                ],
            ],

            'stroke' => [
                'curve' => 'smooth',
                'show' => true,
                'width' => 4,
//                'colors' => []
            ],

            'legend' => [
                'show' => true,
                'position' => 'bottom',
                'horizontalAlign' => 'center',
                'fontSize' => '14px',
                'markers' => [
                    'width' => 12,
                    'height' => 12,
                    'strokeWidth' => 0,
                    'strokeColor' => '#fff',
                    'fillColors' => 'undefined',
                    'radius' => 12,
                    'offsetX' => 8,
                    'offsetY' => 0
                ],
                'itemMargin' => [
                    'horizontal' => 16,
                    'vertical' => 14
                ],
                'onItemClick' => [
                    'toggleDataSeries' => true
                ],
                'onItemHover' => [
                    'highlightDataSeries' => true
                ],
            ],
        ];
    }

    public function setTitle(string $title): self
    {
        $this->setOption([
            'title' => [
                'text' => $title,
            ],
        ]);

        return $this;
    }

    public function setSubtitle(string $subtitle): self
    {
        $this->setOption([
            'subtitle' => [
                'text' => $subtitle,
            ],
        ]);

        return $this;
    }

    private function setType(?string $type = null): void
    {
        $this->setOption([
            'chart' => [
                'type' => $type,
            ],
        ]);
    }

    public function setColors(array $colors): self
    {
        $this->setOption([
            'colors' => $colors,
        ]);

        return $this;
    }

    public function setLabels(array $labels): self
    {
        $this->setOption([
            'labels' => $labels,
        ]);

        $this->xaxis($labels);

        return $this;
    }

    private function setSeries(array $series): void
    {
        $this->setOption([
            'series' => $series,
        ]);
        if ($this->yaxis) {
            $this->setOption([
                'yaxis' => $this->yaxis,
            ]);
        }
    }

    public function setDataset(string $name, string $type, array|Collection $data, ColorEnum $color = ColorEnum::Success): self
    {
        if ($data instanceof Collection) {
            $data = $data->toArray();
        }

        if (in_array($type, ['donut', 'pie'])) {
            $this->setType($type);
            $this->setSeries($data);
            return $this;
        }

        $this->yaxis($name, $color);
        $color = $color->value;
        $dataset = compact('name', 'type', 'data', 'color');

        $this->datasets[] = $dataset;

        $this->setSeries($this->datasets);

        return $this;
    }

    public function isStacked(): self
    {
        $this->setOption([
            'chart' => [
                'stacked' => true,
            ],
        ]);

        return $this;
    }

    public function withToolbar(): self
    {
        $this->setOption([
            'chart' => [
                'toolbar' => [
                    'show' => true,
                ],
            ],
        ]);

        return $this;
    }

    public function isGridX(): self
    {
        $this->setOption([
            'xaxis' => [
                'lines' => [
                    'show' => true
                ]
            ],
        ]);

        return $this;
    }

    public function isGridY(): self
    {
        $this->setOption([
            'yaxis' => [
                'lines' => [
                    'show' => true,
                ],
            ],
        ]);

        return $this;
    }

    public function yaxis(string $name, ColorEnum $color): self
    {
        $this->yaxis[] = [
            'seriesName' => $name,
            'axisTicks' => [
                'show' => true,
            ],
            'axisBorder' => [
                'show' => true,
                'color' => $color->value
            ],
            'labels' => [
                'style' => [
                    'colors' => $color->value,
                ]
            ],
            'title' => [
                'text' => $name,
                'style' => [
                    'color' => $color->value,
                ]
            ],
            'tooltip' => [
                'enabled' => true
            ]
        ];

        return $this;
    }

    public function xaxis(array $labels): self
    {
        $this->setOption([
            'xaxis' => [
                'categories' => $labels,
            ],
        ]);

        return $this;
    }

    public function withLabels(): self
    {
        $this->setOption([
            'dataLabels' => [
                'enabled' => true
            ],
        ]);

        return $this;
    }

    public function legendPosition(string $position): self
    {
        $this->setOption([
            'legend' => [
                'show' => true,
                'position' => $position,
            ],
        ]);

        return $this;
    }
}