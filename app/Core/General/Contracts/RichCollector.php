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
            if (method_exists($this, Str::camel($methodName))) {
                if (str_ends_with($methodArgs, '%')) {
                    $methodArgs = json_decode(rtrim($methodArgs, '%'), true);
                } else {
                    $methodArgs = json_decode($methodArgs, true);
                }

                $this->{Str::camel($methodName)}($request, $methodArgs);
            }
        }

        return $this;
    }

    public function result(string $key = null)
    {
        return is_null($key) ? $this->data : $this->data[$key];
    }
}
