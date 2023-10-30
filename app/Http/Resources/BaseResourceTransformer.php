<?php

namespace App\Http\Resources;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

abstract class BaseResourceTransformer
{
    public function __construct(protected Model $resource)
    {
    }

    abstract public function toArray($request): array;

    public function resolve(): object
    {
        return (object) $this->toArray(request());
    }

    public function __get(string $name)
    {
        return $this->resource->{$name};
    }

    protected function relationLoaded(string $relation): bool
    {
        return $this->resource->relationLoaded($relation);
    }

    public static function collection($data)
    {
        $transformed = $data->map(fn ($item) => (new static($item))->resolve());

        return $data instanceof LengthAwarePaginator
            ? $data->setCollection($transformed)
            : $transformed;
    }
}