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

namespace App\Modules\Marketing\Campaign\DTOs;

use Carbon\Carbon;

class CampaignData
{
    public bool $isActive = false;

    public bool $bannerDisplayState = true;

    public function __construct(
        public string $slug,
        public string $title,
        public string $landingUrl,
        public string $description,
        public Carbon $startsAt,
        public Carbon $endsAt,
    ) {
    }
}
