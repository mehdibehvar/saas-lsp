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

        foreach ($dirs as $dir) {
            foreach ($entities as $entity) {
                $this->checkModel($entity['namespace'], $dir);
            }
        }

        return Command::SUCCESS;
    }

    private function checkModel(string $model, string $dir)
    {
        $reflection = (new \ReflectionClass($model));

        if (! str($reflection->getFileName())->contains($dir)) {
            return;
        }

        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if (
                $method->class != $model ||
                $method->isStatic() ||
                $reflection->getFileName() !== $method->getFileName()
            ) {
                continue;
            }

            if (! $method->hasReturnType()) {
                $this->error($model.'::'.$method->getName().':'.$method->getStartLine().' doesnt have return type');
                continue;
            }

            if ($method->getReturnType() instanceof \ReflectionUnionType) {
                $this->error($model.'::'.$method->getName().':'.$method->getStartLine()." The methods are only acceptable with the 'relation' and 'attribute' types");
                continue;
            }

            if (! is_subclass_of($method->getReturnType()->getName(), Relation::class)) {
                $this->error($model.'::'.$method->getName().':'.$method->getStartLine()." The methods are only acceptable with the 'relation' and 'attribute' types");
            }
        }
    }
}
