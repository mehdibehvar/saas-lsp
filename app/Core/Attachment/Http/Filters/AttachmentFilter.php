<?php

namespace App\Core\Attachment\Http\Filters;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class AttachmentFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Attachment::query()
            ->with(['entities', 'entities.entity', 'creator']);
    }

    public function latest(): static
    {
        $this->query->latest();

        return $this;
    }

    public function type($type): static
    {
        $this->query->when($type, function (Builder $query) use ($type) {
            $query->where('type', '=', (int) $type);
        });

        return $this;
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where(function (Builder $query) use ($searchKey) {
                $query->where('id', '=', $searchKey)
                    ->orWhere('title', 'LIKE', "%$searchKey%")
                    ->orWhere('url', 'LIKE', "%$searchKey%");
            });
        });

        return $this;
    }
}
