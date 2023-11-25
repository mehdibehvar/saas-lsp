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
use League\Fractal\Scope;
use League\Fractal\Serializer\ArraySerializer;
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
        'profile'      => ImageTransformer::class,
        'avatar'       => ImageTransformer::class,
        'img'          => ImageTransformer::class,
        'image'        => ImageTransformer::class,
        'banner'       => ImageTransformer::class,
    ];

    private array $defaultTypeTransformer = [
        Date::class        => DateTimeTransformer::class,
        'date'             => DateTimeTransformer::class,
        DateTime::class    => DateTimeTransformer::class,
        'datetime'         => DateTimeTransformer::class,
        Carbon::class      => DateTimeTransformer::class,
        'carbon'           => DateTimeTransformer::class,
        Attachment::class  => ImageTransformer::class,
        'core_attachments' => ImageTransformer::class,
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

    public function __construct(protected Request $request)
    {
        $this->manager = new Manager();
        $this->manager->setSerializer(new ArraySerializer());

        $this->manager->parseExcludes($request->get('excludes', $this->excludes));

        $this->manager->parseIncludes($request->get('includes', $this->defaultIncludes));

        if ($request->filled('field_sets')) {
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
    public function transform($model): array | Collection
    {
        $data = $model;
        if ($model instanceof Model) {
            // single model without relations
            $data = $model->attributesToArray();
            foreach ($data as $name => $value) {
                if (in_array($name, $this->blackListFields)) {
                    unset($data[$name]);
                    continue;
                }

                if (isset($this->fieldsTransformer[$name])) {
                    $fieldData = $model->{$name};

                    $data[$name] = (new $this->fieldsTransformer[$name]($this->request))->transformOne($fieldData);
                } else if (isset($this->defaultTransformer[$name])) {
                    $fieldData = $model->{$name};

                    $data[$name] = (new $this->defaultTransformer[$name]($this->request))->transformOne($fieldData);
                } else if (
                    isset($this->defaultTypeTransformer[gettype($model->{$name})])
                    ||
                    (
                        is_object($model->{$name}) &&
                        isset($this->defaultTypeTransformer[get_class($model->{$name})])
                    )
                ) {
                    $fieldData = $model->{$name};

                    $data[$name] = (new $this->defaultTransformer[$name]($this->request))->transformOne($fieldData);
                }
            }
        }

        if (!is_array($data)) {
            $data = [$data];
        }

        foreach ($this->additionalFields as $name) {
            $mehtodName = 'add'.Str::studly($name);
            if(!method_exists($this, $mehtodName)) {
                throw new Exception('Method `'.$mehtodName.'` not found!');
            }

            $data[$name] = $this->$mehtodName($model);
        }

        return $data;
    }
    
    protected function getResourceKey($model, ?string $resourceKey = null): ?string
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

    protected function collection($data, $transformer, ?string $resourceKey = null): Collection
    {
        if ($data instanceof Paginator) {
            $resource = $this->collection($data->getCollection(), $transformer, $resourceKey);
            return $resource->setPaginator(new IlluminatePaginatorAdapter($data));
        }

        return parent::collection($data, $transformer, $resourceKey);
    }
}
