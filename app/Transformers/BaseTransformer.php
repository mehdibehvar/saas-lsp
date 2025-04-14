<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Transformers;

use BackedEnum;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use League\Fractal\Manager;
use League\Fractal\Pagination\IlluminatePaginatorAdapter;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use League\Fractal\Scope;
use League\Fractal\TransformerAbstract;

class BaseTransformer extends TransformerAbstract
{
    protected array $excludes = [];

    protected array $fieldSets = [];

    protected array $blackListFields = [];

    protected array $additionalFields = [];

    protected array $fieldsTransformer = [];

    /**
     * List of resources possible to include.
     */
    protected array $availableIncludes = [];

    /**
     * Include resources without needing it to be requested.
     */
    protected array $defaultIncludes = [];

    protected array $defaultWithCounts = [];

    protected array $hiddenFieldsInTransformMany = [
        'description',
        'body',
        'article',
        'content',
    ];

    protected array $hiddenFieldsInTransformOne = [];

    protected array $pushedData = [];

    protected bool $isTransformMany = false;

    private Manager $manager;

    private array $defaultTransformer = [
        'created_at'       => DateTimeTransformer::class,
        'updated_at'       => DateTimeTransformer::class,
        'deleted_at'       => DateTimeTransformer::class,
        'completed_at'     => DateTimeTransformer::class,
        'visited_at'       => DateTimeTransformer::class,
        'expires_at'       => DateTimeTransformer::class,
        'deadline'         => DateTimeTransformer::class,
        'due_date'         => DateTimeTransformer::class,
        'description'      => LongTextTransformer::class,
        'text'             => LongTextTransformer::class,
        'caption'          => LongTextTransformer::class,
        'body'             => LongTextTransformer::class,
        'article'          => LongTextTransformer::class,
        'content'          => LongTextTransformer::class,
        'long_description' => LongTextTransformer::class,
        'amount'           => PriceTransformer::class,
        'price'            => PriceTransformer::class,
        'price_percent'    => PriceTransformer::class,
        'final_price'      => PriceTransformer::class,
        'total_price'      => PriceTransformer::class,
    ];

    private array $defaultTypeTransformer = [
        Date::class                       => DateTimeTransformer::class,
        'date'                            => DateTimeTransformer::class,
        \DateTime::class                  => DateTimeTransformer::class,
        'datetime'                        => DateTimeTransformer::class,
        Carbon::class                     => DateTimeTransformer::class,
        'carbon'                          => DateTimeTransformer::class,
        \Illuminate\Support\Carbon::class => DateTimeTransformer::class,
    ];

    public function __construct(
        protected Request $request
    ) {
        $this->manager = new Manager();
        $this->manager->setSerializer(new CustomArraySerializer());

        $this->manager->parseExcludes($request->get('excludes', $this->excludes));

        $this->manager->parseIncludes($request->get('includes', $this->defaultIncludes));

        if ($request->filled('field_sets')) {
            $this->hiddenFieldsInTransformOne  = [];
            $this->hiddenFieldsInTransformMany = [];
            $this->manager->parseFieldsets(json_decode($request->get('field_sets'), true));
        } elseif (!empty($this->fieldSets)) {
            $this->manager->parseFieldsets($this->fieldSets);
        }
    }

    /**
     * Turn this item object into a generic array.
     *
     * @param mixed $model
     *
     * @return array
     */
    public function transform($model): null|array|Collection
    {
        $data = $model;
        if ($model instanceof Model) {
            // single model without relations
            $data = array_merge($model->attributesToArray(), $model->relationsToArray());
            $data = $this->ignoreBlackList($data);

            foreach ($data as $name => $value) {
                if (null === $value) {
                    continue;
                }

                $data[$name] = $this->transformField($model, $name);
            }
        }

        if (!\is_array($data) && null !== $data) {
            $data = [$data];
        }

        foreach ($this->pushedData as $key => $value) {
            $data[$key] = $value;
        }

        return $this->addVirtuals($data, $model);
    }

    public function getResourceKey($model, ?string $resourceKey = null): ?string
    {
        // if($model instanceof Collect)
        if (\is_object($model) && null === $resourceKey) {
            if ($model instanceof Model) {
                $resourceKey = $model->getTable();
            } elseif ($model instanceof Paginator) {
                return $this->getResourceKey($model->getCollection()->first(), $resourceKey);
            } elseif ($model instanceof SupportCollection) {
                return $this->getResourceKey($model->first(), $resourceKey);
            } else {
                $resourceKey = (new \ReflectionClass($model))->getShortName();
            }
        }

        return $resourceKey;
    }

    public function transformOne($model, ?string $resourceKey = null): Scope
    {
        $resource = $this->item($model, $this, $this->getResourceKey($model, $resourceKey));

        return $this->manager->createData($resource);
    }

    public function transformMany($model, ?string $resourceKey = null): Scope
    {
        $resource              = $this->collection($model, $this, $this->getResourceKey($model, $resourceKey));
        $this->isTransformMany = true;

        return $this->manager->createData($resource);
    }

