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

namespace App\Core\Media\ValueObjects\Contracts;

use Illuminate\Support\Collection;

interface MediaMetaDataValueObjectContract
{
    public function getOriginalWidth(): int;

    public function getOriginalHeight(): int;

<<<<<<< HEAD
    public function getDuration(): int|float;
=======
    public function getDuration(): int;
>>>>>>> 0367e83bc (media-library added)

    public function toArray(): array;

    public function toCollection(): Collection;
}
