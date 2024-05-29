<?php

namespace App\Console\Commands\CodeCheckers;

use App\Core\Platform\EntitiesMap\Services\FetchEntitiesMapService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Relations\Relation;
use ReflectionMethod;
use Utilities\DirectoriesHelper;

class ModelMethodsChecker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'model-method:checker {files?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check all methods of model just is relation or attribute';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(DirectoriesHelper $directoriesHelper)
    {
        $dirs = $this->argument('files');
        if (empty($dirs)) {
            $dirs = $directoriesHelper->getAllSubDirectoriesWihtPHP(base_path('app/'), '/');
        }

        $entities = FetchEntitiesMapService::handle(['App']);

        $errors = [];
        foreach ($dirs as $dir) {
            foreach ($entities as $entity) {
                $errors = array_merge(
                    $errors,
                    $this->checkModel($entity['namespace'], $dir)   
                );
            }
        }

        if (!empty($errors)) {
            $this->warn('We have ' . count($errors) . ' errors:');
            $this->error(implode("\n - ", $errors));
            return parent::FAILURE; // EXIT code 1
        }

        return Command::SUCCESS;
    }

    private function checkModel(string $model, string $dir): array
    {
        $reflection = (new \ReflectionClass($model));

        if (! str($reflection->getFileName())->contains($dir)) {
            return [];
        }
        
        $this->info('check model: '. $reflection->getFileName());
        $errors = [];
        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if (
                $method->class != $model ||
                $method->isStatic() ||
                $reflection->getFileName() !== $method->getFileName()
            ) {
                continue;
            }
            
            if (! $method->hasReturnType()) {
                $e = $model.'::'.$method->getName().':'.$method->getStartLine().' doesnt have return type';
                $this->warn($e);
                $errors[] = $e;
            }

            if ($method->getReturnType() instanceof \ReflectionUnionType) {
                $e = $model.'::'.$method->getName().':'.$method->getStartLine()." The methods are only acceptable with the 'relation' and 'attribute' types";
                $this->warn($e);
                $errors[] = $e;
            }

            if (! is_subclass_of($method->getReturnType()?->getName(), Relation::class)) {
                $e = $model.'::'.$method->getName().':'.$method->getStartLine()." The methods are only acceptable with the 'relation' and 'attribute' types";
                $this->warn($e);
                $errors[] = $e;
            }
        }

        return $errors;
    }
}
