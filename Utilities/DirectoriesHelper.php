<?php

declare(strict_types=1);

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

namespace Utilities;

class DirectoriesHelper
{
    /**
     * get all directories function.
     *
     * @param null|string[] $result
     * @return string[] of directories name
     */
    public function getAllSubDirectoriesWihtPHP(string $directory, string $dirSeprator, ?array &$result = []): array
    {
        $dirs = array_map(function ($item) use ($dirSeprator) {
            if (\strlen($item) > 1 && strpos($item, 'vendor') === false) {
                return $item.$dirSeprator;
            }
        }, array_filter(glob($directory.'*'), 'is_dir'));

        foreach ($dirs as $dir) {
            if ($dir !== null && \strlen($dir) > 1 && strpos($dir, 'vendor') === false) {
                if (is_dir($dir) && empty(glob($dir.'*.php'))) {
                    $dirs = array_merge($dirs, $this->getAllSubDirectoriesWihtPHP($dir, $dirSeprator, $result));
                }

                $result[] = $dir;
            }
        }

        return $result;
    }
}
