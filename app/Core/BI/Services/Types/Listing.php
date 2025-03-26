<?php

namespace App\Core\BI\Services\Types;

use App\Core\BI\Services\Enums\ColorEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Pagination\Paginator;

class Listing extends BaseType
{
    public function makeRow(array ...$columns)
    {
        $this->options['list'][] = $columns;
        return $this;
    }

    public function makeImageColumn(string $src, string $alt): array
    {
        $type = 'image';
        return compact('type', 'src', 'alt');
    }

    public function makeTextColumn(string $text): array
    {
        $type = 'text';
        return compact('type', 'text');
    }

    public function makeTitleSubtitleColumn(string $title, string $subtitle): array
    {
        $type = 'title-subtitle';
        return compact('type', 'title', 'subtitle');
    }

    public function makeIconColumn(string $icon, ColorEnum $color): array
    {
        $type = 'icon';
        $color = $color->toVarName();
        return compact('type', 'icon', 'color');
    }

    public function makeButtonColumn(string $title, string $icon, string $color, string $url): array
    {
        $type = 'button';
        return compact('type', 'title', 'icon', 'color', 'url');
    }

    public function makeScoreColumn(string $score): array
    {
        $type = 'score';
        return compact('type', 'score');
    }

    public function paginate(LengthAwarePaginator|Paginator $model, string $url): void
    {
        $currentPage = $model->currentPage();

        $this->nextPage($model->hasMorePages() ? $url.'?page='.($currentPage + 1) : null);
        $this->pervPage($currentPage > 1 ? $url.'?page='.($currentPage - 1) : null);
    }

    public function nextPage(string $url = null): self
    {
        $this->options['next_page'] = $url;

        return $this;
    }

    public function pervPage(string $url = null): self
    {
        $this->options['perv_page'] = $url;

        return $this;
    }
}