<?php

namespace App\Core\General\Commands\Module;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\DB;
use ReflectionMethod;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;

class V3MakeCommand extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'make:v3';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate new restful controller for the specified module.';

    private string $baseModulePath = '';
    private array $relations = [];
    private array $fields = [];

    public function __construct(private Filesystem $files)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $model = $this->argument('model');
        if (! class_exists($model)) {
            throw new \Exception('model doesnt exist.');
        }

        $reflectionClass = new \ReflectionClass($model);
        $baseModuleNamespace = str($model)->beforeLast('\Entities')->value();
        $this->baseModulePath = str($reflectionClass->getFileName())->beforeLast('/Entities')->value();
        $modelName = str($model)->afterLast('\\')->value();

        $modelClass = (new $model);
        $this->relations = $this->relationships($modelClass);
        $this->fields = $this->fields($modelClass);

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

        foreach ($files as $file) {
            $stub = $this->getStub($file);

            $class = $this->{'generate'.str($file)->studly()->value()}($stub, $modelName, $baseModuleNamespace);

            $path = $this->getPath($file, $modelName);

            $this->makeDirectory(str($path)->beforeLast('/')->value());

            $this->files->put($path, $class);
        }

        return Command::SUCCESS;
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return [
            ['model', InputArgument::REQUIRED, 'The name of the model class.'],
        ];
    }

    /**
     * @return array
     */
    protected function getOptions()
    {
        return [
            ['repository', null, InputOption::VALUE_NONE, 'Generate repository.'],
            ['controller', null, InputOption::VALUE_NONE, 'Generate controller.'],
            ['transformer', null, InputOption::VALUE_NONE, 'Generate transformer.'],
        ];
    }

    private function getStub($file): string
    {
        $stubFile = $this->laravel->basePath('stubs/v3/'.$file.'.stub');
        if (! file_exists($stubFile)) {
            throw new \Exception('stub file doesnt exist.');
        }
        return $this->files->get($stubFile);
    }

    private function getPath($file, $modelName): string
    {
        $directory = str($file)->plural()->studly()->value();
        $fileName = str($modelName)->studly()->value().str($file)->studly()->value();

        return match ($file) {
            'controller' => $this->baseModulePath.'/Http/'.$directory.'/API/V3/'.$fileName.'.php',
            'repository' => $this->baseModulePath.'/Http/'.$directory.'/'.$fileName.'.php',
            'transformer' => $this->baseModulePath.'/Http/'.$directory.'/V3/'.$fileName.'.php',
        };
    }

    private function makeDirectory($path): bool
    {
        if (! $this->files->isDirectory($path)) {
            $this->files->makeDirectory($path, 0777, true, true);
        }

        return true;
    }

    private function relationships($modelClass): array
    {
        $relationships = [];

        foreach ((new \ReflectionClass($modelClass))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if (
                $method->class != get_class($modelClass) ||
                ! empty($method->getParameters()) ||
                $method->getName() == __FUNCTION__
            ) {
                continue;
            }

            if ($method->getReturnType()) {
                if ($method->getReturnType() instanceof \ReflectionUnionType) {
                    $returnTypes = array_map(fn ($item) => $item->getName(), $method->getReturnType()->getTypes());
                } else {
                    $returnTypes = [$method->getReturnType()->getName()];
                }
                if (! array_diff($returnTypes, ['int', 'string', 'bool', 'array', 'float', 'self'])) {
                    continue;
                }
                if (is_subclass_of($method->getReturnType()->getName(), Model::class)) {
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
                            'belongsto', 'hasone', 'morphone', 'morphto', 'through' => 'one',
                            'hasmany', 'belongstomany', 'hasmanythrough', 'morphmany', 'morphtomany' => 'many',
                        }
                    ];
                }
            } catch (\Throwable $throwable) {
                $this->output->error($throwable->getMessage());
                continue;
            }
        }

        return $relationships;
    }

    private function fields($modelClass): array
    {
        $columns = DB::select('describe '.$modelClass->getTable());

        $fields = [];
        foreach ($columns as $column) {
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

    private function arrayToStringConversion($array, $default = null): string
    {
        $string = "";
        foreach ($array as $key => $value) {
            if (is_string($key)) {
                $value = $default ?? $value;
                $string .= "\t\t'{$key}' => '{$value}',\n";
            } else {
                $string .= "\t\t'{$value}',\n";
            }
        }

        return "[\n".$string."\t]";
    }

    private function replaceStubVars($stub, $search, $variables): string
    {
        return str_replace(
            $search,
            $variables,
            $stub
        );
    }

    private function generateController($stub, $modelName, $baseModuleNamespace): string
    {
        foreach (['Store', 'Update'] as $action) {
            $requestStub = $this->getStub('request');

            $class = $this->generateRequest($requestStub, $modelName, $baseModuleNamespace, $action);

            $path = $this->baseModulePath.'/Http/Requests/V3/'.$modelName.$action.'Request.php';

            $this->makeDirectory(str($path)->beforeLast('/')->value());

            $this->files->put($path, $class);
        }

        $search = ['$BASE_MODULE_NAMESPACE$', '$MODEL_NAME$'];

        return $this->replaceStubVars($stub, $search, [
            $baseModuleNamespace,
            str($modelName)->studly()->value(),
        ]);
    }

    private function generateRepository($stub, $modelName, $baseModuleNamespace): string
    {
        $search = ['$BASE_MODULE_NAMESPACE$', '$MODEL_NAME$', '$FIELDS$'];

        return $this->replaceStubVars($stub, $search, [
            $baseModuleNamespace,
            str($modelName)->studly()->value(),
            $this->arrayToStringConversion($this->fields),
        ]);
    }

    private function generateTransformer($stub, $modelName, $baseModuleNamespace): string
    {
        $search = ['$BASE_MODULE_NAMESPACE$', '$MODEL_NAME$', '$RELATIONS$', '$IMPORTS$', '$METHODS$', '$FIELDS$'];

//        dd($this->relations);
        $imports = "use {$baseModuleNamespace}\Entities\\{$modelName};\n";;
        $methods = '';
        foreach ($this->relations as $relation) {
            $importNamespace = str($relation['model'])->beforeLast('\Entities')->value();
            $relationName = str($relation['name'])->studly()->value();
            $transformerImport = "use $importNamespace\Http\Transformers\V3\\{$relationName}Transformer;\n";
            if (! str($imports)->contains($transformerImport)) {
                $imports .= $transformerImport;
            }

            $type = str($relation['type'])->studly()->value();
            $stubFile = $this->getStub("transformerInclude{$type}");

            $methods .= $this->replaceStubVars($stubFile, [
                    '$MODEL_STUDLY_NAME$',
                    '$MODEL_LOWER_NAME$',
                    '$RELATION_STUDLY_NAME$',
                    '$RELATION_LOWER_NAME$',
                ], [
                    str($modelName)->studly()->value(),
                    str($modelName)->camel()->value(),
                    str($relationName)->studly()->value(),
                    str($relationName)->camel()->value(),
                ])."\n\r";
        }

        return $this->replaceStubVars($stub, $search, [
            $baseModuleNamespace,
            str($modelName)->studly()->value(),
            $this->arrayToStringConversion(array_column($this->relations, 'name')),
            $imports,
            $methods,
            $this->arrayToStringConversion(array_keys($this->fields)),
        ]);
    }

    private function generateRequest($stub, $modelName, $baseModuleNamespace, $action): string
    {
        $search = ['$BASE_MODULE_NAMESPACE$', '$MODEL_NAME$', '$ACTION$', '$FIELDS$'];

        return $this->replaceStubVars($stub, $search, [
            $baseModuleNamespace,
            str($modelName)->studly()->value(),
            $action,
            $this->arrayToStringConversion($this->fields, 'required')
        ]);
    }
}
