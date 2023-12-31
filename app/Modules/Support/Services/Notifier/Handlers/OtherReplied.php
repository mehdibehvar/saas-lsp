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

namespace App\Modules\Support\Services\Notifier\Handlers;

use App\Modules\Support\Services\Notifier\Contracts\BaseHandler;

class OtherReplied extends BaseHandler
{
    protected string $keyOption = 'other_reply';

    public function send(): bool
    {
        if (! $this->options->exists()
            || $this->options->empty('send_to_owner')
        ) {
            return false;
        }

        $this->createNotifications($this->topic->creator);

        return true;
    }
}