    public function getDefaultIncludes(): array
    {
        return $this->defaultIncludes;
    }

    public function getDefaultWithCounts(): array
    {
        return $this->defaultWithCounts;
    }

    public function setDefaultExclude(array $defaultExclude): self
    {
        $this->excludes = $defaultExclude;

        return $this;
    }

    public function pushKeyValue(string $key, mixed $value, ?self $transformer = null): self
    {
        if (($value instanceof Model || $value instanceof \Illuminate\Database\Eloquent\Collection) && !$transformer) {
            throw new \Exception('transformer must passed.');
        }

        if ($transformer && $value instanceof Model) {
            $value = $transformer->transformOne($value)->toArray();
        } elseif ($transformer && $value instanceof \Illuminate\Database\Eloquent\Collection) {
            $value = $transformer->transformMany($value)->toArray();
        } elseif (is_iterable($value)) {
            foreach ($value as $index => $item) {
                if ($item instanceof Model) {
                    if (!$transformer) {
                        throw new \Exception('transformer must passed.');
                    }
                    $value[$index] = $transformer->transformOne($item)->toArray();
                } elseif (\is_array($item)) {
                    if ($transformer) {
                        $value[$index] = $transformer->transformField((object) $item, $index);
                    } else {
                        $value[$index] = $this->transformField((object) $item, $index);
                    }
                }
            }
        } elseif (isset($value) && \is_array($value)) {
            if ($transformer) {
                $value = $transformer->transformField((object) $value, $key);
            } else {
                $value = $this->transformField((object) $value, $key);
            }
        }

        $this->pushedData[$key] = $value;

        return $this;
    }

    protected function item($data, $transformer, ?string $resourceKey = null): Item
    {
        if (!empty($transformer->hiddenFieldsInTransformOne) && $data instanceof Model) {
            $data->setHidden($transformer->hiddenFieldsInTransformOne);
        }

        return parent::item($data, $transformer, $resourceKey);
    }

    protected function collection($data, $transformer, ?string $resourceKey = null): Collection
    {
        if ($data instanceof LengthAwarePaginator) {
            $resource = $this->collection($data->getCollection(), $transformer, $resourceKey);

            return $resource->setPaginator(new IlluminatePaginatorAdapter($data));
        }

        if (!empty($transformer->hiddenFieldsInTransformMany) && $data instanceof \Illuminate\Database\Eloquent\Collection) {
            $data = $data->setHidden($transformer->hiddenFieldsInTransformMany);
        }

        return parent::collection($data, $transformer, $resourceKey);
    }

    public function transformEmptyModel(Model $data): array
    {
        $transform = [];
        foreach ($data->getCasts() as $field => $castClass) {
            if (!class_exists($castClass)) {
                continue;
            }

            if (is_subclass_of($castClass, BackedEnum::class)) {
                $transform[$field] = (new EnumTransformer($this->request))->transformEnum($castClass);
            }
        }

        return $transform;
    }

    protected function transformField($model, string $name)
    {
        $fieldData = $model->{$name};

        if (isset($this->fieldsTransformer[$name])) {
            return (new $this->fieldsTransformer[$name]($this->request))->withTransformType($this->isTransformMany)->transformOne($fieldData);
        }
        if (isset($this->defaultTransformer[$name])) {
            return (new $this->defaultTransformer[$name]($this->request))->withTransformType($this->isTransformMany)->transformOne($fieldData);
        }
        if (isset($this->defaultTypeTransformer[\gettype($model->{$name})])) {
            return (new $this->defaultTypeTransformer[\gettype($model->{$name})]($this->request))->withTransformType($this->isTransformMany)->transformOne($fieldData);
        }
        if (\is_object($model->{$name}) && isset($this->defaultTypeTransformer[\get_class($model->{$name})])) {
            return (new $this->defaultTypeTransformer[\get_class($model->{$name})]($this->request))->withTransformType($this->isTransformMany)->transformOne($fieldData);
        }
        if ($model->hasCast($name) && str_contains($model->getCasts()[$name], 'Enum')) {
            return (new EnumTransformer($this->request))->withTransformType($this->isTransformMany)->transformOne($fieldData);
        }

        return $fieldData;
    }

    private function ignoreBlackList(array &$data): array
    {
        foreach ($data as $name => $value) {
            if (\in_array($name, $this->blackListFields, true)) {
                unset($data[$name]);

                continue;
            }
        }

        return $data;
    }

    private function addVirtuals(?array &$data, $model): array
    {
        if (empty($data)) {
            return [];
        }

        foreach ($this->additionalFields as $name) {
            $methodName = 'add' . Str::studly($name);
            if (!method_exists($this, $methodName)) {
                throw new \Exception('Method `' . $methodName . '` not found!');
            }
            $data[$name] = $this->{$methodName}($model);
        }

        return $data;
    }

    private function withTransformType(bool $isMany): self
    {
        $this->isTransformMany = $isMany;

        return $this;
    }
}
