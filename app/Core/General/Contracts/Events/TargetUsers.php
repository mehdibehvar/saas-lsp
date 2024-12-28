<?php

namespace App\Core\General\Contracts\Events;

use App\Core\General\Services\BusinessEvent\TargetUserItem;
use Illuminate\Support\Collection;

interface TargetUsers
{
    public function addTargetUserItem(string $key, TargetUserItem $availableUser): self;

    public function getTargetUsers(): Collection;
}
