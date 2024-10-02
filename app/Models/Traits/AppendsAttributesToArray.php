<?php

namespace App\Models\Traits;

trait AppendsAttributesToArray
{
    public function toArray(): array
    {
        $array = parent::toArray();

        foreach ($this->getAppendToArray() as $appendKey) {
            $array[$appendKey] = $this->$appendKey;
        }

        return $array;
    }

    abstract public function getAppendToArray(): array;
}
