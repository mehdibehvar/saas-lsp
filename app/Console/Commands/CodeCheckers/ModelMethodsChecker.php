<?php

namespace App\Console\Commands\CodeCheckers;

use App\Core\Platform\EntitiesMap\Services\FetchEntitiesMapService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Relations\Relation;
use ReflectionClass;
use ReflectionMethod;
use Utilities\DirectoriesHelper;

class ModelMethodsChecker extends Command
{
    protected $signature = 'model-method:checker {files?}';

    protected $description = 'Check all methods of model to ensure they are either relations or attributes';

    public function handle(DirectoriesHelper $directoriesHelper)
    {
        $dirs = $this->getDirectories($directoriesHelper);
        $entities = FetchEntitiesMapService::handle(['App']);

        $errors = $this->checkModelsInDirectories($dirs, $entities);

        if (! empty($errors)) {
            $this->displayErrors($errors);

            return parent::FAILURE;
        }

        return parent::SUCCESS;
    }

    private function getDirectories(DirectoriesHelper $directoriesHelper): array
    {
        $dirs = $this->argument('files');

        if (empty($dirs)) {
            return $directoriesHelper->getAllSubDirectoriesWihtPHP(base_path('app/'), '/');
        }

        return (array) $dirs;
    }

    private function checkModelsInDirectories(array $dirs, array $entities): array
    {
        $errors = [];
        foreach ($dirs as $dir) {
            foreach ($entities as $entity) {
                $errors = array_merge($errors, $this->checkModel($entity['namespace'], $dir));
            }
        }

        return $errors;
    }

    /**
     * @throws \ReflectionException
     */
    private function checkModel(string $model, string $dir): array
    {
        $reflection = new ReflectionClass($model);

        if (! $this->isModelInDirectory($reflection, $dir)) {
            return [];
        }

        $this->info('Checking model: '.$reflection->getFileName());

        return $this->checkModelMethods($reflection);
    }

    private function isModelInDirectory(ReflectionClass $reflection, string $dir): bool
    {
        return str($reflection->getFileName())->contains($dir);
    }

    private function checkModelMethods(ReflectionClass $reflection): array
    {
        $errors = [];
        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if ($this->shouldSkipMethod($method, $reflection)) {
                continue;
            }

            $error = $this->validateMethodReturnType($method, $reflection->getName());
            if ($error) {
                $errors[] = $error;
            }
        }

        return $errors;
    }

    private function shouldSkipMethod(
        ReflectionMethod $method,
        ReflectionClass $reflection
    ): bool {
        return $method->class !== $reflection->getName()
            || $method->isStatic()
            || $method->getFileName() !== $reflection->getFileName();
    }

    private function validateMethodReturnType(
        ReflectionMethod $method,
        string $modelName
    ): ?string {
        if (! $method->hasReturnType()) {
            $error = $this->formatErrorMessage(
                $modelName,
                $method->getName(),
                $method->getStartLine(),
                'does not have a return type'
            );
            $this->warn($error);

            return $error;
        }

        if ($method->getReturnType() instanceof \ReflectionUnionType || ! $this->isRelationOrAttribute($method)) {
            $error = $this->formatErrorMessage(
                $modelName,
                $method->getName(),
                $method->getStartLine(),
                'must return a relation or attribute type'
            );
            $this->warn($error);

            return $error;
        }

        return null;
    }

    private function isRelationOrAttribute(ReflectionMethod $method): bool
    {
        $returnType = $method->getReturnType()?->getName();

        return is_subclass_of($returnType, Relation::class) || $this->isAttributeType($returnType);
    }

    private function isAttributeType(?string $returnType): bool
    {
        // Add logic to check for attribute type if necessary
        return false;
    }

    private function formatErrorMessage(string $modelName, string $methodName, int $line, string $message): string
    {
        return sprintf('%s::%s:%d %s', $modelName, $methodName, $line, $message);
    }

    private function displayErrors(array $errors): void
    {
        $this->warn('We have '.count($errors).' errors:');
        $this->error(implode("\n - ", $errors));
    }
}
