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

namespace App\Modules\CMS\Events\HookDownloads;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\HookDownload;
use App\Modules\CMS\Events\Hooks\HookCustomVariables;

class HookDownloadCreated extends BaseBusinessEvent
{
    use HookCustomVariables;

    public function __construct(
        public HookDownload $hookDownload,
        public string       $hashFileRoute
    )
    {
    }

    public static function toPersian(): string
    {
        return 'ایجاد دانلود هوک جدید';
    }

    public static function entityVarName(): string
    {
        return 'hookDownload';
    }
}
