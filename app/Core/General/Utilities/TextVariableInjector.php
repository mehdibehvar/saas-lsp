<?php

namespace App\Core\General\Utilities;

use Closure;

class TextVariableInjector
{
    /**
     * @param array<key, Closure> $variables
     * @param null|array|object $model
     * @param string $text
     *
     * @return string
     */
    public static function inject(
        array  $variables,
        mixed  $model,
        string $text
    ): string {
        if (null === $model) {
            return $text;
        }

        foreach ($variables as $key => $closure) {
            $text = str_replace($key, (string) $closure($model), $text);
        }

        return $text;
    }
}
