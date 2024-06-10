<?php

namespace App\Models\Contracts;

use App\Models\Relations\CustomHasMany;
use App\Models\Relations\CustomHasOne;
use Closure;
use ArrayAccess;
use JsonSerializable;
use Illuminate\Contracts\Broadcasting\HasBroadcastChannel;
use Illuminate\Contracts\Queue\QueueableEntity;
use Illuminate\Contracts\Routing\UrlRoutable;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\CanBeEscapedWhenCastToString;
use Illuminate\Contracts\Support\Jsonable;

interface BaseModelContract extends Arrayable, ArrayAccess, CanBeEscapedWhenCastToString, HasBroadcastChannel, Jsonable, JsonSerializable, QueueableEntity, UrlRoutable
{
    public function customHasOne($related, Closure $baseConstraints, string $localKey = null, string $foreignKey = null): CustomHasOne;

    public function customHasMany($related, Closure $baseConstraints, string $localKey = null, string $foreignKey = null): CustomHasMany;
}
