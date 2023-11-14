<?php

namespace App\Http\Resources;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Nwidart\Modules\Collection;

abstract class BaseResourceTransformer
{
    public function __construct(
        protected Request $request,
        protected Model $resource,
    )
    {
    }

    abstract public function toArray($request): array;

    public function resolve(): object
    {
        return (object) $this->toArray(request());
    }

    public function __get(string $name): mixed
    {
        return $this->resource->{$name};
    }

    protected function relationLoaded(string $relation): bool
    {
        return $this->resource->relationLoaded($relation);
    }

    public static function collection(Request $request, Collection $data)
    {
        $transformed = $data->map(fn ($item) => (new static($request, $item))->resolve());

        return $data instanceof LengthAwarePaginator
            ? $data->setCollection($transformed)
            : $transformed;
    }

    public static function create(Request $request, $data): object
    {
        return (new static($request, $data))->resolve();
    }
}
