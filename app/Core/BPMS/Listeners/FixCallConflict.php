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

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\Services\OwnerConflictResolution\Exceptions\CallConflictException;
use App\Core\BPMS\Services\OwnerConflictResolution\FixCallConflict as FixCallConflictService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class FixCallConflict implements ShouldQueue
{
    public function __construct(
        private readonly FixCallConflictService $fixCallConflict
    ) {
    }

    public function handle(object $event): void
    {
        try {
            $this->fixCallConflict->fix();
        } catch (CallConflictException $exception) {
            Log::error($exception->getMessage(), compact('exception'));
        }
    }
}
