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

namespace App\Core\Authentication\Enums;

use App\Core\Notify\Channels\KavenegarChannel;

enum TemporaryCodeTypes: string
{
    case Mobile = 'mobile';
    case Email  = 'email';

    public function isEmail()
    {
        return self::Email === $this;
    }

    public function isMobile()
    {
        return self::Mobile === $this;
    }

    public function channel()
    {
        return $this->isEmail() ? 'mail' : KavenegarChannel::class;
    }
}
