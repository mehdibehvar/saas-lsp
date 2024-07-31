<?php

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\Services\FixCallConflict\FixCallConflict as FixCallConflictService;
use Illuminate\Contracts\Queue\ShouldQueue;

class FixCallConflict implements ShouldQueue
{
    public function __construct(
        private readonly FixCallConflictService $fixCallConflict
    ) {
    }

    public function handle(object $event): void
    {
        $this->fixCallConflict->fix();
    }
}
