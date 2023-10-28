<?php

namespace App\Core\General\Contracts;

use Illuminate\Support\Str;
use Illuminate\Http\Request;

abstract class RichCollector
{
    protected array $data = [];

    public function fromRequest(Request $request): self
    {
        $methods = $request->get('methods');
        if (is_null($methods)) {
            throw new \InvalidArgumentException('متدی انتخاب نشده است');
        }

        $request->query->remove('methods');

        foreach ($methods as $methodName => $methodArgs) {
            if (str_contains($methodName, '-')) {
                $methodName = explode('-', $methodName)[0];
            }
            $methodName = Str::camel($methodName);
            if (method_exists($this, $methodName)) {
                $methodArgs = $this->getMethodArgs($methodName, $methodArgs);
                $this->{$methodName}($request, $methodArgs);
            }
        }

        return $this;
    }

    public function result(string $key = null)
    {
        return is_null($key) ? $this->data : $this->data[$key];
    }

    abstract public function getDtoOfMethod(string $methodName, array $requestData): ?RichCollectorDTOs;

    private function getMethodArgs(string $methodName, string $methodArgs)
    {
        if (str_ends_with($methodArgs, '%')) {
            $methodArgs = json_decode(rtrim($methodArgs, '%'), true);
        } else {
            $methodArgs = json_decode($methodArgs, true);
        }

        return $this->getDtoOfMethod($methodName, $methodArgs) ?? $methodArgs;
    }
}
