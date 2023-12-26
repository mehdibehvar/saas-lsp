<?php

declare(strict_types=1);

namespace App\Core\General\Commands\Module;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use ReflectionMethod;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;

class V3MakeCommand extends Command
{
    protected $name = 'make:v3';

    protected $description = 'Generate new base restful for the specified module.';

    private string $modelName;

    private string $baseModuleNamespace;

    private string $baseModulePath;

    private array $relations = [];

    private array $fields = [];

    public function __construct(
        private Filesystem $files
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $model = $this->argument('model');
        if (! class_exists($model)) {
            $this->output->error('model doesnt exist.');

            return Command::FAILURE;
        }

        $this->extractData($model);

        $sides = [];
        if ($this->option('client')) {
            $sides[] = 'client';
        }
        if ($this->option('admin')) {
            $sides[] = 'admin';
        }
        $sides = ! empty($sides) ? $sides : ['client', 'admin'];

        $files = [];
        if ($this->option('controller')) {
            $files[] = 'controller';
        }
        if ($this->option('repository')) {
            $files[] = 'repository';
        }
        if ($this->option('transformer')) {
            $files[] = 'transformer';
        }
        $files = ! empty($files) ? $files : ['controller', 'repository', 'transformer'];

        return $this->handleFiles($sides, $files);
    }

    protected function getArguments()
    {
        return [
            ['model', InputArgument::REQUIRED, 'The name of the model class.'],
        ];
    }

    protected function getOptions()
    {
        return [
            ['force', null, InputOption::VALUE_NONE, 'Generate force if already exist.'],
            ['client', null, InputOption::VALUE_NONE, 'Generate files for client.'],
            ['admin', null, InputOption::VALUE_NONE, 'Generate files for admin.'],
            ['repository', null, InputOption::VALUE_NONE, 'Generate repository.'],
            ['controller', null, InputOption::VALUE_NONE, 'Generate controller.'],
            ['transformer', null, InputOption::VALUE_NONE, 'Generate transformer.'],
        ];
    }

    private function extractData(string $model): void
    {
        $reflectionClass = new \ReflectionClass($model);
        $this->baseModuleNamespace = str($model)->beforeLast('\Entities')->value();
        $this->baseModulePath = str($reflectionClass->getFileName())->beforeLast('/Entities')->value();
        $this->modelName = str($model)->afterLast('\\')->value();

        $modelClass = (new $model());
        $this->fields = $this->fields($modelClass);
        $this->relations = $this->relationships($modelClass);
    }

    private function handleFiles(array $sides, array $files): int
    {
        foreach ($sides as $side) {
            $side = str($side)->studly()->value();
            foreach ($files as $file) {
                $stub = $this->getStub($file);
                if (! $stub) {
                    $this->output->error('stub file doesnt exist.');

                    return Command::FAILURE;
                }

                $class = $this->{'generate'.str($file)->studly()->value()}($stub, $side);

                $path = $this->getPath($file, $side);

                $this->makeFile($path, $class);
            }
        }

        return Command::SUCCESS;
    }

    private function getStub(string $file): ?string
    {
        $stubFile = $this->laravel->basePath('stubs/v3/'.$file.'.stub');
        if (! file_exists($stubFile)) {
            return null;
        }

        return $this->files->get($stubFile);
    }

    private function getPath(string $file, string $side): string
    {
        $fileName = str($this->modelName)->studly()->value().str($file)->studly()->value();

        return match ($file) {
            'controller' => $this->baseModulePath.'/Http/Controllers/API/V3/'.$side.'/'.$fileName.'.php',
            'transformer' => $this->baseModulePath.'/Http/Transformers/V3/'.$side.'/'.$fileName.'.php',
            'repository' => $this->baseModulePath.'/Repositories/'.$fileName.'.php',
        };
    }

    private function makeFile(string $path, string $class)
    {
        if ($this->files->exists($path) && ! $this->option('force')) {
            return;
        }

        $pathDirectory = str($path)->beforeLast('/')->value();
        if (! $this->files->isDirectory($pathDirectory)) {
            $this->files->makeDirectory($pathDirectory, 0777, true, true);
        }

        $this->files->put($path, $class);
    }

    private function relationships(Model $modelClass): array
    {
        $relationships = [];

        foreach ((new \ReflectionClass($modelClass))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if (
                $method->class !== get_class($modelClass) ||
                ! empty($method->getParameters()) ||
                $method->getName() === __FUNCTION__
            ) {
                continue;
            }

            if ($method->getReturnType()) {
                if ($method->getReturnType() instanceof \ReflectionUnionType) {
                    $returnTypes = array_map(fn ($item) => $item->getName(), $method->getReturnType()->getTypes());
                } else {
                    $returnTypes = [$method->getReturnType()->getName()];
                }
                if (! array_diff($returnTypes, ['int', 'string', 'bool', 'array', 'float', 'self', 'void'])) {
                    continue;
                }
                if (is_subclass_of($method->getReturnType()->getName(), Model::class) || $method->getReturnType()->getName() === Model::class) {
                    continue;
                }
                if (is_subclass_of($method->getReturnType()->getName(), Collection::class)) {
                    continue;
                }
            }

            try {
                $return = $method->invoke($modelClass);

                if ($return instanceof Relation) {
                    $relationships[] = [
                        'name' => $method->getName(),
                        'model' => get_class($return->getModel()),
                        'type' => match (strtolower(class_basename(get_class($return)))) {
                            'belongsto',
                            'hasone',
                            'morphone',
                            'morphto',
                            'through' => 'one',
                            'hasmany',
                            'belongstomany',
                            'hasmanythrough',
                            'morphmany',
                            'morphtomany' => 'many',
                        },
                    ];
                }
            } catch (\Throwable $throwable) {
                $this->output->error($throwable->getMessage());

                continue;
            }
        }

        return $relationships;
    }

