<?php

namespace App\Core\Media\Traits;

trait HasMediaDecorator
{
    public function toArray(): array
    {
        $array = parent::toArray();

        foreach ($this->getAppendMedia() as $appendKey) {
            $array[$appendKey] = $this->$appendKey;
        }

        return $array;
    }

    abstract public function getAppendMedia(): array;
}
