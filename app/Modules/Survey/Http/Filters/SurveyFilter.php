<?php

namespace Modules\Survey\Http\Filters;

use App\Modules\Survey\Entities\Survey;
use App\Modules\Survey\Enums\SurveyStatus;
use Core\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;
use Modules\CMS\Enums\PostStatus;

class SurveyFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Survey::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            $query->where('title', 'LIKE', "%$searchKey%")
                ->orWhere('slug', 'LIKE', "%$searchKey%")
                ->orWhere('content', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function byType(string $type = null)
    {
        /*if (empty($type) || is_null(SurveyType::tryFrom($type)))
            //$this->query->where('type', '!=', SurveyType::Page->value);
        else
            $this->query->where('type', $type);
        return $this;*/
    }

    public function byStatus(string $status = null): static
    {
        if (!is_null($status) and !is_null(SurveyStatus::tryFrom($status)))
            $this->query->where('status', $status);
        if ($status != PostStatus::Trash->value)
            $this->query->where('status', '!=', PostStatus::Trash->value);
        return $this;
    }

    public function byMultipleStatus(array $multipleStatus = null): static
    {
        if (!is_null($multipleStatus))
            $this->query->whereIn('status', $multipleStatus);
        return $this;
    }

    public function latest(): static
    {
        $this->query->latest();
        return $this;
    }

    public function select(string|array $columns = '*'): static
    {
        $this->query->select($columns);
        return $this;
    }

    public function where(string $column, string $condition, string $target): static
    {
        $this->query->where($column, $condition, $target);
        return $this;
    }

    public function orderBy(string $column, string $order = 'asc'): static
    {
        $this->query->orderBy($column, $order);
        return $this;
    }

    public function between(string $column, string $start = null, string $end = null): static
    {
        if (!empty($start))
            $this->query->where($column, '>=', $start);
        if (!empty($end))
            $this->query->where($column, '<=', $end);
        return $this;
    }
}
