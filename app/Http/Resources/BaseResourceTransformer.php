<?php

namespace App\Http\Resources;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;

/**
 * @property-read Request $request
 */
abstract class BaseResourceTransformer
{
    protected object $resource;

    public function __construct(
        protected Request $request,
        array|object      $resource
    ) {
        if (is_array($resource)) {
            $resource = (object)$resource;
        }
        $this->resource = $resource;
    }

    abstract public function transform(): array;

    public function resolve(): object
    {
        return (object)$this->transform();
    }

    public function __get(string $name): mixed
    {
        if (property_exists($this, $name)) {
            return $this->{$name};
        }
        return $this->resource->{$name};
    }

    public function __call(string $name, array $arguments)
    {
        if (method_exists($this, $name)) {
            $this->{$name}($arguments);
        }
        return $this->resource->{$name}(...$arguments);
    }

    public static function collection(
        Request                               $request,
        Collection|LengthAwarePaginator|array $data
    ): Collection|LengthAwarePaginator {
        if (is_array($data)) {
            $data = new Collection($data);
        }
        $transformed = $data->map(fn ($item) => (new static($request, $item))->resolve());

        return $data instanceof LengthAwarePaginator
            ? $data->setCollection($transformed)
            : $transformed;
    }

    public static function make(Request $request, object|null $data): object|null
    {
        if (null === $data) {
            return null;
        }
        return (new static($request, $data))->resolve();
    }
}
