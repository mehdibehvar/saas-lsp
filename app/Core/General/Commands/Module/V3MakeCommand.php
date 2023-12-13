<?php

namespace App\Core\General\Commands\Module;

use Illuminate\Console\Command;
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
        $baseModuleNamespace = str($model)->beforeLast('Entities')->rtrim('\\')->value();
        $baseModulePath = str($reflectionClass->getFileName())->beforeLast('Entities')->rtrim('/')->value();
        $modelName = str($model)->afterLast('\\')->value();

        $modelClass = (new $model);
        $this->relations = $this->relationships($modelClass);
        $this->fields = $this->fields($modelClass);

        $files = ['controller', 'repository', 'transformer'];
        if ($this->option('controller')) {
            $files = ['controller'];
        } elseif ($this->option('repository')) {
            $files = ['repository'];
        } elseif ($this->option('transformer')) {
            $files = ['transformer'];
        }

        foreach ($files as $file) {
            $stub = $this->getStub($file);

            $class = $this->buildClass($stub, $file, $modelName, $baseModuleNamespace);

            $path = $this->getPath($baseModulePath, $file, $modelName);

            $this->makeDirectory(str($path)->beforeLast('/')->value());

            $this->files->put($path, $class);
        }

        return 1;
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
            ['api', null, InputOption::VALUE_NONE, 'Define for namespace.'],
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

    protected function getPath($baseModulePath, $file, $model): string
    {
        $directory = str($file)->plural()->studly()->value();
        $fileName = str($model)->studly()->value().str($file)->studly()->value();

        return match ($file) {
            'controller' => $baseModulePath.'/Http/'.$directory.'/API/V3/'.$fileName.'.php',
            'repository', 'transformer' => $baseModulePath.'/Http/'.$directory.'/'.$fileName.'.php',
        };
    }

    private function buildClass($stub, $file, $model, $baseNamespace)
    {
        $searches = [
            ['$BASE_MODULE_NAMESPACE$', '$DIRECTORY$', '$MODEL_NAME$', '$RELATIONS$', '$FIELDS$'],
        ];

        foreach ($searches as $search) {
            $stub = str_replace(
                $search,
                [
                    $baseNamespace,
                    str($file)->plural()->studly()->value(),
                    str($model)->studly()->value(),
                    $this->arrayToStringConversion($this->relations),
                    $this->arrayToStringConversion($this->fields),
                ],
                $stub
            );
        }

        return $stub;
    }

    private function makeDirectory($path)
    {
        if (! $this->files->isDirectory($path)) {
            $this->files->makeDirectory($path, 0777, true, true);
        }

        return $path;
    }

    private function relationships($model)
    {

        $relationships = [];

        foreach ((new \ReflectionClass($model))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if ($method->class != get_class($model) ||
                ! empty($method->getParameters()) ||
                $method->getName() == __FUNCTION__) {
                continue;
            }

            try {
                $return = $method->invoke($model);

                if ($return instanceof Relation) {
                    $relationships[] = $method->getName();
                }
            } catch (\Exception $e) {
            }
        }

        return $relationships;
    }

    private function fields($modelClass)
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

    private function arrayToStringConversion($array): string
    {
        $string = "";
        foreach ($array as $key => $value) {
            if (is_string($key)) {
                $string .= "\t\t'{$key}' => '{$value}',\n";
            } else {
                $string .= "\t\t'{$value}',\n";
            }
        }

        return "[\n".$string."\t]";
    }
}
