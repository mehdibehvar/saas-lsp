<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\General\Utilities;

class TextVariableInjector
{
    /**
     * @param  array<key, \Closure>  $variables
     * @param  null|array|object  $model
     */
    public static function inject(
        array  $variables,
        mixed  $model,
        string $text
    ): string {
        foreach ($variables as $key => $closure) {
            if (null === $model) {
                $text = str_replace($key, '', $text);
                continue;
            }
            $text = str_replace($key, (string) $closure($model), $text);
        }

        return $text;
    }
}
