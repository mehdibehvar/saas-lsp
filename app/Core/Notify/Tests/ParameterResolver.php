<?php

namespace App\Core\Notify\Tests;

use App\Core\BPMS\Entities\Workflow;
use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;
use Illuminate\Support\Str;

class ParameterResolver
{
    /**
     * @throws \Random\RandomException
     */
    public function resolve(\ReflectionClass $reflection): array
    {
        $params = [];
        foreach ($reflection->getConstructor()->getParameters() as $param) {
            $paramType = $param->getType()->getName();
            $paramName = $param->getName();
            if (is_subclass_of($paramType, BaseModelContract::class)) {
                $params[$paramName] = $this->resolveUsingFactory($paramType);
                continue;
            }
            $specificMethod = 'resolve'.ucfirst($paramName);
            if (method_exists($this, $specificMethod)) {
                $params[$paramName] = $this->$specificMethod();
                continue;
            }
            $params[$paramName] = $this->resolveByType($paramType);
        }

        return $params;
    }

    public function resolveUsingFactory(string $paramType): BaseModelContract
    {
        return $paramType::factory()
            ->create()
        ;
    }

    protected function resolveWorkflowId(): int
    {
        return Workflow::factory()
            ->create()
            ->id;
    }

    protected function resolveOwnerIds(): array
    {
        return User::factory()
            ->count(3)
            ->create()
            ->pluck('id')
            ->toArray()
        ;
    }

    /**
     * @throws \Random\RandomException
     */
    protected function resolveByType(string $paramType): string|array|bool|int
    {
        return match ($paramType) {
            'int' => random_int(1, 100),
            'array' => collect(range(1, 5))->map(fn() => Str::random(8))->toArray(),
            'string' => Str::random(8),
            'bool' => (bool)random_int(0, 1),
            default => null,
        };
    }
}