    private function fields(Model $modelClass): array
    {
        $columns = DB::select('describe '.$modelClass->getTable());

        $fields = [];
        foreach ($columns as $column) {
            if ($column->Null === 'YES') {
                continue;
            }
            $type = 'like';
            if ($column->Type === 'tinyint' || str($column->Type)->contains('enum')) {
                $type = 'in';
            }
            if ($column->Type === 'bigint unsigned') {
                $type = '=';
            }
            $fields[$column->Field] = $type;
        }

        return $fields;
    }

    private function arrayToStringConversion(array $array, string $default = null): string
    {
        $string = '';
        foreach ($array as $key => $value) {
            $stickString = "\t\t'{$value}',\n";
            if (is_string($key)) {
                $value = $default ?? $value;
                $stickString = "\t\t'{$key}' => '{$value}',\n";
            }
            $string .= $stickString;
        }

        return "[\n".$string."\t]";
    }

    private function replaceStubVars(string $stub, array $search, array $variables): string
    {
        return str_replace(
            $search,
            $variables,
            $stub
        );
    }

    private function generateController(string $stub, string $side): string
    {
        foreach (['Store', 'Update'] as $action) {
            $requestStub = $this->getStub('request');

            $class = $this->generateRequest($requestStub, $action, $side);

            $path = $this->baseModulePath.'/Http/Requests/V3/'.$side.'/'.$this->modelName.$action.'Request.php';

            $this->makeFile($path, $class);
        }

        $search = ['$BASE_MODULE_NAMESPACE$', '$MODEL_NAME$', '$SIDE$'];

        return $this->replaceStubVars($stub, $search, [
            $this->baseModuleNamespace,
            str($this->modelName)->studly()->value(),
            $side,
        ]);
    }

    private function generateRepository(string $stub, string $side): string
    {
        $search = ['$BASE_MODULE_NAMESPACE$', '$MODEL_NAME$', '$FIELDS$'];

        return $this->replaceStubVars($stub, $search, [
            $this->baseModuleNamespace,
            str($this->modelName)->studly()->value(),
            $this->arrayToStringConversion($this->fields),
        ]);
    }

    private function generateTransformer(string $stub, string $side): string
    {
        $search = ['$BASE_MODULE_NAMESPACE$', '$MODEL_NAME$', '$RELATIONS$', '$IMPORTS$', '$METHODS$', '$FIELDS$', '$SIDE$'];

        $imports = "use {$this->baseModuleNamespace}\Entities\\{$this->modelName};\n";
        $methods = '';
        foreach ($this->relations as $relation) {
            $importNamespace = str($relation['model'])->beforeLast('\Entities')->value();
            $relationModelName = str($relation['model'])->afterLast('\\')->singular()->studly()->value();
            $transformerImport = "use {$importNamespace}\Http\Transformers\V3\\{$side}\\{$relationModelName}Transformer;\n";
            if (! str($imports)->contains($transformerImport)) {
                $imports .= $transformerImport;
            }

            $type = str($relation['type'])->studly()->value();
            $stubFile = $this->getStub("transformerInclude{$type}");

            $includeMethod = $this->replaceStubVars($stubFile, [
                '$MODEL_STUDLY_NAME$',
                '$MODEL_CAMEL_NAME$',
                '$RELATION_STUDLY_NAME$',
                '$RELATION_STUDLY_MODEL_NAME$',
                '$RELATION_CAMEL_NAME$',
            ], [
                str($this->modelName)->studly()->value(),
                str($this->modelName)->camel()->value(),
                str($relation['name'])->studly()->value(),
                $relationModelName,
                str($relation['name'])->camel()->value(),
            ]);

            if (! str($methods)->contains($includeMethod)) {
                $methods .= $includeMethod."\n\r";
            }
        }

        return $this->replaceStubVars($stub, $search, [
            $this->baseModuleNamespace,
            str($this->modelName)->studly()->value(),
            $this->arrayToStringConversion(array_column($this->relations, 'name')),
            $imports,
            $methods,
            $this->arrayToStringConversion(array_keys($this->fields)),
            $side,
        ]);
    }

    private function generateRequest(string $stub, string $action, string $side): string
    {
        $search = ['$BASE_MODULE_NAMESPACE$', '$MODEL_NAME$', '$ACTION$', '$FIELDS$', '$SIDE$'];

        return $this->replaceStubVars($stub, $search, [
            $this->baseModuleNamespace,
            str($this->modelName)->studly()->value(),
            $action,
            $this->arrayToStringConversion($this->fields, 'required'),
            $side,
        ]);
    }
}
