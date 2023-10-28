<?php

namespace App\Modules\Support\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicStatus;

/**
 * @property Topic|Builder $query
*/
class TopicsFilter extends EntityFilter
{
    # status asc ||| (case when status = 1 then ~0 else 2 end) desc , updated_at desc
    # 'status asc, LEAST(opened_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC'
    private const RAW_ORDERBY_STUDENTS = 'GREATEST(created_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC';

    private const RAW_ORDERBY_TEAM = 'GREATEST(created_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC';

    public function __construct()
    {
        $this->query = Topic::query();
    }

    public function status($status): self
    {
        $this->query
            ->when($status, function (Builder $query) use ($status) {
                $query->where('status', (int)$status);
            })
            ->when(!$status, function (Builder $query) {
                $query->whereIn('status', [TopicStatus::OPENED, TopicStatus::OWNER_REPLIED, TopicStatus::OTHERS_REPLIED, TopicStatus::RESOLVED, TopicStatus::CLOSED]);
            });

        return $this;
    }

    public function search($searchKey): self
    {
        $this->query->search($searchKey);

        return $this;
    }

    public function entityItem($entityType, $entityId): self
    {
        $this->query->when($entityId, function (Builder $query) use ($entityId, $entityType) {
            $query->where('entity_id', '=', $entityId)
                ->where('entity_type', '=', $entityType);
        });

        return $this;
    }

    public function creator($user): self
    {
        if (is_null($user) or empty($user)) {
            return $this;
        }

        $this->query->where(function (Builder $query) use ($user) {
            $query->where('creator_id', '=', $user->id);
        });

        return $this;
    }
}
