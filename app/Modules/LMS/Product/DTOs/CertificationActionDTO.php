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

namespace App\Modules\LMS\Product\DTOs;

use App\Modules\LMS\Product\Enums\CertificationLevel;
use App\Modules\LMS\Product\Enums\CertificationType;

class CertificationActionDTO
{
    public function __construct(
        public CertificationType $type,
        public CertificationLevel $level,
        public ?int $durationHours = null,
        public ?int $enrollmentId = null,
        public ?int $productId = null,
    ) {
    }
}
