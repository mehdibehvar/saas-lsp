<?php

namespace App\Core\BI\Services\Types;

use App\Core\BI\Services\Enums\ColorEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Pagination\Paginator;

class Listing extends BaseType
{
    private function buildColumn(string $type, array $data): array
    {
        return array_merge(['type' => $type], array_filter($data, fn ($value) => $value !== null));
    }

    private function validateNotEmpty(string $field, string $value, string $columnType): void
    {
        if (empty($value)) {
            throw new \InvalidArgumentException("$field is required for $columnType column.");
        }
    }

    public function makeImageColumn(string $src, string $alt): array
    {
        $this->validateNotEmpty('Src', $src, 'Image');
        $this->validateNotEmpty('Alt', $alt, 'Image');
        return $this->buildColumn('image', compact('src', 'alt'));
    }

    public function makeTextColumn(string $text): array
    {
        $this->validateNotEmpty('Text', $text, 'Text');
        return $this->buildColumn('text', compact('text'));
    }

    public function makeTitleSubtitleColumn(string $title, string $subtitle): array
    {
        $this->validateNotEmpty('Title', $title, 'TitleSubtitle');
        $this->validateNotEmpty('Subtitle', $subtitle, 'TitleSubtitle');
        return $this->buildColumn('title-subtitle', compact('title', 'subtitle'));
    }

    public function makeIconColumn(string $icon, ColorEnum $color): array
    {
        $this->validateNotEmpty('Icon', $icon, 'Icon');
        $color = $color->toVarName();
        return $this->buildColumn('icon', compact('icon', 'color'));
    }

    public function makeButtonColumn(string $title, string $icon, string $color, string $url): array
    {
        $this->validateNotEmpty('Title', $title, 'Button');
        $this->validateNotEmpty('Icon', $icon, 'Button');
        $this->validateNotEmpty('Color', $color, 'Button');
        $this->validateNotEmpty('URL', $url, 'Button');
        return $this->buildColumn('button', compact('title', 'icon', 'color', 'url'));
    }

    public function makeScoreColumn(string $score): array
    {
        $this->validateNotEmpty('Score', $score, 'Score');
        return $this->buildColumn('score', compact('score'));
    }

    public function makeRow(array ...$columns): self
    {
        $this->options['list'][] = $columns;
        return $this;
    }

    public function paginate(LengthAwarePaginator|Paginator $collection, string $url): self
    {
        $currentPage = $collection->currentPage();
        $this->nextPage($collection->hasMorePages() ? $url.'?page='.($currentPage + 1) : null);
        $this->pervPage($currentPage > 1 ? $url.'?page='.($currentPage - 1) : null);
        return $this;
    }

    public function nextPage(?string $url = null): self
    {
        $this->options['next_page'] = $url;
        return $this;
    }

    public function pervPage(?string $url = null): self
    {
        $this->options['perv_page'] = $url;
        return $this;
    }
}