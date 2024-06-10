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

namespace App\Core\Media\Services\MediaLibrary;

use Illuminate\Contracts\Config\Repository as Config;
use Spatie\MediaLibrary\Support\UrlGenerator\DefaultUrlGenerator;

class MediaLibraryUrlGeneratorAdapter extends DefaultUrlGenerator
{
    public function __construct(
        protected Config $config
    ) {
        parent::__construct($this->config);
    }
}
