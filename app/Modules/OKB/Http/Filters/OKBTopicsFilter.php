<?php

namespace App\Modules\OKB\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\OKB\Entities\OKBTopic;

class OKBTopicsFilter extends EntityFilter
{
    public function __construct(protected Collection $types)
    {
        $this->query = OKBTopic::query()
            ->with(['creator', 'replies', 'customType', 'replies.replier', 'attachments']);
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('title', 'LIKE', "%$searchKey%")
                ->where('content', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function entityItem($entityId, $entityType): self
    {
        $this->query->when($entityId, function (Builder $query) use ($entityId, $entityType) {
            $query->where('entity_id', '=', $entityId)
                ->where('entity_type', '=', $entityType);
        });

        return $this;
    }

    public function type($type)
    {
        $this->query->when($type, function (Builder $query) use ($type) {
            $type = $this->types->where('name_en', '=', $type)->first();

            return $query->where('custom_type_id', '=', $type->id);
        });

        return $this;
    }

    public function creator(User $user)
    {
        $this->query->where(function (Builder $query) use ($user) {
            $query->where('creator_id', '=', $user->id);
        });

        return $this;
    }
}
