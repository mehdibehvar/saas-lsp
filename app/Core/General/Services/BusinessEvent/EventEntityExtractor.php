<?php

namespace App\Core\General\Services\BusinessEvent;

use App\Core\General\Contracts\Events\BusinessEvent;
use Illuminate\Database\Eloquent\Model;

class EventEntityExtractor
{
    public static function getEntity(BusinessEvent $businessEvent): Model
    {
        $varName = $businessEvent::entityVarName();
        $model = $businessEvent->{$varName} ?? null;

        if (null === $model) {
            $eventName = class_basename($businessEvent);
            throw new \InvalidArgumentException(
                "The `{$eventName}` event lacks a primary entity variable. \n
                varName is:{$varName}"
            );
        }

        return $model;
    }
}
