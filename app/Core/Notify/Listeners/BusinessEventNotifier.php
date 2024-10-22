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

namespace App\Core\Notify\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\Services\BusinessNotification\BusinessNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Request;

class BusinessEventNotifier implements ShouldQueue
{
    use Dispatchable;
    use Queueable;

    public function __construct(
        public BusinessNotification $businessNotification,
        private readonly Request $request
    )
    {
    }

    public function handle(BusinessEvent $businessEvent): void
    {
        $this->businessNotification->handle($businessEvent);
    }

}
