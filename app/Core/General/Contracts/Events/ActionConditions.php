<?php

namespace App\Core\General\Contracts\Events;

use App\Core\General\Services\BusinessEvent\FallbackAction;
use App\Core\General\Services\BusinessEvent\ActionCondition;
use Illuminate\Support\Collection;

interface ActionConditions
{
    public function addActionCondition(string $key, ActionCondition $condition): self;

    public function setFallbackAction(FallbackAction $fallbackAction): self;

    public function getActionConditions(): Collection;

    public function getFallbackAction(): ?FallbackAction;
}
