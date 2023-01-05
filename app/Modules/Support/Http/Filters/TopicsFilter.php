<?php

namespace Modules\Support\Http\Filters;

use Core\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;
use Core\Mentor\Entities\Mentor;
use Modules\Support\Entities\Topic;
use Modules\Support\Enums\TopicStatus;

class TopicsFilter extends EntityFilter
{
    # status asc ||| (case when status = 1 then ~0 else 2 end) desc , updated_at desc
    # 'status asc, LEAST(opened_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC'
    private const RAW_ORDERBY_STUDENTS = 'GREATEST(created_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC';

    private const RAW_ORDERBY_TEAM = 'GREATEST(created_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC';

    public function __construct()
    {
        $this->query = Topic::query()
            ->with(['creator', 'replies', 'replies.replier', 'attachments']);
    }

    public function status($status): self
    {
        $this->query
            ->when($status, function (Builder $query) use ($status) {
                $query->where('status', (int) $status);
            })
            ->when(! $status, function (Builder $query) {
                $query->whereIn('status', [TopicStatus::OPENED, TopicStatus::OWNER_REPLIED, TopicStatus::OTHERS_REPLIED, TopicStatus::RESOLVED, TopicStatus::CLOSED]);
            });

        return $this;
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('title', 'LIKE', '%'.str_replace(' ', '%', $searchKey).'%');
        });

        return $this;
    }

    /*    public function product($productId): self
        {
            $this->query->when($productId, function (Builder $query) use ($productId) {
                $query->where('product_id', $productId);
            });

            return $this;
        }*/

    public function entityItem($entityId, $entityType): self
    {
        $this->query->when($entityId, function (Builder $query) use ($entityId, $entityType) {
            $query->where('entity_id', '=', $entityId)
                ->where('entity_type', '=', $entityType);
        });

        return $this;
    }

    // TODO: filter for subscriber user.
    public function creator($user): self
    {
        /*if ($createdByMe || $user->just_a_subscriber()) {
            $this->query->where('creator_id', $user->id);

            return $this;
        }*/

        /*$mentorProductId = Mentor::query()
            ->select('entity_id')
            // TODO: ->where('model_type', '=', Item::class)
            ->where('user_id', $user->ID);*/

        $this->query->where(function (Builder $query) use ($user) {
            /*if (is_null($productId)) {
                $productIds = [];
                $productIds = Product::query()
                    ->select('id')
                    ->where('teacher_id', $user->ID)
                    ->orWhere('teacher2_id', $user->ID)
                    ->orWhere('teacher3_id', $user->ID);
                return $query;
            } else {
                $query->where('product_id', $productId);
            }*/
            $query->where('creator_id', '=', $user->id);
        });

        return $this;
    }

    public function orderByTeam(): self
    {
        $this->query->orderByRaw(self::RAW_ORDERBY_TEAM);

        return $this;
    }

    public function orderByStudents(): self
    {
        $this->query->orderByRaw(self::RAW_ORDERBY_STUDENTS);

        return $this;
    }

    public function orderBy($column, $direction)
    {
        $this->query->orderBy($column, $direction);

        return $this;
    }
}
