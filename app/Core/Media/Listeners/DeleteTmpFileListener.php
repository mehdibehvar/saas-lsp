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

namespace App\Core\Media\Listeners;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Spatie\MediaLibrary\MediaCollections\Events\MediaHasBeenAdded;

class DeleteTmpFileListener
{
    public function handle(MediaHasBeenAdded $event): void
    {
        $media = $event->media;

        $tmpPath = Cache::pull('remove_tmp_file_' . $media->id);

        if ($tmpPath && File::exists($tmpPath)) {
            File::delete($tmpPath);
        }
    }
}
