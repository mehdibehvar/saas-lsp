<?php

namespace App\Core\Event\Contract;

interface GamificationEvent
{
    public function toPersian(): string;

    public function requiredFieldInConditions(): array;
}
