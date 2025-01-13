<?php

namespace App\Core\General\Services\BusinessEvent;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Utilities\TextVariableInjector;

class MessageVariableInjector
{
    public static function injectVariables(BusinessEvent $event, ?string $message): ?string
    {
        if (null === $message) {
            return null;
        }
        $customVariables = EventVariableExtractor::extract($event);

        return TextVariableInjector::inject($customVariables, $event, $message);
    }
}
