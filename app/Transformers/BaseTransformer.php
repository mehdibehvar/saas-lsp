<?php

namespace App\Transformers;

use App\Core\Attachment\Entities\Attachment;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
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
    private Manager $manager;
    protected array $excludes         = [];
    protected array $fieldSets        = [];
    protected array $blackListFields  = [];
    protected array $additionalFields = [];
    private array $defaultTransformer = [
        'created_at'   => DateTimeTransformer::class,
        'updated_at'   => DateTimeTransformer::class,
        'deleted_at'   => DateTimeTransformer::class,
        'completed_at' => DateTimeTransformer::class,
        'visited_at'   => DateTimeTransformer::class,
        'thumbnail'    => ImageTransformer::class,
        'profile'      => ImageTransformer::class,
        'avatar'       => ImageTransformer::class,
        'img'          => ImageTransformer::class,
        'image'        => ImageTransformer::class,
        'banner'       => ImageTransformer::class,
        'description'  => LongTextTransformer::class,
        'body'         => LongTextTransformer::class,
        'article'      => LongTextTransformer::class,
        'content'      => LongTextTransformer::class,
    ];

    private array $defaultTypeTransformer = [
        Date::class                       => DateTimeTransformer::class,
        'date'                            => DateTimeTransformer::class,
        DateTime::class                   => DateTimeTransformer::class,
        'datetime'                        => DateTimeTransformer::class,
        Carbon::class                     => DateTimeTransformer::class,
        'carbon'                          => DateTimeTransformer::class,
        \Illuminate\Support\Carbon::class => DateTimeTransformer::class,
        Attachment::class                 => ImageTransformer::class,
        'core_attachments'                => ImageTransformer::class,
    ];

    protected array $fieldsTransformer = [];

    /**
     * List of resources possible to include
     *
     * @var array
     */
    protected array $availableIncludes = [];

    /**
     * Include resources without needing it to be requested.
     */
    protected array $defaultIncludes = [];

    protected array $hiddenFieldsInTransformMany = [
        'description',
        'body',
        'article',
        'content',
    ];
    protected array $hiddenFieldsInTransformOne  = [];

    public function __construct(protected Request $request)
    {
        $this->manager = new Manager();
        $this->manager->setSerializer(new CustomDataArraySerializer());

        $this->manager->parseExcludes($request->get('excludes', $this->excludes));

        $this->manager->parseIncludes($request->get('includes', $this->defaultIncludes));

        if ($request->filled('field_sets')) {
            $this->hiddenFieldsInTransformOne  = [];
            $this->hiddenFieldsInTransformMany = [];
            $this->manager->parseFieldsets(json_decode($request->get('field_sets'), true));
        } else if (!empty($this->fieldSets)) {
            $this->manager->parseFieldsets($this->fieldSets);
        }
    }

    /**
     * Turn this item object into a generic array
     *
     * @return array
     */
    public function transform($model): array | Collection | null
    {
        $data = $model;
        if ($model instanceof Model) {
            // single model without relations
            $data = $model->attributesToArray();
            $data = $this->ignoreBlackList($data);

            foreach ($data as $name => $value) {
                if (is_null($value)) {
                    continue;
                }

                $data[$name] = $this->transformField($model, $name);
            }
        }

        if (!is_array($data) && !is_null($data)) {
            $data = [$data];
        }

        $data = $this->addVirtuals($data, $model);

        return $data;
    }

    public function getResourceKey($model, ?string $resourceKey = null): ?string
    {
        // if($model instanceof Collect)
        if (is_object($model) && is_null($resourceKey)) {
            if ($model instanceof Model) {
                $resourceKey = $model->getTable();
            } else if ($model instanceof Paginator) {
                return $this->getResourceKey($model->getCollection()->first(), $resourceKey);
            } else if ($model instanceof SupportCollection) {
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
        $resource = $this->collection($model, $this, $this->getResourceKey($model, $resourceKey));

        return $this->manager->createData($resource);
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
        if ($data instanceof Paginator) {
            $resource = $this->collection($data->getCollection(), $transformer, $resourceKey);
            return $resource->setPaginator(new IlluminatePaginatorAdapter($data));
        }

        if (!empty($transformer->hiddenFieldsInTransformMany) && $data instanceof \Illuminate\Database\Eloquent\Collection) {
            $data = $data->setHidden($transformer->hiddenFieldsInTransformMany);
        }

        return parent::collection($data, $transformer, $resourceKey);
    }

    /**
     * @return array
     */
    public function getDefaultIncludes(): array
    {
        return $this->defaultIncludes;
    }

    private function ignoreBlackList(array &$data): array
    {
        foreach ($data as $name => $value) {
            if (in_array($name, $this->blackListFields)) {
                unset($data[$name]);
                continue;
            }
        }

        return $data;
    }

    private function transformField($model, string $name)
    {
        $fieldData = $model->{$name};
        if (isset($this->fieldsTransformer[$name])) {

            return (new $this->fieldsTransformer[$name]($this->request))->transformOne($fieldData);
        } else if (isset($this->defaultTransformer[$name])) {

            return (new $this->defaultTransformer[$name]($this->request))->transformOne($fieldData);
        } else if (isset($this->defaultTypeTransformer[gettype($model->{$name})])) {
            return (new $this->defaultTypeTransformer[gettype($model->{$name})]($this->request))->transformOne($fieldData);
        } else if (is_object($model->{$name}) && isset($this->defaultTypeTransformer[get_class($model->{$name})])) {
            return (new $this->defaultTypeTransformer[get_class($model->{$name})]($this->request))->transformOne($fieldData);
        } else if ($model->hasCast($name) && str_contains($model->getCasts()[$name], "Enum")) {
            return (new EnumTransformer($this->request))->transformOne($fieldData);
        }

        return $fieldData;
    }

    private function addVirtuals(array &$data, $model): array
    {
        foreach ($this->additionalFields as $name) {
            $methodName = 'add' . Str::studly($name);
            if (!method_exists($this, $methodName)) {
                throw new Exception('Method `' . $methodName . '` not found!');
            }
            $data[$name] = $this->$methodName($model);
        }

        return $data;
    }
}
