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

namespace App\Modules\CMS\Services;

use App\Core\General\Utilities\URLTools;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\HookUsage;

class HookCustomSignal
{
    public function __construct(
        private Hook $hook
    ) {}

    public function view(int $value, ?string $url = null): bool
    {
        $this->hook->views += $value;
        $this->hook->save();

        if (null === $url) {
            return false;
        }

        if (!URLTools::isUrl($url)) {
            return false;
        }

        if (HookUsage::hasUrl($this->hook->id, $url)) {
            return true;
        }

        HookUsage::query()->create([
            'hook_id' => $this->hook->id,
            'url'     => $url,
        ]);

        return true;
    }
}
